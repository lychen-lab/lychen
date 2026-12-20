<?php

namespace App\Command;

use App\Storage\PhotoStorage;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Creates the photos' bucket where it does not exist yet: once per environment (locally, after
 * the first `dev`).
 */
#[AsCommand(name: 'app:photo-storage:setup', description: 'Creates the bucket of the proposals\' photos if it does not exist.')]
final readonly class SetupPhotoStorageCommand
{
    public function __construct(private PhotoStorage $storage)
    {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $io->success($this->storage->createBucket() ? 'The bucket was created.' : 'The bucket already exists.');

        return 0;
    }
}
