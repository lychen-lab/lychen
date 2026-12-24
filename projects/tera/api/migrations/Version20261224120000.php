<?php

declare(strict_types=1);

namespace DoctrineDefaultMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Every row is identified by a uuid v7: those created while tera identified them by a ULID, whose
 * value Version20261129120000 kept, get a new one.
 *
 * Flora did the same for its plants: a harvest that names one by a former ULID refers to nothing
 * anymore, and goes.
 */
final class Version20261224120000 extends AbstractMigration
{
    private const array TABLES = [
        'address',
        'land',
        'land_api_key',
        'land_area',
        'land_area_parameter',
        'land_area_setting',
        'land_cultivation_plan',
        'land_deal',
        'land_greenhouse',
        'land_greenhouse_parameter',
        'land_greenhouse_setting',
        'land_harvest_entry',
        'land_member',
        'land_member_invitation',
        'land_member_setting',
        'land_proposal',
        'land_request',
        'land_role',
        'land_setting',
        'land_task',
        'person_api_key',
        'seed_stock',
        'seed_stock_entry',
    ];

    public function getDescription(): string
    {
        return 'Give a uuid v7 to every row that still holds a ULID.';
    }

    public function up(Schema $schema): void
    {
        // The version is null for a value that is no RFC 9562 uuid.
        $this->addSql('DELETE FROM land_harvest_entry WHERE uuid_extract_version(plant_id) IS DISTINCT FROM 7');

        foreach (self::TABLES as $table) {
            $this->addSql(\sprintf('UPDATE %s SET uuid = uuidv7() WHERE uuid_extract_version(uuid) IS DISTINCT FROM 7', $table));
        }
    }

    public function down(Schema $schema): void
    {
        // The former values are gone, and the new ones fit the same columns.
    }
}
