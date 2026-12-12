<?php

namespace Lychen\UtilZitadelBundle\UserProvider;

use Symfony\Component\Security\Core\User\UserInterface;

/**
 * The user of an API that keeps none (no util_zitadel.user.class): built by
 * ZitadelUserProvider from Zitadel's userinfo on each request, never stored. Identified, as
 * an AbstractZitadelUser is, by its Zitadel user id.
 */
final readonly class ZitadelUser implements UserInterface
{
    /**
     * @param non-empty-string $authId the Zitadel user id (`sub`)
     * @param list<string>     $roles  the role keys of the API's Zitadel project
     */
    public function __construct(private string $authId, private array $roles = [])
    {
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function getUserIdentifier(): string
    {
        return $this->authId;
    }
}
