<?php

namespace App\Command;

use App\Repository\AreaMatchRepository;
use App\Workflow\AreaMatch\AreaMatchLifecycle;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Expires the contact requests whose owner did not answer in time. MatchLifecycleWorkflow
 * expires each at its deadline: run daily, this catches those whose workflow never started
 * (requested before it was deployed, or while Temporal was out of reach, and unanswered since).
 */
#[AsCommand(name: 'app:area-matches:expire', description: 'Expires the contact requests unanswered past their deadline')]
final readonly class ExpireAreaMatchesCommand
{
    public function __construct(
        private AreaMatchRepository $matches,
        private AreaMatchLifecycle $lifecycle,
        private EntityManagerInterface $entityManager,
        private ClockInterface $clock,
    ) {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $expired = $this->lifecycle->expire($this->matches->findUnansweredBefore($this->clock->now()));
        $this->entityManager->flush();
        $io->success(\sprintf('%d contact request(s) expired.', $expired));

        return 0;
    }
}
