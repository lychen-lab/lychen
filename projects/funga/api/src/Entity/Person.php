<?php

namespace App\Entity;

use App\Repository\PersonRepository;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilZitadelBundle\Abstract\AbstractZitadelUser;

/**
 * The Zitadel user, created on their first authenticated request (lychen/zitadel). Funga keeps
 * nothing else about them: its species belong to no one.
 */
#[ORM\Entity(repositoryClass: PersonRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_AUTH_ID', fields: ['authId'])]
class Person extends AbstractZitadelUser
{
}
