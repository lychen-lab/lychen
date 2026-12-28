<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;

/**
 * A message of one party of an accepted contact to the other. Plain text, never HTML: the front
 * shows it as text.
 */
#[ORM\Entity]
#[ORM\Index(name: 'area_match_message_match_created_at', columns: ['match_id', 'created_at'])]
class AreaMatchMessage extends AbstractIdOrmAndUuidApiIdentified
{
    use CreatedAtTrait;

    #[ORM\ManyToOne(inversedBy: 'messages')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private AreaMatch $match;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Person $author;

    #[ORM\Column(type: Types::TEXT)]
    private string $content;

    /** When the other party read it. */
    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $readAt = null;

    public function getMatch(): AreaMatch
    {
        return $this->match;
    }

    public function setMatch(AreaMatch $match): static
    {
        $this->match = $match;

        return $this;
    }

    public function getAuthor(): Person
    {
        return $this->author;
    }

    public function setAuthor(Person $author): static
    {
        $this->author = $author;

        return $this;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getReadAt(): ?\DateTimeImmutable
    {
        return $this->readAt;
    }

    public function setReadAt(?\DateTimeImmutable $readAt): static
    {
        $this->readAt = $readAt;

        return $this;
    }
}
