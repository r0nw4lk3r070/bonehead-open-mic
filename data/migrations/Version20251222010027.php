<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251222010027 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE OpenMic ADD user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE OpenMic ADD CONSTRAINT FK_B6E051BDA76ED395 FOREIGN KEY (user_id) REFERENCES User (id)');
        $this->addSql('CREATE INDEX IDX_B6E051BDA76ED395 ON OpenMic (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE OpenMic DROP FOREIGN KEY FK_B6E051BDA76ED395');
        $this->addSql('DROP INDEX IDX_B6E051BDA76ED395 ON OpenMic');
        $this->addSql('ALTER TABLE OpenMic DROP user_id');
    }
}
