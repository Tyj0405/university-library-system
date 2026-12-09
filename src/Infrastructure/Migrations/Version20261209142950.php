<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261209142950 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE card_renewal (id INT AUTO_INCREMENT NOT NULL, expires_at DATETIME NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, library_card_id INT NOT NULL, INDEX IDX_AA1ECDBE300D2210 (library_card_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE library_card (card_holder_name VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, user_id INT NOT NULL, PRIMARY KEY (user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE card_renewal ADD CONSTRAINT FK_AA1ECDBE300D2210 FOREIGN KEY (library_card_id) REFERENCES library_card (user_id)');
        $this->addSql('ALTER TABLE library_card ADD CONSTRAINT FK_B0DB52BEA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE card_renewal DROP FOREIGN KEY FK_AA1ECDBE300D2210');
        $this->addSql('ALTER TABLE library_card DROP FOREIGN KEY FK_B0DB52BEA76ED395');
        $this->addSql('DROP TABLE card_renewal');
        $this->addSql('DROP TABLE library_card');
    }
}
