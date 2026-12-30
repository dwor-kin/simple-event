<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261231100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Seat reservation: event version, participant role, one registration per user and event';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE event ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE event_registry ADD role VARCHAR(20) DEFAULT \'participant\' NOT NULL, CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE UNIQUE INDEX unique_event_user ON event_registry (event_uuid, user_uuid)');
    }

    public function down(Schema $schema): void
    {
        // The foreign key on event_uuid needs its own index before the unique one can go.
        if (!$schema->getTable('event_registry')->hasIndex('IDX_8B44F4DACEB41C0D')) {
            $this->addSql('CREATE INDEX IDX_8B44F4DACEB41C0D ON event_registry (event_uuid)');
        }

        $this->addSql('DROP INDEX unique_event_user ON event_registry');
        $this->addSql('ALTER TABLE event_registry DROP role, CHANGE created_at created_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE event DROP version');
    }
}
