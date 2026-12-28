<?php

namespace App\Api\Resource\MercureSubscription\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Api\Resource\MercureSubscription\MercureSubscription;
use App\Entity\Person;
use App\Mercure\AreaMatchTopics;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Jwt\Grant;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @implements ProviderInterface<MercureSubscription>
 */
final readonly class MercureSubscriptionProvider implements ProviderInterface
{
    /**
     * Topics any signed-in user may subscribe to, by matcher type. What is published there
     * reaches them all: whole, only what they may all read with a GET, and the `@id` alone
     * otherwise (ResourceUpdatePublisher::publishIri()). Add a resource's IRI here, as a URL
     * pattern (`/api/things/:uuid`), when it starts publishing.
     */
    public const TOPICS = [
        'urlpattern' => [
            '/api/area_proposals/:uuid',
        ],
    ];

    private const TOKEN_LIFETIME = '+1 hour';

    public function __construct(
        private HubInterface $hub,
        private Security $security,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): MercureSubscription
    {
        $user = $this->security->getUser() ?? throw new AccessDeniedException('Only a signed-in user may subscribe to the hub.');

        // The hub's token factory is the one configured with the tenant's *subscriber* key,
        // and adds the claims the hub requires (config/packages/mercure.php).
        $tokenFactory = $this->hub->getFactory() ?? throw new \LogicException('The Mercure hub has no subscriber token factory.');

        return new MercureSubscription(
            hubUrl: $this->hub->getPublicUrl(),
            token: $tokenFactory->create([new Grant([Grant::ACTION_SUBSCRIBE], $this->topicsOf($user))], [
                'exp' => new \DateTimeImmutable(self::TOKEN_LIFETIME),
                // RFC 9068: a token issued on behalf of a user names that user as its subject.
                'sub' => $user->getUserIdentifier(),
            ]),
        );
    }

    /**
     * TOPICS, and the user's own private one: their contacts (AreaMatchTopics), whose updates
     * also carry the contact's IRI, which they may then follow too.
     *
     * @return array<string, list<string>>
     */
    private function topicsOf(UserInterface $user): array
    {
        $topics = self::TOPICS;
        if ($user instanceof Person) {
            $topics['exact'] = [AreaMatchTopics::forPerson($user)];
        }

        return $topics;
    }
}
