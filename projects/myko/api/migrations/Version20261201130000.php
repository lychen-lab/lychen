<?php

declare(strict_types=1);

namespace DoctrineDefaultMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * `updated_at` is now set on creation too, where it stayed null until the first change: the rows
 * never changed since they were created get their creation date, so that old and new rows mean
 * the same.
 */
final class Version20261201130000 extends AbstractMigration
{
    private const array TABLES = [
        'fungus_species',
        'harvest',
        'inoculation',
        'journal_entry',
        'mushroom_log',
        'strain',
        'wood_species',
        'zone',
    ];

    public function getDescription(): string
    {
        return 'Backfill updated_at with created_at where it is null.';
    }

    public function up(Schema $schema): void
    {
        foreach (self::TABLES as $table) {
            $this->addSql(\sprintf('UPDATE %s SET updated_at = created_at WHERE updated_at IS NULL', $table));
        }
    }

    public function down(Schema $schema): void
    {
        // The dates stay: nothing tells the backfilled rows from those created or changed since.
    }
}
