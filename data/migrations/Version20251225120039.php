<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251225120039 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE Event (startTime DATETIME NOT NULL, cancelled TINYINT NOT NULL, placeholder TINYINT NOT NULL, preCheckIn INT NOT NULL, id INT AUTO_INCREMENT NOT NULL, openMic_id INT DEFAULT NULL, venue_id INT DEFAULT NULL, INDEX IDX_FA6F25A3E7302578 (openMic_id), INDEX IDX_FA6F25A340A73EBA (venue_id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE Event ADD CONSTRAINT FK_FA6F25A3E7302578 FOREIGN KEY (openMic_id) REFERENCES OpenMic (id)');
        $this->addSql('ALTER TABLE Event ADD CONSTRAINT FK_FA6F25A340A73EBA FOREIGN KEY (venue_id) REFERENCES Venue (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE Event DROP FOREIGN KEY FK_FA6F25A3E7302578');
        $this->addSql('ALTER TABLE Event DROP FOREIGN KEY FK_FA6F25A340A73EBA');
        $this->addSql('DROP TABLE Event');
    }
}
