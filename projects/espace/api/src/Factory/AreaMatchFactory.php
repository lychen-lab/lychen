<?php

namespace App\Factory;

use App\Entity\AreaMatch;
use App\Workflow\AreaMatch\AreaMatchWorkflow;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

use function Zenstruck\Foundry\lazy;

/**
 * @extends PersistentObjectFactory<AreaMatch>
 */
final class AreaMatchFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return AreaMatch::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'introduction' => self::faker()->paragraph(),
            'place' => AreaMatchWorkflow::PLACE_REQUESTED,
            'respondBy' => new \DateTimeImmutable('+14 days'),
            // Lazy so that tests overriding these relations don't need existing rows.
            'proposal' => lazy(static fn () => AreaProposalFactory::createOne(['place' => AreaProposalWorkflow::PLACE_PUBLISHED, 'proposer' => PersonFactory::createOne()])),
            'requester' => lazy(static fn () => PersonFactory::createOne()),
        ];
    }

    public function accepted(): self
    {
        return $this->with(['place' => AreaMatchWorkflow::PLACE_ACCEPTED, 'answeredAt' => new \DateTimeImmutable('-1 day')]);
    }
}
