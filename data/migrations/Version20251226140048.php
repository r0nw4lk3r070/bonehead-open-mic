<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251226140048 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE FavouriteOpenMic (id INT AUTO_INCREMENT NOT NULL, user_id INT DEFAULT NULL, openMic_id INT DEFAULT NULL, INDEX IDX_78223D71A76ED395 (user_id), INDEX IDX_78223D71E7302578 (openMic_id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE FavouriteOpenMic ADD CONSTRAINT FK_78223D71A76ED395 FOREIGN KEY (user_id) REFERENCES User (id)');
        $this->addSql('ALTER TABLE FavouriteOpenMic ADD CONSTRAINT FK_78223D71E7302578 FOREIGN KEY (openMic_id) REFERENCES OpenMic (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE FavouriteOpenMic DROP FOREIGN KEY FK_78223D71A76ED395');
        $this->addSql('ALTER TABLE FavouriteOpenMic DROP FOREIGN KEY FK_78223D71E7302578');
        $this->addSql('DROP TABLE FavouriteOpenMic');
    }
}
