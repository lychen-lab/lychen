<?php

namespace Lychen\UtilZitadelBundle\Fixtures;

/**
 * One of the shared test accounts (TestAccounts), as it is on Zitadel.
 */
final readonly class TestAccount
{
    public function __construct(
        public string $userId,
        public string $email,
        public string $givenName,
        public string $familyName,
    ) {
    }
}
