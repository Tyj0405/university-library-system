<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208150153 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE `condition` (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_BDD68843EA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('DROP TABLE book_condition');
        $this->addSql('ALTER TABLE author ADD image_set_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE author ADD CONSTRAINT FK_BDAFD8C8BFE653D0 FOREIGN KEY (image_set_id) REFERENCES file_set (id)');
        $this->addSql('CREATE INDEX IDX_BDAFD8C8BFE653D0 ON author (image_set_id)');
        $this->addSql('ALTER TABLE book DROP FOREIGN KEY `FK_CBE5A331887793B6`');
        $this->addSql('ALTER TABLE book ADD image_set_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE book ADD CONSTRAINT FK_CBE5A331887793B6 FOREIGN KEY (condition_id) REFERENCES `condition` (id)');
        $this->addSql('ALTER TABLE book ADD CONSTRAINT FK_CBE5A331BFE653D0 FOREIGN KEY (image_set_id) REFERENCES file_set (id)');
        $this->addSql('CREATE INDEX IDX_CBE5A331BFE653D0 ON book (image_set_id)');
        $this->addSql('ALTER TABLE edition ADD image_set_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181FBFE653D0 FOREIGN KEY (image_set_id) REFERENCES file_set (id)');
        $this->addSql('CREATE INDEX IDX_A891181FBFE653D0 ON edition (image_set_id)');
        $this->addSql('ALTER TABLE publisher ADD image_set_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE publisher ADD CONSTRAINT FK_9CE8D546BFE653D0 FOREIGN KEY (image_set_id) REFERENCES file_set (id)');
        $this->addSql('CREATE INDEX IDX_9CE8D546BFE653D0 ON publisher (image_set_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE book_condition (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, description VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, UNIQUE INDEX UNIQ_AF789E05EA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('DROP TABLE `condition`');
        $this->addSql('ALTER TABLE author DROP FOREIGN KEY FK_BDAFD8C8BFE653D0');
        $this->addSql('DROP INDEX IDX_BDAFD8C8BFE653D0 ON author');
        $this->addSql('ALTER TABLE author DROP image_set_id');
        $this->addSql('ALTER TABLE book DROP FOREIGN KEY FK_CBE5A331887793B6');
        $this->addSql('ALTER TABLE book DROP FOREIGN KEY FK_CBE5A331BFE653D0');
        $this->addSql('DROP INDEX IDX_CBE5A331BFE653D0 ON book');
        $this->addSql('ALTER TABLE book DROP image_set_id');
        $this->addSql('ALTER TABLE book ADD CONSTRAINT `FK_CBE5A331887793B6` FOREIGN KEY (condition_id) REFERENCES book_condition (id)');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181FBFE653D0');
        $this->addSql('DROP INDEX IDX_A891181FBFE653D0 ON edition');
        $this->addSql('ALTER TABLE edition DROP image_set_id');
        $this->addSql('ALTER TABLE publisher DROP FOREIGN KEY FK_9CE8D546BFE653D0');
        $this->addSql('DROP INDEX IDX_9CE8D546BFE653D0 ON publisher');
        $this->addSql('ALTER TABLE publisher DROP image_set_id');
    }
}
