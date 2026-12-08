<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208152138 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE alias_language');
        $this->addSql('ALTER TABLE alias ADD language_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE alias ADD CONSTRAINT FK_E16C6B9482F1BAF4 FOREIGN KEY (language_id) REFERENCES language (id)');
        $this->addSql('CREATE INDEX IDX_E16C6B9482F1BAF4 ON alias (language_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE alias_language (language_id INT NOT NULL, INDEX IDX_71ED75BC82F1BAF4 (language_id), PRIMARY KEY (language_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE alias DROP FOREIGN KEY FK_E16C6B9482F1BAF4');
        $this->addSql('DROP INDEX IDX_E16C6B9482F1BAF4 ON alias');
        $this->addSql('ALTER TABLE alias DROP language_id');
    }
}
