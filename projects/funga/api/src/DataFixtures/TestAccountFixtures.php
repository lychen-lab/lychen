<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Lychen\UtilZitadelBundle\Fixtures\TestAccounts;

/**
 * The shared test accounts (lychen/zitadel TestAccounts), created on Zitadel when no API has yet,
 * so that funga runs without the others. Each becomes a Person on its first sign-in, as any user.
 *
 * Skipped without a Zitadel (empty ZITADEL_DOMAIN or ZITADEL_MTOM_PAT), so that the fixtures
 * still load without one. On their own, without emptying the database:
 * `bin/console doctrine:fixtures:load --group=test_accounts --append`.
 */
class TestAccountFixtures extends Fixture implements FixtureGroupInterface
{
    public function __construct(private readonly TestAccounts $testAccounts)
    {
    }

    public function load(ObjectManager $manager): void
    {
        if ($this->testAccounts->isConfigured()) {
            $this->testAccounts->ensureAll();
        }
    }

    public static function getGroups(): array
    {
        return ['test_accounts'];
    }
}
