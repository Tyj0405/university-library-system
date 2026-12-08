<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208075615 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE edition_publishers DROP FOREIGN KEY `FK_4A57685640C86FCE`');
        $this->addSql('ALTER TABLE edition_publishers DROP FOREIGN KEY `FK_4A57685674281A5E`');
        $this->addSql('DROP TABLE edition_publishers');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE edition_publishers (edition_id INT NOT NULL, publisher_id INT NOT NULL, INDEX IDX_4A57685640C86FCE (publisher_id), INDEX IDX_4A57685674281A5E (edition_id), PRIMARY KEY (edition_id, publisher_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE edition_publishers ADD CONSTRAINT `FK_4A57685640C86FCE` FOREIGN KEY (publisher_id) REFERENCES publisher (id)');
        $this->addSql('ALTER TABLE edition_publishers ADD CONSTRAINT `FK_4A57685674281A5E` FOREIGN KEY (edition_id) REFERENCES edition (id)');
    }
}
