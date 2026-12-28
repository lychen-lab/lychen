<?php

namespace App\Api\State\Photo;

use App\Entity\AreaProposal;
use App\Workflow\AreaLifecycle;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/**
 * A proposal's photos change while it is a draft only, like the rest of its content
 * (DraftContentProcessor): what moderation published stays what it saw. A 409 otherwise.
 */
final readonly class PhotoDraftGuard
{
    public function __construct(private AreaLifecycle $lifecycle)
    {
    }

    public function check(?AreaProposal $proposal): AreaProposal
    {
        if (null === $proposal) {
            throw new \LogicException('A photo belongs to a proposal.');
        }
        if (!$this->lifecycle->isEditable($proposal)) {
            throw new ConflictHttpException(\sprintf('Only a draft\'s photos can change: this proposal is "%s".', $proposal->getPlace()));
        }

        return $proposal;
    }
}
