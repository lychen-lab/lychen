<?php

declare(strict_types=1);

namespace DoctrineDefaultMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * The catalogue's rows are identified by a uuid instead of a ULID: each table's `ulid` column
 * becomes `uuid`, its unique index takes the name Doctrine gives the new column.
 *
 * Nothing else changes: on PostgreSQL both ULIDs and uuids are stored in a native UUID column,
 * so every row keeps its 128 bits, which other APIs refer to (tera's `plantId`). New rows get a
 * uuid v7, time-ordered like a ULID.
 */
final class Version20261224120000 extends AbstractMigration
{
    /**
     * Table => [index on `ulid`, index on `uuid`].
     */
    private const array TABLES = [
        'consumption_method' => ['UNIQ_CD3E630BC288C859', 'UNIQ_CD3E630BD17F50A6'],
        'cultivation' => ['UNIQ_ACAFA797C288C859', 'UNIQ_ACAFA797D17F50A6'],
        'exposure' => ['UNIQ_398F29CDC288C859', 'UNIQ_398F29CDD17F50A6'],
        'family' => ['UNIQ_A5E6215BC288C859', 'UNIQ_A5E6215BD17F50A6'],
        'lunar_type' => ['UNIQ_2BF6832FC288C859', 'UNIQ_2BF6832FD17F50A6'],
        'maturity' => ['UNIQ_4636E0E8C288C859', 'UNIQ_4636E0E8D17F50A6'],
        'part' => ['UNIQ_490F70C6C288C859', 'UNIQ_490F70C6D17F50A6'],
        'plant' => ['UNIQ_AB030D72C288C859', 'UNIQ_AB030D72D17F50A6'],
        'plant_part' => ['UNIQ_2AE7B0D4C288C859', 'UNIQ_2AE7B0D4D17F50A6'],
        'soil_type' => ['UNIQ_502D4F91C288C859', 'UNIQ_502D4F91D17F50A6'],
        'species' => ['UNIQ_A50FF712C288C859', 'UNIQ_A50FF712D17F50A6'],
    ];

    public function getDescription(): string
    {
        return 'Rename every ulid column of the catalogue to uuid, and its unique index.';
    }

    public function up(Schema $schema): void
    {
        foreach (self::TABLES as $table => [$ulidIndex, $uuidIndex]) {
            $this->addSql(\sprintf('ALTER TABLE %s RENAME COLUMN ulid TO uuid', $table));
            $this->addSql(\sprintf('ALTER INDEX %s RENAME TO %s', $ulidIndex, $uuidIndex));
        }
    }

    public function down(Schema $schema): void
    {
        foreach (self::TABLES as $table => [$ulidIndex, $uuidIndex]) {
            $this->addSql(\sprintf('ALTER INDEX %s RENAME TO %s', $uuidIndex, $ulidIndex));
            $this->addSql(\sprintf('ALTER TABLE %s RENAME COLUMN uuid TO ulid', $table));
        }
    }
}
