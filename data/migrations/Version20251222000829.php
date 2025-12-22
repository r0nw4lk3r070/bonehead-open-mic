<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251222000829 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE Venue ADD address_id INT DEFAULT NULL, DROP country');
        $this->addSql('ALTER TABLE Venue ADD CONSTRAINT FK_50503409F5B7AF75 FOREIGN KEY (address_id) REFERENCES Address (id)');
        $this->addSql('CREATE INDEX IDX_50503409F5B7AF75 ON Venue (address_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE Venue DROP FOREIGN KEY FK_50503409F5B7AF75');
        $this->addSql('DROP INDEX IDX_50503409F5B7AF75 ON Venue');
        $this->addSql('ALTER TABLE Venue ADD country VARCHAR(3) NOT NULL, DROP address_id');
    }
}
