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
use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Component\Mercure\Update;

class AreaProposalMercureTest extends AbstractApiTestCase
{
    public function testPublishedProposalIsPushedAsGetReturnsIt(): void
    {
        $proposal = AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_VERIFICATION]);
        $iri = '/api/area_proposals/'.$proposal->getUuid();
        self::getMercureHub()->reset();

        $this->browser()
            ->actingAs(PersonFactory::createOne(['roles' => [Role::MODERATOR]]))
            ->patch($iri.'/publish')
            ->assertStatus(200);

        $update = self::assertPublishedOnce($iri);

        // The app applies this payload in place of a refetch, so it has to be the proposal
        // exactly as GET returns it, to anyone: the reader here is neither its proposer nor a
        // moderator.
        $reader = PersonFactory::createOne();
        $item = $this->browser()->actingAs($reader)->get($iri)->assertStatus(200)->json()->decoded();
        self::assertSame($item, self::payload($update));
        // In the lists too, which give the same fields.
        $list = $this->browser()->actingAs($reader)->get('/api/area_proposals')->assertStatus(200)->json()->decoded();
        self::assertSame(array_diff_key($item, ['@context' => true]), $list['member'][0]);
        self::assertSame(AreaProposalWorkflow::PLACE_PUBLISHED, $item['place']);
    }

    public function testCreatedDraftIsPushedAsItsIriAlone(): void
    {
        $iri = $this->browser()
            ->actingAs(PersonFactory::createOne())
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

        self::assertSame(['@id' => $iri], self::payload(self::assertPublishedOnce($iri)));
    }

    /**
     * Every signed-in user may subscribe to the proposals' topics, but GET hides these from
     * them: what the hub delivers must not say more.
     */
    #[TestWith([AreaProposalWorkflow::PLACE_DRAFT, 'submit'])]
    #[TestWith([AreaProposalWorkflow::PLACE_VERIFICATION, 'reject'])]
    #[TestWith([AreaProposalWorkflow::PLACE_PUBLISHED, 'archive'])]
    public function testProposalThatIsNotPublishedIsPushedAsItsIriAlone(string $place, string $transition): void
    {
        $proposal = AreaProposalFactory::createOne(['place' => $place]);
        $iri = '/api/area_proposals/'.$proposal->getUuid();
        self::getMercureHub()->reset();

        $isModeration = 'reject' === $transition;
        $this->browser()
            ->actingAs($isModeration ? PersonFactory::createOne(['roles' => [Role::MODERATOR]]) : $proposal->getProposer())
            ->patch($iri.'/'.$transition, $isModeration ? ['json' => ['rejectionReason' => 'Annonce incomplète.']] : [])
            ->assertStatus(200);

        self::assertSame(['@id' => $iri], self::payload(self::assertPublishedOnce($iri)));
    }

    /**
     * The same for a change made outside the API, with the reader the rule is for: someone who
     * cannot GET the proposal, but whose token lets the hub deliver them its updates.
     */
    #[TestWith([AreaProposalWorkflow::PLACE_DRAFT])]
    #[TestWith([AreaProposalWorkflow::PLACE_VERIFICATION])]
    #[TestWith([AreaProposalWorkflow::PLACE_ARCHIVED])]
    public function testProposalThatIsNotPublishedReachesOtherUsersAsItsIriAlone(string $place): void
    {
        $proposal = AreaProposalFactory::createOne(['place' => $place]);
        $iri = '/api/area_proposals/'.$proposal->getUuid();
        self::getMercureHub()->reset();

        $proposal->setDescription('Encore plus secret.');
        self::getContainer()->get(EntityManagerInterface::class)->flush();

        // Read before any request: a request reboots the kernel, and with it the traced hub.
        $update = self::assertPublishedOnce($iri);

        $stranger = PersonFactory::createOne();
        $this->browser()->actingAs($stranger)->get($iri)->assertStatus(404);
        self::assertTrue($this->subscriptionAllows($stranger, $iri), 'Every signed-in user hears the proposals\' topics.');
        self::assertSame(['@id' => $iri], self::payload($update));
    }

    public function testRemovedProposalIsPushedAsItsIriAlone(): void
    {
        $proposal = self::createProposal();
        $iri = '/api/area_proposals/'.$proposal->getUuid();
        self::getMercureHub()->reset();

        $entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $entityManager->remove($proposal);
        $entityManager->flush();

        $update = self::assertPublishedOnce($iri);
        self::assertSame(['@id' => $iri], self::payload($update));
    }

    public function testChangeMadeOutsideTheApiIsPublishedToTheSameTopic(): void
    {
        // Fixtures, commands and workers flush without a request, hence without a host to
        // build absolute URLs from: the topic must still be the one browsers subscribe to.
        $proposal = self::createProposal();

        self::assertPublishedOnce('/api/area_proposals/'.$proposal->getUuid());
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

    /**
     * @return array<string, mixed>
     */
    private static function payload(Update $update): array
    {
        return json_decode($update->getData(), true, flags: \JSON_THROW_ON_ERROR);
    }

    private static function createProposal(): AreaProposal
    {
        return AreaProposalFactory::createOne();
    }
}
