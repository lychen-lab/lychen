<?php

declare(strict_types=1);

namespace DoctrineDefaultMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * `updated_at` is now set on creation too. The species the first migration inserted have none:
 * they get their creation date, so that they mean the same as the rows created since.
 */
final class Version20261216120000 extends AbstractMigration
{
    private const array TABLES = [
        'fungus_species',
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
