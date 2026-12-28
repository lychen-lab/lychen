<?php

declare(strict_types=1);

namespace DoctrineDefaultMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261228150000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'The latest activity of a contact, which orders their list: the request, an answer, a message or the end.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE area_match ADD last_activity_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL');
        // GREATEST ignores the nulls: created_at always is there.
        $this->addSql('UPDATE area_match m SET last_activity_at = GREATEST(m.created_at, m.answered_at, m.ended_at, (SELECT MAX(message.created_at) FROM area_match_message message WHERE message.match_id = m.id))');
        $this->addSql('ALTER TABLE area_match ALTER last_activity_at DROP DEFAULT, ALTER last_activity_at SET NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE area_match DROP last_activity_at');
    }
}
