<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261209170842 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE author DROP INDEX IDX_BDAFD8C8BFE653D0, ADD UNIQUE INDEX UNIQ_BDAFD8C8BFE653D0 (image_set_id)');
        $this->addSql('ALTER TABLE book DROP INDEX IDX_CBE5A331BFE653D0, ADD UNIQUE INDEX UNIQ_CBE5A331BFE653D0 (image_set_id)');
        $this->addSql('ALTER TABLE edition DROP INDEX IDX_A891181FBFE653D0, ADD UNIQUE INDEX UNIQ_A891181FBFE653D0 (image_set_id)');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY `FK_A891181FD629F605`');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181FD629F605 FOREIGN KEY (format_id) REFERENCES edition_format (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE author DROP INDEX UNIQ_BDAFD8C8BFE653D0, ADD INDEX IDX_BDAFD8C8BFE653D0 (image_set_id)');
        $this->addSql('ALTER TABLE book DROP INDEX UNIQ_CBE5A331BFE653D0, ADD INDEX IDX_CBE5A331BFE653D0 (image_set_id)');
        $this->addSql('ALTER TABLE edition DROP INDEX UNIQ_A891181FBFE653D0, ADD INDEX IDX_A891181FBFE653D0 (image_set_id)');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181FD629F605');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT `FK_A891181FD629F605` FOREIGN KEY (format_id) REFERENCES edition (id)');
    }
}
