<?php

declare(strict_types=1);

namespace DoctrineDefaultMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * The catalogue's rows are identified by a uuid instead of a ULID: each table's `ulid` column
 * becomes `uuid`, its unique index takes the name Doctrine gives the new column.
 *
 * A row whose value is not a uuid v7, as a ULID's is not, gets a new one. The fixtures' plants,
 * whose ids lychen/fixtures freezes, already hold one and keep it.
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
        return 'Rename every ulid column of the catalogue to uuid, with uuids v7 only.';
    }

    public function up(Schema $schema): void
    {
        foreach (self::TABLES as $table => [$ulidIndex, $uuidIndex]) {
            $this->addSql(\sprintf('ALTER TABLE %s RENAME COLUMN ulid TO uuid', $table));
            $this->addSql(\sprintf('ALTER INDEX %s RENAME TO %s', $ulidIndex, $uuidIndex));
            // The version is null for a value that is no RFC 9562 uuid.
            $this->addSql(\sprintf('UPDATE %s SET uuid = uuidv7() WHERE uuid_extract_version(uuid) IS DISTINCT FROM 7', $table));
        }
    }

    public function down(Schema $schema): void
    {
        // The values stay: a ulid column takes any 128 bits, and the former ones are gone.
        foreach (self::TABLES as $table => [$ulidIndex, $uuidIndex]) {
            $this->addSql(\sprintf('ALTER INDEX %s RENAME TO %s', $uuidIndex, $ulidIndex));
            $this->addSql(\sprintf('ALTER TABLE %s RENAME COLUMN uuid TO ulid', $table));
        }
    }
}
