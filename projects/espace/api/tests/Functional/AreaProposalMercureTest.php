<?php

namespace App\Tests\Functional;

use App\Entity\AreaProposal;
use App\Entity\Person;
use App\Factory\AreaProposalFactory;
use App\Factory\PersonFactory;
use App\Security\Role;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Doctrine\ORM\EntityManagerInterface;
use Lcobucci\JWT\Encoding\JoseEncoder;
use Lcobucci\JWT\Token\Parser;
use Lcobucci\JWT\UnencryptedToken;
use Lychen\Test\AbstractApiTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Mercure\Update;

class AreaProposalMercureTest extends AbstractApiTestCase
{
    public function testCreatedProposalIsPublishedAsGetReturnsIt(): void
    {
        $person = PersonFactory::createOne();

        $iri = $this->browser()
            ->actingAs($person)
            ->post('/api/area_proposals', ['json' => [
                'title' => 'Jardin partagé de la Croix-Rousse',
                'description' => 'Parcelles, composteur et outils sur place.',
                'surfaceTotal' => 220,
                'surfaceToShare' => 60,
                'city' => 'Lyon',
                'altitude' => 250,
            ]])
            ->assertStatus(201)
            ->json()->decoded()['@id'];

        $update = self::assertPublishedOnce($iri);

        // The app applies this payload in place of a refetch, so it has to be the proposal
        // exactly as GET returns it. A fresh browser, because the firewall is stateless and
        // the login above only held for the POST, but still the proposer: a draft proposal
        // is only visible to its own.
        $item = $this->browser()->actingAs($person)->get($iri)->assertStatus(200)->json()->decoded();
        self::assertSame($item, json_decode($update->getData(), true, flags: \JSON_THROW_ON_ERROR));
    }

    public function testUpdatedProposalIsPublishedWithItsNewState(): void
    {
        $proposal = self::createProposal();
        $iri = '/api/area_proposals/'.$proposal->getUuid();
        // Writes only reach the proposer's own proposals.
        $browser = $this->browser()->actingAs($proposal->getProposer());
        self::getMercureHub()->reset();

        $browser->patch($iri, ['json' => ['title' => 'Verger familial']])->assertStatus(200);

        $update = self::assertPublishedOnce($iri);
        self::assertSame('Verger familial', json_decode($update->getData(), true, flags: \JSON_THROW_ON_ERROR)['title']);
    }

