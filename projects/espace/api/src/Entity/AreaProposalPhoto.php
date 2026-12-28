<?php

namespace App\Entity;

use App\Entity\Enum\PhotoStatus;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;

/**
 * A photo of a proposal: the object its owner uploads straight to the storage (PhotoStorage),
 * which the API never serves itself. Removing one removes its object
 * (AreaProposalPhotoStorageListener), as does removing its proposal.
 */
#[ORM\Entity]
class AreaProposalPhoto extends AbstractIdOrmAndUuidApiIdentified
{
    use CreatedAtTrait;

    #[ORM\ManyToOne(inversedBy: 'photos')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private AreaProposal $proposal;

    /**
     * Where the object lies in the bucket: where the browser uploads it, then, once the photo is
     * ready, where its clean copy is, which no URL lets anyone write to (ConfirmPhotoProcessor).
     */
    #[ORM\Column(length: 255, unique: true)]
    private string $objectKey;

    #[ORM\Column(length: 32)]
    private string $contentType;

    /**
     * In bytes: as announced before the upload, which is checked, then that of the clean copy.
     */
    #[ORM\Column]
    private int $size;

    #[ORM\Column(length: 16, enumType: PhotoStatus::class)]
    private PhotoStatus $status = PhotoStatus::Pending;

    /**
     * Its rank among the proposal's photos, from 0: the first one is the cover.
     */
    #[ORM\Column]
    private int $position = 0;

    public function getProposal(): ?AreaProposal
    {
        return $this->proposal ?? null;
    }

    public function setProposal(AreaProposal $proposal): static
    {
        $this->proposal = $proposal;

        return $this;
    }

    public function getObjectKey(): ?string
    {
        return $this->objectKey ?? null;
    }

    public function setObjectKey(string $objectKey): static
    {
        $this->objectKey = $objectKey;

        return $this;
    }

    public function getContentType(): ?string
    {
        return $this->contentType ?? null;
    }

    public function setContentType(string $contentType): static
    {
        $this->contentType = $contentType;

        return $this;
    }

    public function getSize(): ?int
    {
        return $this->size ?? null;
    }

    public function setSize(int $size): static
    {
        $this->size = $size;

        return $this;
    }

    public function getStatus(): PhotoStatus
    {
        return $this->status;
    }

    public function setStatus(PhotoStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function isReady(): bool
    {
        return PhotoStatus::Ready === $this->status;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): static
    {
        $this->position = $position;

        return $this;
    }
}
