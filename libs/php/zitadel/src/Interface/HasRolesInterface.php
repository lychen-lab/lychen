<?php

namespace Lychen\UtilZitadelBundle\Interface;

interface HasRolesInterface
{
    /**
     * @return string[]
     */
    public function getRoles(): array;

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static;
}
