<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251221173402 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE Address (add1 VARCHAR(50) NOT NULL, add2 VARCHAR(50) DEFAULT NULL, add3 VARCHAR(50) DEFAULT NULL, city VARCHAR(50) NOT NULL, postcode VARCHAR(10) NOT NULL, id INT AUTO_INCREMENT NOT NULL, country VARCHAR(3) NOT NULL, longitude DOUBLE PRECISION DEFAULT NULL, latitude DOUBLE PRECISION DEFAULT NULL, PRIMARY KEY (id))');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE Address');
    }
}
