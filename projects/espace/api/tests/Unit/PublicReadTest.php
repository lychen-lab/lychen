<?php

namespace App\Tests\Unit;

use App\Security\PublicRead;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\RateLimiter\Storage\InMemoryStorage;

class PublicReadTest extends TestCase
{
    public function testEachAddressMaySendSoManyPublicRequestsAMinute(): void
    {
        $publicRead = new PublicRead(new RateLimiterFactory(['id' => 'public_read', 'policy' => 'sliding_window', 'limit' => 2, 'interval' => '1 minute'], new InMemoryStorage()));

        $publicRead->limit($this->requestEvent('/api/public/area_proposals', '203.0.113.1'));
        $publicRead->limit($this->requestEvent('/api/public/area_proposals/x', '203.0.113.1'));
        // Another address, and what is not public, count apart.
        $publicRead->limit($this->requestEvent('/api/public/area_proposals', '203.0.113.2'));
        $publicRead->limit($this->requestEvent('/api/area_proposals', '203.0.113.1'));

        try {
            $publicRead->limit($this->requestEvent('/api/public/area_proposals', '203.0.113.1'));
            self::fail('The third public request of the minute went through.');
        } catch (TooManyRequestsHttpException $exception) {
            self::assertGreaterThan(0, (int) $exception->getHeaders()['Retry-After']);
        }
    }

    /** The router and the firewall read a path decoded: so does the limit, or a client writes around it. */
    public function testAnEncodedPathCountsAsTheSamePath(): void
    {
        $publicRead = new PublicRead(new RateLimiterFactory(['id' => 'public_read', 'policy' => 'sliding_window', 'limit' => 2, 'interval' => '1 minute'], new InMemoryStorage()));

        $publicRead->limit($this->requestEvent('/api/public%2Farea_proposals', '203.0.113.1'));
        $publicRead->limit($this->requestEvent('/api/%70ublic/area_proposals', '203.0.113.1'));

        $this->expectException(TooManyRequestsHttpException::class);
        $publicRead->limit($this->requestEvent('/api/public/area_proposals', '203.0.113.1'));
    }

    public function testARequestThatHasTheETagAlreadyGetsA304(): void
    {
        $publicRead = new PublicRead(new RateLimiterFactory(['id' => 'public_read', 'policy' => 'no_limit'], new InMemoryStorage()));

        foreach (['/api/public/area_proposals' => 304, '/api/public%2Farea_proposals' => 304, '/api/area_proposals' => 200] as $path => $status) {
            $request = Request::create($path, server: ['HTTP_IF_NONE_MATCH' => '"abc"']);
            $response = new Response('{}');
            $response->setEtag('abc');
            $publicRead->answerNotModified(new ResponseEvent(self::createStub(HttpKernelInterface::class), $request, HttpKernelInterface::MAIN_REQUEST, $response));

            self::assertSame($status, $response->getStatusCode(), $path);
        }
    }

    private function requestEvent(string $path, string $address): RequestEvent
    {
        return new RequestEvent(self::createStub(HttpKernelInterface::class), Request::create($path, server: ['REMOTE_ADDR' => $address]), HttpKernelInterface::MAIN_REQUEST);
    }
}
