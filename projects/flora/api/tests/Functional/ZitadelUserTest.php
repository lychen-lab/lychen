<?php

namespace App\Tests\Functional;

use Lychen\UtilZitadelBundle\Services\OpenIDConnect;
use Lychen\UtilZitadelBundle\UserProvider\ZitadelUser;
use Lychen\UtilZitadelBundle\UserProvider\ZitadelUserProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;

/**
 * Flora keeps no user of its own (no util_zitadel.user.class): Zitadel's provider gives the
 * caller as a ZitadelUser, built from Zitadel's userinfo and never stored.
 */
class ZitadelUserTest extends KernelTestCase
{
    public function testTheProviderGivesTheCallerFromUserinfo(): void
    {
        $zitadel = new MockHttpClient(new JsonMockResponse([
            'sub' => '312345678901234567',
            ZitadelUserProvider::ROLES_CLAIM => ['member' => ['312345678901234500' => 'lychen.example']],
        ]));
        self::getContainer()->set(OpenIDConnect::class, new OpenIDConnect($zitadel, 'https://zitadel.example', 'client', 'secret'));

        $provider = self::getContainer()->get(ZitadelUserProvider::class);
        $user = $provider->loadUserByIdentifier('access-token');

        self::assertInstanceOf(ZitadelUser::class, $user);
        self::assertSame('312345678901234567', $user->getUserIdentifier());
        self::assertSame(['member'], $user->getRoles());
        self::assertTrue($provider->supportsClass(ZitadelUser::class));
        self::assertSame($user, $provider->refreshUser($user));
    }

    public function testAUserinfoWithoutSubjectFailsTheAuthentication(): void
    {
        $zitadel = new MockHttpClient(new JsonMockResponse([ZitadelUserProvider::ROLES_CLAIM => []]));
        self::getContainer()->set(OpenIDConnect::class, new OpenIDConnect($zitadel, 'https://zitadel.example', 'client', 'secret'));

        $this->expectException(UserNotFoundException::class);
        self::getContainer()->get(ZitadelUserProvider::class)->loadUserByIdentifier('access-token');
    }
}
