<?php

namespace App\Security\Service;

use App\Entity\Land;
use App\Entity\LandApiKey;
use App\Entity\LandMember;
use App\Entity\Person;
use App\Repository\LandMemberRepository;
use App\Repository\LandRepository;
use App\Security\Constant\PersonPermission;
use App\Security\Interface\LandAwareInterface;
use App\Security\Interface\LandUuidAwareInterface;
use App\Security\Interface\PermissionHolder;
use Symfony\Bundle\SecurityBundle\Security;

readonly class PermissionHolderRetriever
{
    public function __construct(private Security $security,
        private LandMemberRepository $landMemberRepository,
        private LandRepository $landRepository)
    {
    }

    public function fromContext(PermissionHolderRetrieverContext $context): ?PermissionHolder
    {
        $currentUser = $this->security->getUser();

        if ($context->subject instanceof LandAwareInterface || $context->subject instanceof LandUuidAwareInterface) {
            if ($currentUser instanceof LandApiKey) {
                return $currentUser;
            }
            try {
                $land = $this->landOf($context->subject);
                if ($currentUser instanceof Person && null !== $land) {
                    return $this->getLandMember($land, $currentUser);
                }
            } catch (\Exception $exception) {
            }
        }

        if ($currentUser instanceof Person) {
            $currentUser->setPermissions(PersonPermission::ALL);
        }

        if (!$currentUser instanceof PermissionHolder) {
            throw new \Exception('No permission holder available for this context');
        }

        return $currentUser;
    }

    public function getLandMember(Land $land,
        PermissionHolder $permissionHolder): LandMember
    {
        if (!$permissionHolder instanceof Person) {
            throw new \Exception('User must be an instance of Person');
        }
        $landMember = $this->landMemberRepository->findOneBy(['land' => $land, 'person' => $permissionHolder]);
        if (null === $landMember) {
            throw new \Exception('Unable to find LandMember related to the authenticated user.');
        }

        return $landMember;
    }

    /**
     * The land of an entity, or the land an input DTO names by uuid (null when it names none,
     * or one that does not exist: the input's validation then answers 422).
     */
    private function landOf(LandAwareInterface|LandUuidAwareInterface $subject): ?Land
    {
        if ($subject instanceof LandAwareInterface) {
            return $subject->getLand();
        }

        $uuid = $subject->landUuid();

        return null === $uuid ? null : $this->landRepository->findOneBy(['uuid' => $uuid]);
    }
}
