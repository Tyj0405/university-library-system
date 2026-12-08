<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208112831 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alias_set DROP FOREIGN KEY `FK_C39A985121DE0C6C`');
        $this->addSql('ALTER TABLE alias_set ADD CONSTRAINT FK_C39A985121DE0C6C FOREIGN KEY (primary_id) REFERENCES alias (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alias_set DROP FOREIGN KEY FK_C39A985121DE0C6C');
        $this->addSql('ALTER TABLE alias_set ADD CONSTRAINT `FK_C39A985121DE0C6C` FOREIGN KEY (primary_id) REFERENCES alias_set (id)');
    }
}
