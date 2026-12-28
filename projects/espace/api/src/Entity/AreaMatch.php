<?php

namespace App\Entity;

use App\Repository\AreaMatchRepository;
use App\Workflow\AreaMatch\AreaMatchWorkflow;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;

/**
 * A contact between a person looking for a space (the requester) and a published proposal, whose
 * owner answers it: the pair of the MatchLifecycleWorkflow. Its place is its workflow's marking
 * (AreaMatchWorkflow). One at most is going on per proposal and requester (a partial unique
 * index on AreaMatchWorkflow::ACTIVE_PLACES, and CreateAreaMatchProcessor's 409).
 */
#[ORM\Entity(repositoryClass: AreaMatchRepository::class)]
#[ORM\Index(name: 'area_match_requester_created_at', columns: ['requester_id', 'created_at'])]
// The predicate as PostgreSQL gives it back (pg_get_expr), or schema:validate never sees it in sync.
#[ORM\UniqueConstraint(name: 'area_match_one_active_per_pair', columns: ['proposal_id', 'requester_id'], options: ['where' => "((place)::text = ANY ((ARRAY['requested'::character varying, 'accepted'::character varying])::text[]))"])]
class AreaMatch extends AbstractIdOrmAndUuidApiIdentified
{
    use CreatedAtTrait;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private AreaProposal $proposal;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Person $requester;

    /** The requester's own request it answers, when they tie it to one. */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?AreaRequest $request = null;

    /** The requester's first words, which the owner reads before answering. */
    #[ORM\Column(type: Types::TEXT)]
    private string $introduction;

    #[ORM\Column(length: 32)]
    private string $place = AreaMatchWorkflow::PLACE_REQUESTED;

    /** Unanswered by then, the request expires. */
    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE)]
    private \DateTimeImmutable $respondBy;

    /** When the owner accepted or declined. */
    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $answeredAt = null;

    /** When it ended: agreed, cancelled, declined or expired. */
    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $endedAt = null;

    /** The latest of the request, the answer, the messages and the end: what orders the contacts. */
    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE)]
    private \DateTimeImmutable $lastActivityAt;

    /**
     * @var Collection<int, AreaMatchMessage>
     */
    #[ORM\OneToMany(targetEntity: AreaMatchMessage::class, mappedBy: 'match', cascade: ['remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['createdAt' => 'ASC', 'id' => 'ASC'])]
    private Collection $messages;

    public function __construct()
    {
        parent::__construct();
        $this->lastActivityAt = new \DateTimeImmutable();
        $this->messages = new ArrayCollection();
    }

    public function getProposal(): AreaProposal
    {
        return $this->proposal;
    }

    public function setProposal(AreaProposal $proposal): static
    {
        $this->proposal = $proposal;

        return $this;
    }

    public function getRequester(): Person
    {
        return $this->requester;
    }

    public function setRequester(Person $requester): static
    {
        $this->requester = $requester;

        return $this;
    }

    /** The proposal's owner, who answers. */
    public function getOwner(): ?Person
    {
        return $this->proposal->getProposer();
    }

    public function isParty(?Person $person): bool
    {
        return null !== $person && ($this->isRequester($person) || $this->isOwner($person));
    }

    public function isRequester(?Person $person): bool
    {
        return null !== $person && $person->getId() === $this->requester->getId();
    }

    public function isOwner(?Person $person): bool
    {
        return null !== $person && $person->getId() === $this->getOwner()?->getId();
    }

    public function getRequest(): ?AreaRequest
    {
        return $this->request;
    }

    public function setRequest(?AreaRequest $request): static
    {
        $this->request = $request;

        return $this;
    }

    public function getIntroduction(): string
    {
        return $this->introduction;
    }

    public function setIntroduction(string $introduction): static
    {
        $this->introduction = $introduction;

        return $this;
    }

    public function getPlace(): string
    {
        return $this->place;
    }

    public function setPlace(string $place): static
    {
        $this->place = $place;

        return $this;
    }

    public function getRespondBy(): \DateTimeImmutable
    {
        return $this->respondBy;
    }

    public function setRespondBy(\DateTimeImmutable $respondBy): static
    {
        $this->respondBy = $respondBy;

        return $this;
    }

    public function getAnsweredAt(): ?\DateTimeImmutable
    {
        return $this->answeredAt;
    }

    public function setAnsweredAt(?\DateTimeImmutable $answeredAt): static
    {
        $this->answeredAt = $answeredAt;

        return $this;
    }

    public function getEndedAt(): ?\DateTimeImmutable
    {
        return $this->endedAt;
    }

    public function setEndedAt(?\DateTimeImmutable $endedAt): static
    {
        $this->endedAt = $endedAt;

        return $this;
    }

    public function getLastActivityAt(): \DateTimeImmutable
    {
        return $this->lastActivityAt;
    }

    public function setLastActivityAt(\DateTimeImmutable $lastActivityAt): static
    {
        $this->lastActivityAt = $lastActivityAt;

        return $this;
    }

    /**
     * @return Collection<int, AreaMatchMessage>
     */
    public function getMessages(): Collection
    {
        return $this->messages;
    }

    public function addMessage(AreaMatchMessage $message): static
    {
        if (!$this->messages->contains($message)) {
            $this->messages->add($message);
            $message->setMatch($this);
        }

        return $this;
    }

    /** Whether both parties may write to each other. */
    public function isConversationOpen(): bool
    {
        return \in_array($this->place, AreaMatchWorkflow::CONVERSATION_PLACES, true);
    }

    /** How many messages of the other party this person has not read yet. */
    public function countUnreadFor(Person $person): int
    {
        return $this->messages->filter(
            static fn (AreaMatchMessage $message): bool => null === $message->getReadAt() && $message->getAuthor()->getId() !== $person->getId(),
        )->count();
    }
}
