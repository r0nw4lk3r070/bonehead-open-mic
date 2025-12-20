<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251220141928 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE Client CHANGE name name VARCHAR(255) NOT NULL, CHANGE icon icon VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE Person CHANGE image image VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE User DROP class, CHANGE password password VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE Client CHANGE icon icon VARCHAR(100) NOT NULL, CHANGE name name VARCHAR(40) NOT NULL');
        $this->addSql('ALTER TABLE Person CHANGE image image VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE User ADD class VARCHAR(255) NOT NULL, CHANGE password password VARCHAR(100) NOT NULL');
    }
}
