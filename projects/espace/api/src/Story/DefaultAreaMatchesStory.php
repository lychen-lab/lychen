<?php

namespace App\Story;

use App\Entity\AreaProposal;
use App\Factory\AreaMatchFactory;
use App\Factory\AreaMatchMessageFactory;
use App\Factory\AreaProposalFactory;
use App\Factory\PersonFactory;
use App\Workflow\AreaMatch\AreaMatchWorkflow;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Zenstruck\Foundry\Story;

/**
 * Contacts on published proposals, in every place, an accepted one with a few messages, so that
 * every person of the fixtures has some to read in dev.
 */
final class DefaultAreaMatchesStory extends Story
{
    private const array PLACES = [
        AreaMatchWorkflow::PLACE_REQUESTED,
        AreaMatchWorkflow::PLACE_ACCEPTED,
        AreaMatchWorkflow::PLACE_DECLINED,
        AreaMatchWorkflow::PLACE_AGREED,
        AreaMatchWorkflow::PLACE_CANCELLED,
    ];

    public function build(): void
    {
        $people = PersonFactory::all();
        $proposals = AreaProposalFactory::findBy(['place' => AreaProposalWorkflow::PLACE_PUBLISHED]);
        if (\count($people) < 2 || [] === $proposals) {
            return;
        }

        foreach ($proposals as $i => $proposal) {
            if ($i >= 2 * \count(self::PLACES)) {
                break;
            }
            $requester = $this->someoneElse($people, $proposal, $i);
            $place = self::PLACES[$i % \count(self::PLACES)];
            $match = AreaMatchFactory::createOne([
                'proposal' => $proposal,
                'requester' => $requester,
                'place' => $place,
                'lastActivityAt' => new \DateTimeImmutable(\sprintf('-%d hours', $i + 1)),
                'answeredAt' => AreaMatchWorkflow::PLACE_REQUESTED === $place ? null : new \DateTimeImmutable('-2 days'),
            ]);

            if (\in_array($place, AreaMatchWorkflow::CONVERSATION_PLACES, true)) {
                foreach ([$requester, $proposal->getProposer(), $requester] as $author) {
                    if (null !== $author) {
                        AreaMatchMessageFactory::createOne(['match' => $match, 'author' => $author]);
                    }
                }
            }
        }
    }

    /**
     * @param list<\App\Entity\Person> $people
     */
    private function someoneElse(array $people, AreaProposal $proposal, int $i): \App\Entity\Person
    {
        $person = $people[$i % \count($people)];

        return $person->getId() === $proposal->getProposer()?->getId() ? $people[($i + 1) % \count($people)] : $person;
    }
}
