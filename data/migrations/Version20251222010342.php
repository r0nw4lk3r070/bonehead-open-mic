<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251222010342 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE Venue ADD user_id INT DEFAULT NULL, DROP createdBy');
        $this->addSql('ALTER TABLE Venue ADD CONSTRAINT FK_50503409A76ED395 FOREIGN KEY (user_id) REFERENCES User (id)');
        $this->addSql('CREATE INDEX IDX_50503409A76ED395 ON Venue (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE Venue DROP FOREIGN KEY FK_50503409A76ED395');
        $this->addSql('DROP INDEX IDX_50503409A76ED395 ON Venue');
        $this->addSql('ALTER TABLE Venue ADD createdBy INT NOT NULL, DROP user_id');
    }
}
