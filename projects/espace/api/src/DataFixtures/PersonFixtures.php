<?php

namespace App\DataFixtures;

use App\Factory\PersonFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Lychen\UtilZitadelBundle\Fixtures\TestAccounts;

/**
 * One person per shared test account (lychen/zitadel TestAccounts), found on Zitadel or created
 * there when no API has yet.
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

    public function __construct(private readonly TestAccounts $testAccounts)
    {
    }

    public function load(ObjectManager $manager): void
    {
        foreach ($this->testAccounts->ensureAll() as $reference => $account) {
            $this->addReference($reference, PersonFactory::new()->create([
                'authId' => $account->userId,
                'email' => $account->email,
                'givenName' => $account->givenName,
                'familyName' => $account->familyName,
            ]));
        }
    }

    public static function buildUserEmail(string $reference): string
    {
        return TestAccounts::email($reference);
    }
}
