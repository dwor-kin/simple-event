<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261230200000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Booking: UUID id, user_uuid, event_uuid and status';
    }

    public function up(Schema $schema): void
    {
        // Old rows have no UUID id and no status, so there is nothing safe to convert them to.
        $this->abortIf((int) $this->connection->fetchOne('SELECT COUNT(*) FROM booking') > 0, 'Table booking is not empty.');

        $this->addSql('DROP INDEX unique_user_event ON booking');
        $this->addSql('ALTER TABLE booking ADD user_uuid VARCHAR(36) NOT NULL, ADD event_uuid VARCHAR(36) NOT NULL, ADD status VARCHAR(20) NOT NULL, DROP user, DROP event, CHANGE id id VARCHAR(36) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX unique_user_event ON booking (user_uuid, event_uuid)');
    }

    public function down(Schema $schema): void
    {
        $this->abortIf((int) $this->connection->fetchOne('SELECT COUNT(*) FROM booking') > 0, 'Table booking is not empty.');

        $this->addSql('DROP INDEX unique_user_event ON booking');
        $this->addSql('ALTER TABLE booking ADD user VARCHAR(36) NOT NULL, ADD event VARCHAR(36) NOT NULL, DROP user_uuid, DROP event_uuid, DROP status, CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX unique_user_event ON booking (user, event)');
    }
}
