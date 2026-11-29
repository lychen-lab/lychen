<?php

namespace Lychen\UtilZitadelBundle\Fixtures;

use Lychen\UtilZitadelBundle\Services\User;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;

/**
 * The test accounts of every API's fixtures: one set of Zitadel users, shared by the APIs since
 * they share one Zitadel. Whichever API loads its fixtures first creates them, the others find
 * them, so that any API can run on its own.
 *
 * An account that already exists is never created again nor changed: its id and profile are read
 * back from Zitadel. Roles belong to the API that checks them, which grants them (grant()).
 *
 * Dev and test only, as the User service it calls.
 */
final readonly class TestAccounts
{
    public const string PASSWORD = '222|UG?64YjkiT7£';
    public const string EMAIL_DOMAIN = '@fake.lychen.org';

    public const string PERSON_1 = 'person-1';
    public const string PERSON_2 = 'person-2';
    public const string PERSON_3 = 'person-3';
    public const string PERSON_4 = 'person-4';
    public const string PERSON_5 = 'person-5';
    public const string PERSON_6 = 'person-6';
    public const string PERSON_7 = 'person-7';
    public const string ADMIN_1 = 'admin-1';

    /**
     * The profile an account is created with, by reference.
     *
     * @var array<string, array{string, string}>
     */
    private const array PROFILES = [
        self::PERSON_1 => ['Camille', 'Martin'],
        self::PERSON_2 => ['Léa', 'Bernard'],
        self::PERSON_3 => ['Hugo', 'Dubois'],
        self::PERSON_4 => ['Chloé', 'Thomas'],
        self::PERSON_5 => ['Lucas', 'Robert'],
        self::PERSON_6 => ['Manon', 'Richard'],
        self::PERSON_7 => ['Jules', 'Durand'],
        self::ADMIN_1 => ['Sacha', 'Lefebvre'],
    ];

    public function __construct(private User $user)
    {
    }

    public static function email(string $reference): string
    {
        return $reference.self::EMAIL_DOMAIN;
    }

    /**
     * Whether the API has a Zitadel to keep the accounts on: ZITADEL_DOMAIN and ZITADEL_MTOM_PAT
     * are both set.
     */
    public function isConfigured(): bool
    {
        return $this->user->isConfigured();
    }

    /**
     * Every test account, created on Zitadel when it is not there yet.
     *
     * @return array<string, TestAccount> by reference
     */
    public function ensureAll(): array
    {
        $accounts = [];
        foreach (array_keys(self::PROFILES) as $reference) {
            $accounts[$reference] = $this->ensure($reference);
        }

        return $accounts;
    }

    /**
     * The test account, created on Zitadel when it is not there yet.
     */
    public function ensure(string $reference): TestAccount
    {
        if (!isset(self::PROFILES[$reference])) {
            throw new \InvalidArgumentException(sprintf('"%s" is not a test account.', $reference));
        }

        $email = self::email($reference);
        [$givenName, $familyName] = self::PROFILES[$reference];
        $user = $this->user->findByEmail($email) ?? $this->create($email, $givenName, $familyName);
        $profile = $user['human']['profile'] ?? [];

        return new TestAccount(
            $user['userId'],
            $email,
            $profile['givenName'] ?? $givenName,
            $profile['familyName'] ?? $familyName,
        );
    }

    /**
     * Grants the account the roles it lacks on the project, keeping those it has.
     *
     * @param list<string> $roleKeys
     */
    public function grant(TestAccount $account, string $projectId, array $roleKeys): void
    {
        $grant = $this->user->findUserGrant($account->userId, $projectId);
        if (null === $grant) {
            $this->user->addUserGrants($account->userId, $projectId, ['roleKeys' => $roleKeys]);

            return;
        }

        $roles = $grant['roleKeys'] ?? [];
        $missing = array_values(array_diff($roleKeys, $roles));
        if ([] !== $missing) {
            $this->user->updateUserGrant($account->userId, $grant['id'], [...$roles, ...$missing]);
        }
    }

    /**
     * @return array{userId: string, human?: array{profile?: array{givenName?: string, familyName?: string}}}
     */
    private function create(string $email, string $givenName, string $familyName): array
    {
        try {
            $created = $this->user->createHumanUser([
                'profile' => [
                    'givenName' => $givenName,
                    'familyName' => $familyName,
                ],
                'email' => [
                    'email' => $email,
                    'isVerified' => true,
                ],
                'password' => [
                    'password' => self::PASSWORD,
                    'changeRequired' => false,
                ],
            ]);
        } catch (ClientExceptionInterface $exception) {
            // Another API created it since it was looked for: their fixtures were loaded side by side.
            if (409 !== $exception->getResponse()->getStatusCode()) {
                throw $exception;
            }

            return $this->user->findByEmail($email) ?? throw $exception;
        }

        return [
            'userId' => $created['userId'],
            'human' => ['profile' => ['givenName' => $givenName, 'familyName' => $familyName]],
        ];
    }
}
