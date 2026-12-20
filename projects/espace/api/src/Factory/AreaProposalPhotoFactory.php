<?php

namespace App\Factory;

use App\Entity\AreaProposalPhoto;
use App\Entity\Enum\PhotoStatus;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

use function Zenstruck\Foundry\lazy;

/**
 * A photo whose object the tests put in InMemoryPhotoStorage themselves: the fixtures have none.
 *
 * @extends PersistentObjectFactory<AreaProposalPhoto>
 */
final class AreaProposalPhotoFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return AreaProposalPhoto::class;
    }

    public function ready(): self
    {
        return $this->with(['status' => PhotoStatus::Ready]);
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'proposal' => lazy(static fn () => AreaProposalFactory::randomOrCreate()),
            'objectKey' => 'area-proposals/'.self::faker()->uuid().'.jpg',
            'contentType' => 'image/jpeg',
            'size' => self::faker()->numberBetween(10_000, 4_000_000),
            'status' => PhotoStatus::Pending,
        ];
    }

    #[\Override]
    protected function initialize(): static
    {
        return $this;
    }
}
