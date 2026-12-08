<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208144054 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE alias_set_primary (set_id INT NOT NULL, alias_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_34EE67D65E564AE2 (alias_id), PRIMARY KEY (set_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE alias_set_primary ADD CONSTRAINT FK_34EE67D610FB0D18 FOREIGN KEY (set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE alias_set_primary ADD CONSTRAINT FK_34EE67D65E564AE2 FOREIGN KEY (alias_id) REFERENCES alias (id)');
        $this->addSql('ALTER TABLE alias_set DROP FOREIGN KEY `FK_C39A985121DE0C6C`');
        $this->addSql('DROP INDEX UNIQ_C39A985121DE0C6C ON alias_set');
        $this->addSql('ALTER TABLE alias_set DROP primary_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alias_set_primary DROP FOREIGN KEY FK_34EE67D610FB0D18');
        $this->addSql('ALTER TABLE alias_set_primary DROP FOREIGN KEY FK_34EE67D65E564AE2');
        $this->addSql('DROP TABLE alias_set_primary');
        $this->addSql('ALTER TABLE alias_set ADD primary_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE alias_set ADD CONSTRAINT `FK_C39A985121DE0C6C` FOREIGN KEY (primary_id) REFERENCES alias_set (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_C39A985121DE0C6C ON alias_set (primary_id)');
    }
}
