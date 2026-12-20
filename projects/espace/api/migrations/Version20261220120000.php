<?php

declare(strict_types=1);

namespace DoctrineDefaultMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261220120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Listing details: kind of space, location (postal code, geocoded coordinates), what a space offers, its rules, what its owner expects, availability; the kinds and radius a request looks for.';
    }

    public function up(Schema $schema): void
    {
        foreach (['area_proposal', 'area_request'] as $table) {
            $this->addSql("ALTER TABLE {$table} ADD postal_code VARCHAR(10) DEFAULT NULL");
            $this->addSql("ALTER TABLE {$table} ADD latitude DOUBLE PRECISION DEFAULT NULL");
            $this->addSql("ALTER TABLE {$table} ADD longitude DOUBLE PRECISION DEFAULT NULL");
            $this->addSql("ALTER TABLE {$table} ADD available_from DATE DEFAULT NULL");
            $this->addSql("ALTER TABLE {$table} ADD available_until DATE DEFAULT NULL");
        }

        $this->addSql('ALTER TABLE area_proposal ADD area_type VARCHAR(32) DEFAULT NULL');
        $this->addSql('ALTER TABLE area_proposal ADD water_access BOOLEAN DEFAULT NULL');
        $this->addSql('ALTER TABLE area_proposal ADD tools_available BOOLEAN DEFAULT NULL');
        $this->addSql('ALTER TABLE area_proposal ADD storage_available BOOLEAN DEFAULT NULL');
        $this->addSql('ALTER TABLE area_proposal ADD accessible_for_reduced_mobility BOOLEAN DEFAULT NULL');
        $this->addSql('ALTER TABLE area_proposal ADD sun_exposure VARCHAR(32) DEFAULT NULL');
        $this->addSql('ALTER TABLE area_proposal ADD soil_type VARCHAR(32) DEFAULT NULL');
        $this->addSql('ALTER TABLE area_proposal ADD compensation VARCHAR(32) DEFAULT NULL');
        // The existing listings have no rules: an empty list, then no default, as mapped.
        $this->addSql("ALTER TABLE area_proposal ADD rules JSON DEFAULT '[]' NOT NULL");
        $this->addSql('ALTER TABLE area_proposal ALTER rules DROP DEFAULT');

        $this->addSql("ALTER TABLE area_request ADD area_types JSONB DEFAULT '[]' NOT NULL");
        $this->addSql('ALTER TABLE area_request ALTER area_types DROP DEFAULT');
        $this->addSql('ALTER TABLE area_request ADD search_radius INT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE area_request DROP area_types');
        $this->addSql('ALTER TABLE area_request DROP search_radius');

        foreach (['area_type', 'water_access', 'tools_available', 'storage_available', 'accessible_for_reduced_mobility', 'sun_exposure', 'soil_type', 'compensation', 'rules'] as $column) {
            $this->addSql("ALTER TABLE area_proposal DROP {$column}");
        }

        foreach (['area_proposal', 'area_request'] as $table) {
            foreach (['postal_code', 'latitude', 'longitude', 'available_from', 'available_until'] as $column) {
                $this->addSql("ALTER TABLE {$table} DROP {$column}");
            }
        }
    }
}
