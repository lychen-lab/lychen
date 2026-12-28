<?php

declare(strict_types=1);

namespace DoctrineDefaultMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261215100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Store journal_entry.occurred_at in UTC, as every other date-time column (Types::DATETIME_UTC_IMMUTABLE): no time zone in the column.';
    }

    public function up(Schema $schema): void
    {
        // AT TIME ZONE 'UTC' gives the instant's UTC wall clock, whatever the session's time zone.
        $this->addSql('ALTER TABLE journal_entry ALTER occurred_at TYPE TIMESTAMP(0) WITHOUT TIME ZONE USING occurred_at AT TIME ZONE \'UTC\'');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE journal_entry ALTER occurred_at TYPE TIMESTAMP(0) WITH TIME ZONE USING occurred_at AT TIME ZONE \'UTC\'');
    }
}
