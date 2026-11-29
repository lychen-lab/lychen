<?php

namespace App\Tests\Utils\Abstract;

use ApiPlatform\Metadata\IriConverterInterface;
use ApiPlatform\Metadata\UrlGeneratorInterface;
use App\Tests\Utils\Trait\ContextTrait;
use App\Tests\Utils\Trait\IdCollisionTrait;
use App\Tests\Utils\Trait\LandApiKeyTrait;
use App\Tests\Utils\Trait\LandAreaTrait;
use App\Tests\Utils\Trait\LandCultivationPlanTrait;
use App\Tests\Utils\Trait\LandDealTrait;
use App\Tests\Utils\Trait\LandGreenhouseTrait;
use App\Tests\Utils\Trait\LandHarvestEntryTrait;
use App\Tests\Utils\Trait\LandMemberInvitationTrait;
use App\Tests\Utils\Trait\LandMemberTrait;
use App\Tests\Utils\Trait\LandProposalTrait;
use App\Tests\Utils\Trait\LandRequestTrait;
use App\Tests\Utils\Trait\LandRoleTrait;
use App\Tests\Utils\Trait\LandTaskTrait;
use App\Tests\Utils\Trait\LandTrait;
use App\Tests\Utils\Trait\PersonApiKeyTrait;
use App\Tests\Utils\Trait\PersonTrait;
use Doctrine\Persistence\ManagerRegistry;
use Lychen\Test\AbstractApiTestCase as LychenApiTestCase;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * The shared test case (Lychen\Test\AbstractApiTestCase) plus tera's own fixtures traits and helpers.
 */
abstract class AbstractApiTestCase extends LychenApiTestCase
{
    use LandTrait;
    use PersonTrait;
    use LandAreaTrait;
    use LandGreenhouseTrait;
    use LandCultivationPlanTrait;
    use LandRoleTrait;
    use LandMemberTrait;
    use LandMemberInvitationTrait;
    use LandTaskTrait;
    use LandRequestTrait;
    use LandProposalTrait;
    use LandDealTrait;
    use ContextTrait;
    use PersonApiKeyTrait;
    use LandApiKeyTrait;
    use LandHarvestEntryTrait;
    use IdCollisionTrait;

    /**
     * The IRI of $resource, an API resource or one of tera's entities. An entity's is the IRI of
     * the resource kept apart from it, App\Api\Resource\<Name>\<Name> for App\Entity\<Name>,
     * which identifies it by its uuid: /api/lands/{uuid}.
     */
    protected function getIriFromResource(object $resource): ?string
    {
        $manager = static::getContainer()->get(ManagerRegistry::class)->getManagerForClass($resource::class);
        $entityClass = $manager?->getClassMetadata($resource::class)->getName();

        if (null === $entityClass || !str_starts_with($entityClass, 'App\\Entity\\') || !method_exists($resource, 'getUuid')) {
            return parent::getIriFromResource($resource);
        }

        $name = substr($entityClass, \strlen('App\\Entity\\'));

        /** @var IriConverterInterface $iriConverter */
        $iriConverter = static::getContainer()->get('api_platform.iri_converter');

        return $iriConverter->getIriFromResource(
            'App\\Api\\Resource\\'.$name.'\\'.$name,
            UrlGeneratorInterface::ABS_PATH,
            null,
            ['uri_variables' => ['uuid' => $resource->getUuid()->toRfc4122()]],
        );
    }

    /**
     * How an input DTO names $entity in a relation: its uuid, never its IRI.
     */
    protected function uuidOf(object $entity): string
    {
        if (!method_exists($entity, 'getUuid')) {
            throw new \LogicException(\sprintf('"%s" is not identified by a uuid.', $entity::class));
        }

        return $entity->getUuid()->toRfc4122();
    }

    /**
     * The IRIs of the members of the collection $user gets at $url, which must succeed.
     *
     * @return list<string>
     */
    protected function listIris(UserInterface $user, string $url): array
    {
        $iris = $this->browser()->actingAs($user)
            ->get($url)
            ->assertSuccessful()
            ->json()
            ->search('member[*]."@id"');

        if (!is_array($iris)) {
            throw new \UnexpectedValueException(sprintf('%s is not a collection.', $url));
        }

        return array_values(array_filter($iris, is_string(...)));
    }
}
