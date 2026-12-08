<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208145024 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE author_type ADD description VARCHAR(255) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_6831DFF6EA750E8 ON author_type (label)');
        $this->addSql('ALTER TABLE book_condition ADD description VARCHAR(255) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_AF789E05EA750E8 ON book_condition (label)');
        $this->addSql('ALTER TABLE edition_format ADD description VARCHAR(255) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_3D23C6C7EA750E8 ON edition_format (label)');
        $this->addSql('ALTER TABLE edition_status ADD description VARCHAR(255) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9899D104EA750E8 ON edition_status (label)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D4DB71B5EA750E8 ON language (label)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_6DC7877EEA750E8 ON publisher_type (label)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_751DE611EA750E8 ON work_type (label)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_6831DFF6EA750E8 ON author_type');
        $this->addSql('ALTER TABLE author_type DROP description');
        $this->addSql('DROP INDEX UNIQ_AF789E05EA750E8 ON book_condition');
        $this->addSql('ALTER TABLE book_condition DROP description');
        $this->addSql('DROP INDEX UNIQ_3D23C6C7EA750E8 ON edition_format');
        $this->addSql('ALTER TABLE edition_format DROP description');
        $this->addSql('DROP INDEX UNIQ_9899D104EA750E8 ON edition_status');
        $this->addSql('ALTER TABLE edition_status DROP description');
        $this->addSql('DROP INDEX UNIQ_D4DB71B5EA750E8 ON language');
        $this->addSql('DROP INDEX UNIQ_6DC7877EEA750E8 ON publisher_type');
        $this->addSql('DROP INDEX UNIQ_751DE611EA750E8 ON work_type');
    }
}
