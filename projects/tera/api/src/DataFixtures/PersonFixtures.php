<?php

namespace App\DataFixtures;

use App\Factory\PersonFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Lychen\UtilZitadelBundle\Fixtures\TestAccounts;

/**
 * One person per shared test account (lychen/zitadel TestAccounts), found on Zitadel or created
 * there when no API has yet. admin-1 is granted tera's admin role.
 */
class PersonFixtures extends Fixture
{
    public const string DEFAULT_PASSWORD = TestAccounts::PASSWORD;
    public const string DEFAULT_EMAIL_DOMAIN = TestAccounts::EMAIL_DOMAIN;

    public const string PERSON_1 = TestAccounts::PERSON_1;
    public const string PERSON_2 = TestAccounts::PERSON_2;
    public const string PERSON_3 = TestAccounts::PERSON_3;
    public const string PERSON_4 = TestAccounts::PERSON_4;
    public const string PERSON_5 = TestAccounts::PERSON_5;
    public const string PERSON_6 = TestAccounts::PERSON_6;
    public const string PERSON_7 = TestAccounts::PERSON_7;
    public const string ADMIN_1 = TestAccounts::ADMIN_1;

    public const string ADMIN_ROLE = 'role.tera.admin';

    public function __construct(private readonly TestAccounts $testAccounts, private readonly string $zitadelProjectId)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $accounts = $this->testAccounts->ensureAll();

        foreach ($accounts as $reference => $account) {
            $this->addReference($reference, PersonFactory::new()->create([
                'authId' => $account->userId,
                'email' => $account->email,
                'givenName' => $account->givenName,
                'familyName' => $account->familyName,
            ]));
        }

        $this->testAccounts->grant($accounts[self::ADMIN_1], $this->zitadelProjectId, [self::ADMIN_ROLE]);
    }

    public static function buildUserEmail(string $reference): string
    {
        return TestAccounts::email($reference);
    }
}
