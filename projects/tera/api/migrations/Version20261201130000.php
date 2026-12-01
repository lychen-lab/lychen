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
        'address',
        'land',
        'land_area',
        'land_cultivation_plan',
        'land_deal',
        'land_greenhouse',
        'land_harvest_entry',
        'land_proposal',
        'land_request',
        'land_role',
        'land_task',
        'seed_stock',
        'seed_stock_entry',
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
