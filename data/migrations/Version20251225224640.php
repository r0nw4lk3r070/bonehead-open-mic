<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251225224640 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE Player (id INT AUTO_INCREMENT NOT NULL, event_id INT DEFAULT NULL, user_id INT DEFAULT NULL, INDEX IDX_9FB57F5371F7E88B (event_id), INDEX IDX_9FB57F53A76ED395 (user_id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE Player ADD CONSTRAINT FK_9FB57F5371F7E88B FOREIGN KEY (event_id) REFERENCES Event (id)');
        $this->addSql('ALTER TABLE Player ADD CONSTRAINT FK_9FB57F53A76ED395 FOREIGN KEY (user_id) REFERENCES User (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE Player DROP FOREIGN KEY FK_9FB57F5371F7E88B');
        $this->addSql('ALTER TABLE Player DROP FOREIGN KEY FK_9FB57F53A76ED395');
        $this->addSql('DROP TABLE Player');
    }
}
