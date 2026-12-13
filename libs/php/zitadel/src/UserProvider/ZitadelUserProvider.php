<?php

namespace Lychen\UtilZitadelBundle\UserProvider;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Lychen\UtilZitadelBundle\Abstract\AbstractZitadelUser;
use Lychen\UtilZitadelBundle\Interface\AuthIdIdentifiedInterface;
use Lychen\UtilZitadelBundle\Interface\HasEmailInterface;
use Lychen\UtilZitadelBundle\Interface\HasRolesInterface;
use Lychen\UtilZitadelBundle\Interface\NamedEntityInterface;
use Lychen\UtilZitadelBundle\Services\OpenIDConnect;
use Psr\Log\LoggerInterface;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

/**
 * Loads the user of a Zitadel access token: the API's own user entity (util_zitadel.user.class),
 * created or updated from Zitadel's userinfo, or, for an API that keeps no user, a ZitadelUser
 * built from it and never stored.
 *
 * @implements UserProviderInterface<AbstractZitadelUser|ZitadelUser>
 */
readonly class ZitadelUserProvider implements UserProviderInterface
{
    public const ROLES_CLAIM = 'urn:zitadel:iam:org:project:roles';
    public const SCOPES = ['openid', 'profile', 'email', self::ROLES_CLAIM];

    /** @var EntityRepository<AbstractZitadelUser>|null */
    private ?EntityRepository $repository;

    /**
     * @param class-string<AbstractZitadelUser>|null $userClass the util_zitadel.user.class of the API, null when it keeps no user
     */
    public function __construct(private LoggerInterface $logger, private OpenIDConnect $openIDConnect, private EntityManagerInterface $entityManager, private ?string $userClass = null)
    {
        $this->repository = null === $this->userClass ? null : $this->entityManager->getRepository($this->userClass);
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        if (null === $this->repository) {
            if (!$user instanceof ZitadelUser) {
                throw new UnsupportedUserException('Invalid user class '.get_class($user));
            }

            return $user;
        }

        if (!$user instanceof AuthIdIdentifiedInterface) {
            throw new UnsupportedUserException('Invalid user class '.get_class($user));
        }

        $refreshedUser = $this->repository->find($user->getId());
        if (!$refreshedUser) {
            throw new UserNotFoundException('User with id '.$user->getId().' not found.');
        }

        return $refreshedUser;
    }

    public function supportsClass(string $class): bool
    {
        if (null === $this->userClass) {
            return ZitadelUser::class === $class;
        }

        return $this->userClass === $class || is_subclass_of($class, $this->userClass);
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        $response = $this->openIDConnect->userinfo($identifier);

        // An authentication failure (401) rather than a TypeError (500) when Zitadel names no user.
        $sub = $response['sub'] ?? null;
        if (!is_string($sub) || '' === $sub) {
            throw new UserNotFoundException('Zitadel\'s userinfo gave no subject.');
        }

        if (null === $this->repository) {
            return new ZitadelUser($sub, $this->parseZitadelRoles($response));
        }

        $this->ensureUserExists($sub, $response);

        $user = $this->repository->findOneBy(['authId' => $sub]);

        if (null === $user) {
            throw new UserNotFoundException('User with id '.$identifier.' not found.');
        }

        return $user;
    }

    /**
     * @param array<string, mixed> $userData the user's claims, from Zitadel's userinfo
     */
    public function ensureUserExists(string $userIdentifier, array $userData): void
    {
        if (null === $this->repository || null === $this->userClass) {
            throw new \LogicException('No util_zitadel.user.class: the API keeps no user to create.');
        }

        $this->logger->debug('OIDC User Data', [
            'sub' => $userData['sub'],
            'given_name' => $userData['given_name'],
            'family_name' => $userData['family_name'],
        ]);
        try {
            $user = $this->repository->findOneBy(['authId' => $userIdentifier]);
            if (!$user) {
                $user = new $this->userClass();
                $this->entityManager->persist($user);
            }
            $this->updateUserEntity($user, $userData);
            $this->entityManager->flush();
        } catch (\Throwable $th) {
            throw new \Exception('Cannot create user', previous: $th);
        }
    }

    /**
     * @param array<string, mixed> $userData
     */
    private function updateUserEntity(AuthIdIdentifiedInterface&NamedEntityInterface&HasRolesInterface&HasEmailInterface &$user, array $userData): void
    {
        $user->setAuthId($userData['sub']);
        $user->setEmail($userData['email']);
        $user->setGivenName($userData['given_name']);
        $user->setFamilyName($userData['family_name']);
        $user->setRoles($this->parseZitadelRoles($userData));
    }

    /**
     * @param array<string, mixed> $userData
     *
     * @return list<string>
     */
    private function parseZitadelRoles(array $userData): array
    {
        $roles = [];
        if (isset($userData[self::ROLES_CLAIM]) && is_array($userData[self::ROLES_CLAIM])) {
            foreach ($userData[self::ROLES_CLAIM] as $roleKey => $orgData) {
                $roles[] = (string) $roleKey;
            }
        }

        return $roles;
    }
}
