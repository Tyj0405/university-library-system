<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208154503 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE language ADD iso_code1 CHAR(2) DEFAULT NULL, ADD iso_code2t CHAR(3) DEFAULT NULL, ADD iso_code2b CHAR(3) DEFAULT NULL, ADD iso_code3 CHAR(3) DEFAULT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D4DB71B5F6D25E0 ON language (iso_code1)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D4DB71B5E428636 ON language (iso_code2t)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D4DB71B5FA963367 ON language (iso_code2b)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D4DB71B5E16344CC ON language (iso_code3)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_D4DB71B5F6D25E0 ON language');
        $this->addSql('DROP INDEX UNIQ_D4DB71B5E428636 ON language');
        $this->addSql('DROP INDEX UNIQ_D4DB71B5FA963367 ON language');
        $this->addSql('DROP INDEX UNIQ_D4DB71B5E16344CC ON language');
        $this->addSql('ALTER TABLE language DROP iso_code1, DROP iso_code2t, DROP iso_code2b, DROP iso_code3');
    }
}
