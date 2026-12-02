<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261202031922 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE alias (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, is_primary TINYINT NOT NULL, set_id INT DEFAULT NULL, INDEX IDX_E16C6B9410FB0D18 (set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE alias_language (language_id INT NOT NULL, INDEX IDX_71ED75BC82F1BAF4 (language_id), PRIMARY KEY (language_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE alias_set (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE author (id INT AUTO_INCREMENT NOT NULL, description VARCHAR(255) NOT NULL, disambiguation VARCHAR(255) DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, type_id INT DEFAULT NULL, gender INT DEFAULT NULL, alias_set_id INT DEFAULT NULL, identifier_set_id INT DEFAULT NULL, relationship_set_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_BDAFD8C8A27DFB3C (alias_set_id), UNIQUE INDEX UNIQ_BDAFD8C8D6339606 (identifier_set_id), UNIQUE INDEX UNIQ_BDAFD8C86F187871 (relationship_set_id), INDEX IDX_BDAFD8C8C54C8C93 (type_id), INDEX IDX_BDAFD8C8C7470A42 (gender), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE author_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE book (id INT AUTO_INCREMENT NOT NULL, comment VARCHAR(255) DEFAULT NULL, shelf_location VARCHAR(255) DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, edition_id INT DEFAULT NULL, condition_id INT DEFAULT NULL, INDEX IDX_CBE5A33174281A5E (edition_id), INDEX IDX_CBE5A331887793B6 (condition_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE book_condition (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition (id INT AUTO_INCREMENT NOT NULL, disambiguation VARCHAR(255) DEFAULT NULL, release_date DATETIME DEFAULT NULL, weight INT DEFAULT NULL, pages INT DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, dimensions_width INT NOT NULL, dimensions_height INT NOT NULL, dimensions_depth INT NOT NULL, publisher_id INT DEFAULT NULL, format_id INT DEFAULT NULL, status_id INT DEFAULT NULL, alias_set_id INT DEFAULT NULL, identifier_set_id INT DEFAULT NULL, relationship_set_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_A891181FA27DFB3C (alias_set_id), UNIQUE INDEX UNIQ_A891181FD6339606 (identifier_set_id), UNIQUE INDEX UNIQ_A891181F6F187871 (relationship_set_id), INDEX IDX_A891181F40C86FCE (publisher_id), INDEX IDX_A891181FD629F605 (format_id), INDEX IDX_A891181F6BF700BD (status_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition_publishers (edition_id INT NOT NULL, publisher_id INT NOT NULL, INDEX IDX_4A57685674281A5E (edition_id), INDEX IDX_4A57685640C86FCE (publisher_id), PRIMARY KEY (edition_id, publisher_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition_format (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition_status (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE gender (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE identifier (id INT AUTO_INCREMENT NOT NULL, value VARCHAR(255) NOT NULL, type_id INT DEFAULT NULL, set_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_772E836AC54C8C931D775834 (type_id, value), INDEX IDX_772E836AC54C8C93 (type_id), INDEX IDX_772E836A10FB0D18 (set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE identifier_set (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE identifier_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, detection_regex VARCHAR(255) NOT NULL, validation_regex VARCHAR(255) NOT NULL, partial_link VARCHAR(255) NOT NULL, `left` INT NOT NULL, `right` INT NOT NULL, parent_id INT DEFAULT NULL, entity_type VARCHAR(255) NOT NULL, INDEX IDX_AF38D5D0727ACA70 (parent_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE language (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE publisher (id INT AUTO_INCREMENT NOT NULL, disambiguation VARCHAR(255) DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, alias_set_id INT DEFAULT NULL, identifier_set_id INT DEFAULT NULL, relationship_set_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_9CE8D546A27DFB3C (alias_set_id), UNIQUE INDEX UNIQ_9CE8D546D6339606 (identifier_set_id), UNIQUE INDEX UNIQ_9CE8D5466F187871 (relationship_set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE publisher_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE relationship (id INT AUTO_INCREMENT NOT NULL, relationship_order INT NOT NULL, type_id INT DEFAULT NULL, source_set_id INT DEFAULT NULL, target_set_id INT DEFAULT NULL, INDEX IDX_200444A0C54C8C93 (type_id), INDEX IDX_200444A0A60428FE (source_set_id), INDEX IDX_200444A019F1EAA8 (target_set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE relationship_set (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE relationship_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, link_phrase VARCHAR(255) NOT NULL, reverse_link_phrase VARCHAR(255) NOT NULL, `left` INT NOT NULL, `right` INT NOT NULL, parent_id INT DEFAULT NULL, entity_type VARCHAR(255) NOT NULL, INDEX IDX_2727FBB0727ACA70 (parent_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE reset_password_request (id INT AUTO_INCREMENT NOT NULL, selector VARCHAR(20) NOT NULL, hashed_token VARCHAR(100) NOT NULL, requested_at DATETIME NOT NULL, expires_at DATETIME NOT NULL, user_id INT NOT NULL, INDEX IDX_7CE748AA76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE series (id INT AUTO_INCREMENT NOT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, alias_set_id INT DEFAULT NULL, identifier_set_id INT DEFAULT NULL, relationship_set_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_3A10012DA27DFB3C (alias_set_id), UNIQUE INDEX UNIQ_3A10012DD6339606 (identifier_set_id), UNIQUE INDEX UNIQ_3A10012D6F187871 (relationship_set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE work (id INT AUTO_INCREMENT NOT NULL, disambiguation VARCHAR(255) DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, type_id INT DEFAULT NULL, language_id INT DEFAULT NULL, alias_set_id INT DEFAULT NULL, identifier_set_id INT DEFAULT NULL, relationship_set_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_534E6880A27DFB3C (alias_set_id), UNIQUE INDEX UNIQ_534E6880D6339606 (identifier_set_id), UNIQUE INDEX UNIQ_534E68806F187871 (relationship_set_id), INDEX IDX_534E6880C54C8C93 (type_id), INDEX IDX_534E688082F1BAF4 (language_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE work_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, `left` INT NOT NULL, `right` INT NOT NULL, parent_id INT DEFAULT NULL, INDEX IDX_751DE611727ACA70 (parent_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE alias ADD CONSTRAINT FK_E16C6B9410FB0D18 FOREIGN KEY (set_id) REFERENCES alias_set (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE author ADD CONSTRAINT FK_BDAFD8C8C54C8C93 FOREIGN KEY (type_id) REFERENCES author_type (id)');
        $this->addSql('ALTER TABLE author ADD CONSTRAINT FK_BDAFD8C8C7470A42 FOREIGN KEY (gender) REFERENCES gender (id)');
        $this->addSql('ALTER TABLE author ADD CONSTRAINT FK_BDAFD8C8A27DFB3C FOREIGN KEY (alias_set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE author ADD CONSTRAINT FK_BDAFD8C8D6339606 FOREIGN KEY (identifier_set_id) REFERENCES identifier_set (id)');
        $this->addSql('ALTER TABLE author ADD CONSTRAINT FK_BDAFD8C86F187871 FOREIGN KEY (relationship_set_id) REFERENCES relationship_set (id)');
        $this->addSql('ALTER TABLE book ADD CONSTRAINT FK_CBE5A33174281A5E FOREIGN KEY (edition_id) REFERENCES edition (id)');
        $this->addSql('ALTER TABLE book ADD CONSTRAINT FK_CBE5A331887793B6 FOREIGN KEY (condition_id) REFERENCES book_condition (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181F40C86FCE FOREIGN KEY (publisher_id) REFERENCES publisher (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181FD629F605 FOREIGN KEY (format_id) REFERENCES edition (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181F6BF700BD FOREIGN KEY (status_id) REFERENCES edition_status (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181FA27DFB3C FOREIGN KEY (alias_set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181FD6339606 FOREIGN KEY (identifier_set_id) REFERENCES identifier_set (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181F6F187871 FOREIGN KEY (relationship_set_id) REFERENCES relationship_set (id)');
        $this->addSql('ALTER TABLE edition_publishers ADD CONSTRAINT FK_4A57685674281A5E FOREIGN KEY (edition_id) REFERENCES edition (id)');
        $this->addSql('ALTER TABLE edition_publishers ADD CONSTRAINT FK_4A57685640C86FCE FOREIGN KEY (publisher_id) REFERENCES publisher (id)');
        $this->addSql('ALTER TABLE identifier ADD CONSTRAINT FK_772E836AC54C8C93 FOREIGN KEY (type_id) REFERENCES identifier_type (id)');
        $this->addSql('ALTER TABLE identifier ADD CONSTRAINT FK_772E836A10FB0D18 FOREIGN KEY (set_id) REFERENCES identifier_set (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE identifier_type ADD CONSTRAINT FK_AF38D5D0727ACA70 FOREIGN KEY (parent_id) REFERENCES identifier_type (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE publisher ADD CONSTRAINT FK_9CE8D546A27DFB3C FOREIGN KEY (alias_set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE publisher ADD CONSTRAINT FK_9CE8D546D6339606 FOREIGN KEY (identifier_set_id) REFERENCES identifier_set (id)');
        $this->addSql('ALTER TABLE publisher ADD CONSTRAINT FK_9CE8D5466F187871 FOREIGN KEY (relationship_set_id) REFERENCES relationship_set (id)');
        $this->addSql('ALTER TABLE relationship ADD CONSTRAINT FK_200444A0C54C8C93 FOREIGN KEY (type_id) REFERENCES relationship_type (id)');
        $this->addSql('ALTER TABLE relationship ADD CONSTRAINT FK_200444A0A60428FE FOREIGN KEY (source_set_id) REFERENCES relationship_set (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE relationship ADD CONSTRAINT FK_200444A019F1EAA8 FOREIGN KEY (target_set_id) REFERENCES relationship_set (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE relationship_type ADD CONSTRAINT FK_2727FBB0727ACA70 FOREIGN KEY (parent_id) REFERENCES relationship_type (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE reset_password_request ADD CONSTRAINT FK_7CE748AA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE series ADD CONSTRAINT FK_3A10012DA27DFB3C FOREIGN KEY (alias_set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE series ADD CONSTRAINT FK_3A10012DD6339606 FOREIGN KEY (identifier_set_id) REFERENCES identifier_set (id)');
        $this->addSql('ALTER TABLE series ADD CONSTRAINT FK_3A10012D6F187871 FOREIGN KEY (relationship_set_id) REFERENCES relationship_set (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E6880C54C8C93 FOREIGN KEY (type_id) REFERENCES work_type (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E688082F1BAF4 FOREIGN KEY (language_id) REFERENCES language (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E6880A27DFB3C FOREIGN KEY (alias_set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E6880D6339606 FOREIGN KEY (identifier_set_id) REFERENCES identifier_set (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E68806F187871 FOREIGN KEY (relationship_set_id) REFERENCES relationship_set (id)');
        $this->addSql('ALTER TABLE work_type ADD CONSTRAINT FK_751DE611727ACA70 FOREIGN KEY (parent_id) REFERENCES work_type (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user ADD deleted_at DATETIME DEFAULT NULL, ADD updated_at DATETIME NOT NULL, CHANGE created_at created_at DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alias DROP FOREIGN KEY FK_E16C6B9410FB0D18');
        $this->addSql('ALTER TABLE author DROP FOREIGN KEY FK_BDAFD8C8C54C8C93');
        $this->addSql('ALTER TABLE author DROP FOREIGN KEY FK_BDAFD8C8C7470A42');
        $this->addSql('ALTER TABLE author DROP FOREIGN KEY FK_BDAFD8C8A27DFB3C');
        $this->addSql('ALTER TABLE author DROP FOREIGN KEY FK_BDAFD8C8D6339606');
        $this->addSql('ALTER TABLE author DROP FOREIGN KEY FK_BDAFD8C86F187871');
        $this->addSql('ALTER TABLE book DROP FOREIGN KEY FK_CBE5A33174281A5E');
        $this->addSql('ALTER TABLE book DROP FOREIGN KEY FK_CBE5A331887793B6');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181F40C86FCE');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181FD629F605');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181F6BF700BD');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181FA27DFB3C');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181FD6339606');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181F6F187871');
        $this->addSql('ALTER TABLE edition_publishers DROP FOREIGN KEY FK_4A57685674281A5E');
        $this->addSql('ALTER TABLE edition_publishers DROP FOREIGN KEY FK_4A57685640C86FCE');
        $this->addSql('ALTER TABLE identifier DROP FOREIGN KEY FK_772E836AC54C8C93');
        $this->addSql('ALTER TABLE identifier DROP FOREIGN KEY FK_772E836A10FB0D18');
        $this->addSql('ALTER TABLE identifier_type DROP FOREIGN KEY FK_AF38D5D0727ACA70');
        $this->addSql('ALTER TABLE publisher DROP FOREIGN KEY FK_9CE8D546A27DFB3C');
        $this->addSql('ALTER TABLE publisher DROP FOREIGN KEY FK_9CE8D546D6339606');
        $this->addSql('ALTER TABLE publisher DROP FOREIGN KEY FK_9CE8D5466F187871');
        $this->addSql('ALTER TABLE relationship DROP FOREIGN KEY FK_200444A0C54C8C93');
        $this->addSql('ALTER TABLE relationship DROP FOREIGN KEY FK_200444A0A60428FE');
        $this->addSql('ALTER TABLE relationship DROP FOREIGN KEY FK_200444A019F1EAA8');
        $this->addSql('ALTER TABLE relationship_type DROP FOREIGN KEY FK_2727FBB0727ACA70');
        $this->addSql('ALTER TABLE reset_password_request DROP FOREIGN KEY FK_7CE748AA76ED395');
        $this->addSql('ALTER TABLE series DROP FOREIGN KEY FK_3A10012DA27DFB3C');
        $this->addSql('ALTER TABLE series DROP FOREIGN KEY FK_3A10012DD6339606');
        $this->addSql('ALTER TABLE series DROP FOREIGN KEY FK_3A10012D6F187871');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E6880C54C8C93');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E688082F1BAF4');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E6880A27DFB3C');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E6880D6339606');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E68806F187871');
        $this->addSql('ALTER TABLE work_type DROP FOREIGN KEY FK_751DE611727ACA70');
        $this->addSql('DROP TABLE alias');
        $this->addSql('DROP TABLE alias_language');
        $this->addSql('DROP TABLE alias_set');
        $this->addSql('DROP TABLE author');
        $this->addSql('DROP TABLE author_type');
        $this->addSql('DROP TABLE book');
        $this->addSql('DROP TABLE book_condition');
        $this->addSql('DROP TABLE edition');
        $this->addSql('DROP TABLE edition_publishers');
        $this->addSql('DROP TABLE edition_format');
        $this->addSql('DROP TABLE edition_status');
        $this->addSql('DROP TABLE gender');
        $this->addSql('DROP TABLE identifier');
        $this->addSql('DROP TABLE identifier_set');
        $this->addSql('DROP TABLE identifier_type');
        $this->addSql('DROP TABLE language');
        $this->addSql('DROP TABLE publisher');
        $this->addSql('DROP TABLE publisher_type');
        $this->addSql('DROP TABLE relationship');
        $this->addSql('DROP TABLE relationship_set');
        $this->addSql('DROP TABLE relationship_type');
        $this->addSql('DROP TABLE reset_password_request');
        $this->addSql('DROP TABLE series');
        $this->addSql('DROP TABLE work');
        $this->addSql('DROP TABLE work_type');
        $this->addSql('ALTER TABLE user DROP deleted_at, DROP updated_at, CHANGE created_at created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL');
    }
}
