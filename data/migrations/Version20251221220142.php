<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251221220142 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE OpenMic ADD venue_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE OpenMic ADD CONSTRAINT FK_B6E051BD40A73EBA FOREIGN KEY (venue_id) REFERENCES Venue (id)');
        $this->addSql('CREATE INDEX IDX_B6E051BD40A73EBA ON OpenMic (venue_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE OpenMic DROP FOREIGN KEY FK_B6E051BD40A73EBA');
        $this->addSql('DROP INDEX IDX_B6E051BD40A73EBA ON OpenMic');
        $this->addSql('ALTER TABLE OpenMic DROP venue_id');
    }
}