    public function testTransitionIsPublishedWithTheNewPlace(): void
    {
        $proposal = AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_DRAFT]);
        $iri = '/api/area_proposals/'.$proposal->getUuid();
        self::getMercureHub()->reset();

        $this->browser()->actingAs($proposal->getProposer())->patch($iri.'/submit')->assertStatus(200);

        $update = self::assertPublishedOnce($iri);
        self::assertSame(AreaProposalWorkflow::PLACE_VERIFICATION, json_decode($update->getData(), true, flags: \JSON_THROW_ON_ERROR)['place']);
    }

    public function testRejectionIsPublishedWithoutItsReason(): void
    {
        $proposal = AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_VERIFICATION]);
        $iri = '/api/area_proposals/'.$proposal->getUuid();
        self::getMercureHub()->reset();

        $this->browser()
            ->actingAs(PersonFactory::createOne(['roles' => [Role::MODERATOR]]))
            ->patch($iri.'/reject', ['json' => ['rejectionReason' => 'Annonce incomplète.']])
            ->assertStatus(200)
            ->assertJsonMatches('rejectionReason', 'Annonce incomplète.');

        // Every signed-in user may subscribe to the proposals' topics, and the reason is
        // for the proposer alone.
        $update = self::assertPublishedOnce($iri);
        $published = json_decode($update->getData(), true, flags: \JSON_THROW_ON_ERROR);
        self::assertSame(AreaProposalWorkflow::PLACE_DRAFT, $published['place']);
        self::assertArrayNotHasKey('rejectionReason', $published);
        self::assertStringNotContainsString('Annonce incomplète.', $update->getData());
    }

    public function testRemovedProposalIsPublishedAsItsIriAlone(): void
    {
        $proposal = self::createProposal();
        $iri = '/api/area_proposals/'.$proposal->getUuid();
        self::getMercureHub()->reset();

        $entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $entityManager->remove($proposal);
        $entityManager->flush();

        $update = self::assertPublishedOnce($iri);
        self::assertSame(['@id' => $iri], json_decode($update->getData(), true, flags: \JSON_THROW_ON_ERROR));
    }

    public function testChangeMadeOutsideTheApiIsPublishedToTheSameTopic(): void
    {
        // Fixtures, commands and workers flush without a request, hence without a host to
        // build absolute URLs from: the topic must still be the one browsers subscribe to.
        $proposal = self::createProposal();

        self::assertPublishedOnce('/api/area_proposals/'.$proposal->getUuid());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function nonPublicPlaces(): iterable
    {
        yield 'draft' => [AreaProposalWorkflow::PLACE_DRAFT];
        yield 'verification' => [AreaProposalWorkflow::PLACE_VERIFICATION];
        yield 'archived' => [AreaProposalWorkflow::PLACE_ARCHIVED];
    }

    #[DataProvider('nonPublicPlaces')]
    public function testNonPublicProposalReachesOtherUsersAsItsIriAlone(string $place): void
    {
        $proposal = AreaProposalFactory::createOne(['place' => $place, 'title' => 'Potager secret du proposeur']);
        $iri = '/api/area_proposals/'.$proposal->getUuid();
        self::getMercureHub()->reset();

        $proposal->setDescription('Encore plus secret.');
        self::getContainer()->get(EntityManagerInterface::class)->flush();

        // Read before any request: a request reboots the kernel, and with it the traced hub.
        $update = self::assertPublishedOnce($iri);

        // Someone else, who cannot GET this proposal, is still allowed to hear its topic: so
        // the update must tell them nothing a GET would not.
        $stranger = PersonFactory::createOne();
        $this->browser()->actingAs($stranger)->get($iri)->assertStatus(404);
        self::assertTrue($this->subscriptionAllows($stranger, $iri), 'The shared topic is the one every signed-in user hears.');
        self::assertSame(['@id' => $iri], json_decode($update->getData(), true, flags: \JSON_THROW_ON_ERROR));
        self::assertStringNotContainsString('Potager secret', $update->getData());
    }

    public function testDraftCreatedThroughTheApiReachesOtherUsersAsItsIriAlone(): void
    {
        $iri = $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->post('/api/area_proposals', ['json' => [
                'title' => 'Potager secret du proposeur',
                'description' => 'Parcelles, composteur et outils sur place.',
                'surfaceTotal' => 220,
                'surfaceToShare' => 60,
                'city' => 'Lyon',
                'altitude' => 250,
            ]])
            ->assertStatus(201)
            ->json()->decoded()['@id'];

        $update = self::assertPublishedOnce($iri);
        self::assertTrue($this->subscriptionAllows(PersonFactory::createOne(), $iri));
        self::assertSame(['@id' => $iri], json_decode($update->getData(), true, flags: \JSON_THROW_ON_ERROR));
    }

    /**
     * Whether the subscriber token the API gives this person lets the hub deliver them an
     * update on the given topic: what the hub itself checks, URL patterns included.
     */
    private function subscriptionAllows(Person $person, string $topic): bool
    {
        $subscription = $this->browser()->actingAs($person)->get('/api/mercure_subscription')->assertStatus(200)->json()->decoded();
        $token = new Parser(new JoseEncoder())->parse($subscription['token']);
        self::assertInstanceOf(UnencryptedToken::class, $token);

        foreach ($token->claims()->get('authorization_details') as $detail) {
            foreach ($detail['topics'] as ['match' => $match, 'match_type' => $type]) {
                $pattern = 'urlpattern' === $type
                    ? '#^'.preg_replace('#\\\\:[A-Za-z_]+#', '[^/]+', preg_quote($match, '#')).'$#'
                    : '#^'.preg_quote($match, '#').'$#';
                if (preg_match($pattern, $topic)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Asserts that exactly one update went out, privately, to the given topic.
     */
    private static function assertPublishedOnce(string $topic): Update
    {
        $updates = self::getMercureMessages();

        self::assertCount(1, $updates);
        self::assertSame([$topic], $updates[0]->getTopics());
        self::assertTrue($updates[0]->isPrivate(), 'Area proposals must only reach authorised subscribers.');

        return $updates[0];
    }

    private static function createProposal(): AreaProposal
    {
        return AreaProposalFactory::createOne();
    }
}
