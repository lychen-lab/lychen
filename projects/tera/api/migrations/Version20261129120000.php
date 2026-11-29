<?php

declare(strict_types=1);

namespace DoctrineDefaultMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Tera's rows are identified by a uuid instead of a ULID: each table's `ulid` column becomes
 * `uuid`, its unique index takes the name Doctrine gives the new column.
 *
 * Nothing else changes: on PostgreSQL both ULIDs and uuids are stored in a native UUID column,
 * so every row keeps its 128 bits and the identifier the API gives it now is the RFC 4122 form
 * of the same value. New rows get a uuid v7, time-ordered like a ULID.
 */
final class Version20261129120000 extends AbstractMigration
{
    /**
     * Table => [index on `ulid`, index on `uuid`].
     */
    private const array TABLES = [
        'address' => ['UNIQ_D4E6F81C288C859', 'UNIQ_D4E6F81D17F50A6'],
        'land' => ['UNIQ_A800D5D8C288C859', 'UNIQ_A800D5D8D17F50A6'],
        'land_api_key' => ['UNIQ_D10E99FCC288C859', 'UNIQ_D10E99FCD17F50A6'],
        'land_area' => ['UNIQ_446006A1C288C859', 'UNIQ_446006A1D17F50A6'],
        'land_area_parameter' => ['UNIQ_3224D9B9C288C859', 'UNIQ_3224D9B9D17F50A6'],
        'land_area_setting' => ['UNIQ_4B8C7A1EC288C859', 'UNIQ_4B8C7A1ED17F50A6'],
        'land_cultivation_plan' => ['UNIQ_CF8A64A3C288C859', 'UNIQ_CF8A64A3D17F50A6'],
        'land_deal' => ['UNIQ_700AFADFC288C859', 'UNIQ_700AFADFD17F50A6'],
        'land_greenhouse' => ['UNIQ_CA2FB0A9C288C859', 'UNIQ_CA2FB0A9D17F50A6'],
        'land_greenhouse_parameter' => ['UNIQ_321961B4C288C859', 'UNIQ_321961B4D17F50A6'],
        'land_greenhouse_setting' => ['UNIQ_2B14AD7BC288C859', 'UNIQ_2B14AD7BD17F50A6'],
        'land_harvest_entry' => ['UNIQ_4EBD87CBC288C859', 'UNIQ_4EBD87CBD17F50A6'],
        'land_member' => ['UNIQ_DBD7ECAFC288C859', 'UNIQ_DBD7ECAFD17F50A6'],
        'land_member_invitation' => ['UNIQ_F61C7411C288C859', 'UNIQ_F61C7411D17F50A6'],
        'land_member_setting' => ['UNIQ_AD4F0279C288C859', 'UNIQ_AD4F0279D17F50A6'],
        'land_proposal' => ['UNIQ_8548D9C8C288C859', 'UNIQ_8548D9C8D17F50A6'],
        'land_request' => ['UNIQ_238BFBFEC288C859', 'UNIQ_238BFBFED17F50A6'],
        'land_role' => ['UNIQ_C49DB1A3C288C859', 'UNIQ_C49DB1A3D17F50A6'],
        'land_setting' => ['UNIQ_8768CCF9C288C859', 'UNIQ_8768CCF9D17F50A6'],
        'land_task' => ['UNIQ_C18AE0ECC288C859', 'UNIQ_C18AE0ECD17F50A6'],
        'person_api_key' => ['UNIQ_EB8C5E14C288C859', 'UNIQ_EB8C5E14D17F50A6'],
        'seed_stock' => ['UNIQ_7F3E4F70C288C859', 'UNIQ_7F3E4F70D17F50A6'],
        'seed_stock_entry' => ['UNIQ_3FC1134AC288C859', 'UNIQ_3FC1134AD17F50A6'],
    ];

    public function getDescription(): string
    {
        return 'Rename every ulid column to uuid, and its unique index.';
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
