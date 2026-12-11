<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261209184155 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE booking ADD start_at DATETIME NOT NULL, ADD end_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY `FK_A891181F6BF700BD`');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE booking DROP start_at, DROP end_at');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT `FK_A891181F6BF700BD` FOREIGN KEY (status_id) REFERENCES edition_status (id)');
    }
}
