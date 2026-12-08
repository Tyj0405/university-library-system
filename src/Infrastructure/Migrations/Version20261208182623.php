<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208182623 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE alias (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, language_id INT DEFAULT NULL, set_id INT DEFAULT NULL, INDEX IDX_E16C6B9482F1BAF4 (language_id), INDEX IDX_E16C6B9410FB0D18 (set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE alias_set (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE alias_set_primary (set_id INT NOT NULL, alias_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_34EE67D65E564AE2 (alias_id), PRIMARY KEY (set_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE author (id INT AUTO_INCREMENT NOT NULL, description VARCHAR(255) NOT NULL, disambiguation VARCHAR(255) DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, type_id INT DEFAULT NULL, gender INT DEFAULT NULL, alias_set_id INT DEFAULT NULL, identifier_set_id INT DEFAULT NULL, image_set_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_BDAFD8C8A27DFB3C (alias_set_id), UNIQUE INDEX UNIQ_BDAFD8C8D6339606 (identifier_set_id), INDEX IDX_BDAFD8C8C54C8C93 (type_id), INDEX IDX_BDAFD8C8C7470A42 (gender), INDEX IDX_BDAFD8C8BFE653D0 (image_set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE author_credit (position INT NOT NULL, name VARCHAR(255) NOT NULL, join_phrase VARCHAR(255) NOT NULL, set_id INT NOT NULL, author_id INT DEFAULT NULL, INDEX IDX_F90258D310FB0D18 (set_id), INDEX IDX_F90258D3F675F31B (author_id), PRIMARY KEY (set_id, position)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE author_credit_set (id INT AUTO_INCREMENT NOT NULL, begin_phrase VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE author_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_6831DFF6EA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE book (id INT AUTO_INCREMENT NOT NULL, comment VARCHAR(255) DEFAULT NULL, shelf_location VARCHAR(255) DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, edition_id INT DEFAULT NULL, condition_id INT DEFAULT NULL, image_set_id INT DEFAULT NULL, INDEX IDX_CBE5A33174281A5E (edition_id), INDEX IDX_CBE5A331887793B6 (condition_id), INDEX IDX_CBE5A331BFE653D0 (image_set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE book_condition (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_AF789E05EA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition (id INT AUTO_INCREMENT NOT NULL, disambiguation VARCHAR(255) DEFAULT NULL, release_date DATETIME DEFAULT NULL, weight INT DEFAULT NULL, pages INT DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, dimensions_width INT NOT NULL, dimensions_height INT NOT NULL, dimensions_depth INT NOT NULL, publisher_id INT DEFAULT NULL, format_id INT DEFAULT NULL, status_id INT DEFAULT NULL, group_id INT NOT NULL, alias_set_id INT NOT NULL, identifier_set_id INT DEFAULT NULL, author_credit_set_id INT NOT NULL, image_set_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_A891181FA27DFB3C (alias_set_id), UNIQUE INDEX UNIQ_A891181FD6339606 (identifier_set_id), UNIQUE INDEX UNIQ_A891181F12907394 (author_credit_set_id), INDEX IDX_A891181F40C86FCE (publisher_id), INDEX IDX_A891181FD629F605 (format_id), INDEX IDX_A891181F6BF700BD (status_id), INDEX IDX_A891181FFE54D947 (group_id), INDEX IDX_A891181FBFE653D0 (image_set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition_author (sort_order INT NOT NULL, name VARCHAR(255) NOT NULL, edition_id INT NOT NULL, author_id INT NOT NULL, type_id INT NOT NULL, INDEX IDX_5E366CD074281A5E (edition_id), INDEX IDX_5E366CD0F675F31B (author_id), INDEX IDX_5E366CD0C54C8C93 (type_id), PRIMARY KEY (edition_id, author_id, sort_order)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition_author_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, link_phrase VARCHAR(255) NOT NULL, reverse_link_phrase VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_2D20F928EA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition_format (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_3D23C6C7EA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition_group (id INT AUTO_INCREMENT NOT NULL, disambiguation VARCHAR(255) DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, alias_set_id INT NOT NULL, type_id INT DEFAULT NULL, identifier_set_id INT DEFAULT NULL, author_credit_set_id INT NOT NULL, UNIQUE INDEX UNIQ_977F4E4DA27DFB3C (alias_set_id), UNIQUE INDEX UNIQ_977F4E4DD6339606 (identifier_set_id), UNIQUE INDEX UNIQ_977F4E4D12907394 (author_credit_set_id), INDEX IDX_977F4E4DC54C8C93 (type_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition_group_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_6BFEA774EA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition_status (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_9899D104EA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition_work (sort_order INT NOT NULL, edition_id INT NOT NULL, work_id INT NOT NULL, INDEX IDX_E379839E74281A5E (edition_id), INDEX IDX_E379839EBB3453DB (work_id), PRIMARY KEY (edition_id, work_id, sort_order)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE ext_log_entries (id INT AUTO_INCREMENT NOT NULL, action VARCHAR(8) NOT NULL, logged_at DATETIME NOT NULL, object_id VARCHAR(64) DEFAULT NULL, object_class VARCHAR(191) NOT NULL, version INT NOT NULL, data JSON DEFAULT NULL, username VARCHAR(191) DEFAULT NULL, INDEX log_class_lookup_idx (object_class), INDEX log_date_lookup_idx (logged_at), INDEX log_user_lookup_idx (username), INDEX log_version_lookup_idx (object_id, object_class, version), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ROW_FORMAT = DYNAMIC');
        $this->addSql('CREATE TABLE ext_translations (id INT AUTO_INCREMENT NOT NULL, locale VARCHAR(8) NOT NULL, object_class VARCHAR(191) NOT NULL, field VARCHAR(32) NOT NULL, foreign_key VARCHAR(64) NOT NULL, content LONGTEXT DEFAULT NULL, UNIQUE INDEX lookup_unique_idx (foreign_key, locale, object_class, field), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ROW_FORMAT = DYNAMIC');
        $this->addSql('CREATE TABLE file (id INT AUTO_INCREMENT NOT NULL, filename VARCHAR(255) NOT NULL, path VARCHAR(255) NOT NULL, mimetype VARCHAR(255) NOT NULL, bytes NUMERIC(10, 0) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, set_id INT DEFAULT NULL, INDEX IDX_8C9F361010FB0D18 (set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE file_set (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE gender (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE identifier (id INT AUTO_INCREMENT NOT NULL, value VARCHAR(255) NOT NULL, type_id INT DEFAULT NULL, set_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_772E836AC54C8C931D775834 (type_id, value), INDEX IDX_772E836AC54C8C93 (type_id), INDEX IDX_772E836A10FB0D18 (set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE identifier_set (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE identifier_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, detection_regex VARCHAR(255) NOT NULL, validation_regex VARCHAR(255) NOT NULL, partial_link VARCHAR(255) NOT NULL, `left` INT NOT NULL, `right` INT NOT NULL, parent_id INT DEFAULT NULL, entity_type VARCHAR(255) NOT NULL, INDEX IDX_AF38D5D0727ACA70 (parent_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE language (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, iso_code1 CHAR(2) DEFAULT NULL, iso_code2t CHAR(3) DEFAULT NULL, iso_code2b CHAR(3) DEFAULT NULL, iso_code3 CHAR(3) DEFAULT NULL, UNIQUE INDEX UNIQ_D4DB71B5EA750E8 (label), UNIQUE INDEX UNIQ_D4DB71B5F6D25E0 (iso_code1), UNIQUE INDEX UNIQ_D4DB71B5E428636 (iso_code2t), UNIQUE INDEX UNIQ_D4DB71B5FA963367 (iso_code2b), UNIQUE INDEX UNIQ_D4DB71B5E16344CC (iso_code3), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE publisher (id INT AUTO_INCREMENT NOT NULL, disambiguation VARCHAR(255) DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, type_id INT DEFAULT NULL, alias_set_id INT DEFAULT NULL, identifier_set_id INT DEFAULT NULL, image_set_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_9CE8D546A27DFB3C (alias_set_id), UNIQUE INDEX UNIQ_9CE8D546D6339606 (identifier_set_id), INDEX IDX_9CE8D546C54C8C93 (type_id), INDEX IDX_9CE8D546BFE653D0 (image_set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE publisher_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_6DC7877EEA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE reset_password_request (id INT AUTO_INCREMENT NOT NULL, selector VARCHAR(20) NOT NULL, hashed_token VARCHAR(100) NOT NULL, requested_at DATETIME NOT NULL, expires_at DATETIME NOT NULL, user_id INT NOT NULL, INDEX IDX_7CE748AA76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE series (id INT AUTO_INCREMENT NOT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, alias_set_id INT DEFAULT NULL, identifier_set_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_3A10012DA27DFB3C (alias_set_id), UNIQUE INDEX UNIQ_3A10012DD6339606 (identifier_set_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE series_author (sort_order INT NOT NULL, name VARCHAR(255) NOT NULL, series_id INT NOT NULL, author_id INT NOT NULL, type_id INT NOT NULL, INDEX IDX_DEDC3BF55278319C (series_id), INDEX IDX_DEDC3BF5F675F31B (author_id), INDEX IDX_DEDC3BF5C54C8C93 (type_id), PRIMARY KEY (series_id, author_id, sort_order)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE series_author_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, link_phrase VARCHAR(255) NOT NULL, reverse_link_phrase VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_ED2DA37AEA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, username VARCHAR(255) NOT NULL, email VARCHAR(254) NOT NULL, email_verified TINYINT NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, totp_secret VARCHAR(255) DEFAULT NULL, auth_code VARCHAR(255) DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_8D93D649F85E0677 (username), UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE work (id INT AUTO_INCREMENT NOT NULL, disambiguation VARCHAR(255) DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, type_id INT DEFAULT NULL, language_id INT DEFAULT NULL, alias_set_id INT DEFAULT NULL, identifier_set_id INT DEFAULT NULL, part_of_series_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_534E6880A27DFB3C (alias_set_id), UNIQUE INDEX UNIQ_534E6880D6339606 (identifier_set_id), INDEX IDX_534E6880C54C8C93 (type_id), INDEX IDX_534E688082F1BAF4 (language_id), INDEX IDX_534E68805758C10A (part_of_series_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE work_author (sort_order INT NOT NULL, name VARCHAR(255) NOT NULL, work_id INT NOT NULL, author_id INT NOT NULL, type_id INT NOT NULL, INDEX IDX_16561EEABB3453DB (work_id), INDEX IDX_16561EEAF675F31B (author_id), INDEX IDX_16561EEAC54C8C93 (type_id), PRIMARY KEY (work_id, author_id, sort_order)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE work_author_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, link_phrase VARCHAR(255) NOT NULL, reverse_link_phrase VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_77F03F35EA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE work_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, `left` INT NOT NULL, `right` INT NOT NULL, parent_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_751DE611EA750E8 (label), INDEX IDX_751DE611727ACA70 (parent_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE alias ADD CONSTRAINT FK_E16C6B9482F1BAF4 FOREIGN KEY (language_id) REFERENCES language (id)');
        $this->addSql('ALTER TABLE alias ADD CONSTRAINT FK_E16C6B9410FB0D18 FOREIGN KEY (set_id) REFERENCES alias_set (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE alias_set_primary ADD CONSTRAINT FK_34EE67D610FB0D18 FOREIGN KEY (set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE alias_set_primary ADD CONSTRAINT FK_34EE67D65E564AE2 FOREIGN KEY (alias_id) REFERENCES alias (id)');
        $this->addSql('ALTER TABLE author ADD CONSTRAINT FK_BDAFD8C8C54C8C93 FOREIGN KEY (type_id) REFERENCES author_type (id)');
        $this->addSql('ALTER TABLE author ADD CONSTRAINT FK_BDAFD8C8C7470A42 FOREIGN KEY (gender) REFERENCES gender (id)');
        $this->addSql('ALTER TABLE author ADD CONSTRAINT FK_BDAFD8C8A27DFB3C FOREIGN KEY (alias_set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE author ADD CONSTRAINT FK_BDAFD8C8D6339606 FOREIGN KEY (identifier_set_id) REFERENCES identifier_set (id)');
        $this->addSql('ALTER TABLE author ADD CONSTRAINT FK_BDAFD8C8BFE653D0 FOREIGN KEY (image_set_id) REFERENCES file_set (id)');
        $this->addSql('ALTER TABLE author_credit ADD CONSTRAINT FK_F90258D310FB0D18 FOREIGN KEY (set_id) REFERENCES author_credit_set (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE author_credit ADD CONSTRAINT FK_F90258D3F675F31B FOREIGN KEY (author_id) REFERENCES author (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE book ADD CONSTRAINT FK_CBE5A33174281A5E FOREIGN KEY (edition_id) REFERENCES edition (id)');
        $this->addSql('ALTER TABLE book ADD CONSTRAINT FK_CBE5A331887793B6 FOREIGN KEY (condition_id) REFERENCES book_condition (id)');
        $this->addSql('ALTER TABLE book ADD CONSTRAINT FK_CBE5A331BFE653D0 FOREIGN KEY (image_set_id) REFERENCES file_set (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181F40C86FCE FOREIGN KEY (publisher_id) REFERENCES publisher (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181FD629F605 FOREIGN KEY (format_id) REFERENCES edition (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181F6BF700BD FOREIGN KEY (status_id) REFERENCES edition_status (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181FFE54D947 FOREIGN KEY (group_id) REFERENCES edition_group (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181FA27DFB3C FOREIGN KEY (alias_set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181FD6339606 FOREIGN KEY (identifier_set_id) REFERENCES identifier_set (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181F12907394 FOREIGN KEY (author_credit_set_id) REFERENCES author_credit_set (id)');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181FBFE653D0 FOREIGN KEY (image_set_id) REFERENCES file_set (id)');
        $this->addSql('ALTER TABLE edition_author ADD CONSTRAINT FK_5E366CD074281A5E FOREIGN KEY (edition_id) REFERENCES edition (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE edition_author ADD CONSTRAINT FK_5E366CD0F675F31B FOREIGN KEY (author_id) REFERENCES author (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE edition_author ADD CONSTRAINT FK_5E366CD0C54C8C93 FOREIGN KEY (type_id) REFERENCES edition_author_type (id)');
        $this->addSql('ALTER TABLE edition_group ADD CONSTRAINT FK_977F4E4DA27DFB3C FOREIGN KEY (alias_set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE edition_group ADD CONSTRAINT FK_977F4E4DC54C8C93 FOREIGN KEY (type_id) REFERENCES edition_group_type (id)');
        $this->addSql('ALTER TABLE edition_group ADD CONSTRAINT FK_977F4E4DD6339606 FOREIGN KEY (identifier_set_id) REFERENCES identifier_set (id)');
        $this->addSql('ALTER TABLE edition_group ADD CONSTRAINT FK_977F4E4D12907394 FOREIGN KEY (author_credit_set_id) REFERENCES author_credit_set (id)');
        $this->addSql('ALTER TABLE edition_work ADD CONSTRAINT FK_E379839E74281A5E FOREIGN KEY (edition_id) REFERENCES edition (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE edition_work ADD CONSTRAINT FK_E379839EBB3453DB FOREIGN KEY (work_id) REFERENCES work (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE file ADD CONSTRAINT FK_8C9F361010FB0D18 FOREIGN KEY (set_id) REFERENCES file_set (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE identifier ADD CONSTRAINT FK_772E836AC54C8C93 FOREIGN KEY (type_id) REFERENCES identifier_type (id)');
        $this->addSql('ALTER TABLE identifier ADD CONSTRAINT FK_772E836A10FB0D18 FOREIGN KEY (set_id) REFERENCES identifier_set (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE identifier_type ADD CONSTRAINT FK_AF38D5D0727ACA70 FOREIGN KEY (parent_id) REFERENCES identifier_type (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE publisher ADD CONSTRAINT FK_9CE8D546C54C8C93 FOREIGN KEY (type_id) REFERENCES publisher_type (id)');
        $this->addSql('ALTER TABLE publisher ADD CONSTRAINT FK_9CE8D546A27DFB3C FOREIGN KEY (alias_set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE publisher ADD CONSTRAINT FK_9CE8D546D6339606 FOREIGN KEY (identifier_set_id) REFERENCES identifier_set (id)');
        $this->addSql('ALTER TABLE publisher ADD CONSTRAINT FK_9CE8D546BFE653D0 FOREIGN KEY (image_set_id) REFERENCES file_set (id)');
        $this->addSql('ALTER TABLE reset_password_request ADD CONSTRAINT FK_7CE748AA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE series ADD CONSTRAINT FK_3A10012DA27DFB3C FOREIGN KEY (alias_set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE series ADD CONSTRAINT FK_3A10012DD6339606 FOREIGN KEY (identifier_set_id) REFERENCES identifier_set (id)');
        $this->addSql('ALTER TABLE series_author ADD CONSTRAINT FK_DEDC3BF55278319C FOREIGN KEY (series_id) REFERENCES series (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE series_author ADD CONSTRAINT FK_DEDC3BF5F675F31B FOREIGN KEY (author_id) REFERENCES author (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE series_author ADD CONSTRAINT FK_DEDC3BF5C54C8C93 FOREIGN KEY (type_id) REFERENCES series_author_type (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E6880C54C8C93 FOREIGN KEY (type_id) REFERENCES work_type (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E688082F1BAF4 FOREIGN KEY (language_id) REFERENCES language (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E6880A27DFB3C FOREIGN KEY (alias_set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E6880D6339606 FOREIGN KEY (identifier_set_id) REFERENCES identifier_set (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E68805758C10A FOREIGN KEY (part_of_series_id) REFERENCES series (id)');
        $this->addSql('ALTER TABLE work_author ADD CONSTRAINT FK_16561EEABB3453DB FOREIGN KEY (work_id) REFERENCES work (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE work_author ADD CONSTRAINT FK_16561EEAF675F31B FOREIGN KEY (author_id) REFERENCES author (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE work_author ADD CONSTRAINT FK_16561EEAC54C8C93 FOREIGN KEY (type_id) REFERENCES work_author_type (id)');
        $this->addSql('ALTER TABLE work_type ADD CONSTRAINT FK_751DE611727ACA70 FOREIGN KEY (parent_id) REFERENCES work_type (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alias DROP FOREIGN KEY FK_E16C6B9482F1BAF4');
        $this->addSql('ALTER TABLE alias DROP FOREIGN KEY FK_E16C6B9410FB0D18');
        $this->addSql('ALTER TABLE alias_set_primary DROP FOREIGN KEY FK_34EE67D610FB0D18');
        $this->addSql('ALTER TABLE alias_set_primary DROP FOREIGN KEY FK_34EE67D65E564AE2');
        $this->addSql('ALTER TABLE author DROP FOREIGN KEY FK_BDAFD8C8C54C8C93');
        $this->addSql('ALTER TABLE author DROP FOREIGN KEY FK_BDAFD8C8C7470A42');
        $this->addSql('ALTER TABLE author DROP FOREIGN KEY FK_BDAFD8C8A27DFB3C');
        $this->addSql('ALTER TABLE author DROP FOREIGN KEY FK_BDAFD8C8D6339606');
        $this->addSql('ALTER TABLE author DROP FOREIGN KEY FK_BDAFD8C8BFE653D0');
        $this->addSql('ALTER TABLE author_credit DROP FOREIGN KEY FK_F90258D310FB0D18');
        $this->addSql('ALTER TABLE author_credit DROP FOREIGN KEY FK_F90258D3F675F31B');
        $this->addSql('ALTER TABLE book DROP FOREIGN KEY FK_CBE5A33174281A5E');
        $this->addSql('ALTER TABLE book DROP FOREIGN KEY FK_CBE5A331887793B6');
        $this->addSql('ALTER TABLE book DROP FOREIGN KEY FK_CBE5A331BFE653D0');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181F40C86FCE');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181FD629F605');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181F6BF700BD');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181FFE54D947');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181FA27DFB3C');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181FD6339606');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181F12907394');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181FBFE653D0');
        $this->addSql('ALTER TABLE edition_author DROP FOREIGN KEY FK_5E366CD074281A5E');
        $this->addSql('ALTER TABLE edition_author DROP FOREIGN KEY FK_5E366CD0F675F31B');
        $this->addSql('ALTER TABLE edition_author DROP FOREIGN KEY FK_5E366CD0C54C8C93');
        $this->addSql('ALTER TABLE edition_group DROP FOREIGN KEY FK_977F4E4DA27DFB3C');
        $this->addSql('ALTER TABLE edition_group DROP FOREIGN KEY FK_977F4E4DC54C8C93');
        $this->addSql('ALTER TABLE edition_group DROP FOREIGN KEY FK_977F4E4DD6339606');
        $this->addSql('ALTER TABLE edition_group DROP FOREIGN KEY FK_977F4E4D12907394');
        $this->addSql('ALTER TABLE edition_work DROP FOREIGN KEY FK_E379839E74281A5E');
        $this->addSql('ALTER TABLE edition_work DROP FOREIGN KEY FK_E379839EBB3453DB');
        $this->addSql('ALTER TABLE file DROP FOREIGN KEY FK_8C9F361010FB0D18');
        $this->addSql('ALTER TABLE identifier DROP FOREIGN KEY FK_772E836AC54C8C93');
        $this->addSql('ALTER TABLE identifier DROP FOREIGN KEY FK_772E836A10FB0D18');
        $this->addSql('ALTER TABLE identifier_type DROP FOREIGN KEY FK_AF38D5D0727ACA70');
        $this->addSql('ALTER TABLE publisher DROP FOREIGN KEY FK_9CE8D546C54C8C93');
        $this->addSql('ALTER TABLE publisher DROP FOREIGN KEY FK_9CE8D546A27DFB3C');
        $this->addSql('ALTER TABLE publisher DROP FOREIGN KEY FK_9CE8D546D6339606');
        $this->addSql('ALTER TABLE publisher DROP FOREIGN KEY FK_9CE8D546BFE653D0');
        $this->addSql('ALTER TABLE reset_password_request DROP FOREIGN KEY FK_7CE748AA76ED395');
        $this->addSql('ALTER TABLE series DROP FOREIGN KEY FK_3A10012DA27DFB3C');
        $this->addSql('ALTER TABLE series DROP FOREIGN KEY FK_3A10012DD6339606');
        $this->addSql('ALTER TABLE series_author DROP FOREIGN KEY FK_DEDC3BF55278319C');
        $this->addSql('ALTER TABLE series_author DROP FOREIGN KEY FK_DEDC3BF5F675F31B');
        $this->addSql('ALTER TABLE series_author DROP FOREIGN KEY FK_DEDC3BF5C54C8C93');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E6880C54C8C93');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E688082F1BAF4');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E6880A27DFB3C');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E6880D6339606');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E68805758C10A');
        $this->addSql('ALTER TABLE work_author DROP FOREIGN KEY FK_16561EEABB3453DB');
        $this->addSql('ALTER TABLE work_author DROP FOREIGN KEY FK_16561EEAF675F31B');
        $this->addSql('ALTER TABLE work_author DROP FOREIGN KEY FK_16561EEAC54C8C93');
        $this->addSql('ALTER TABLE work_type DROP FOREIGN KEY FK_751DE611727ACA70');
        $this->addSql('DROP TABLE alias');
        $this->addSql('DROP TABLE alias_set');
        $this->addSql('DROP TABLE alias_set_primary');
        $this->addSql('DROP TABLE author');
        $this->addSql('DROP TABLE author_credit');
        $this->addSql('DROP TABLE author_credit_set');
        $this->addSql('DROP TABLE author_type');
        $this->addSql('DROP TABLE book');
        $this->addSql('DROP TABLE book_condition');
        $this->addSql('DROP TABLE edition');
        $this->addSql('DROP TABLE edition_author');
        $this->addSql('DROP TABLE edition_author_type');
        $this->addSql('DROP TABLE edition_format');
        $this->addSql('DROP TABLE edition_group');
        $this->addSql('DROP TABLE edition_group_type');
        $this->addSql('DROP TABLE edition_status');
        $this->addSql('DROP TABLE edition_work');
        $this->addSql('DROP TABLE ext_log_entries');
        $this->addSql('DROP TABLE ext_translations');
        $this->addSql('DROP TABLE file');
        $this->addSql('DROP TABLE file_set');
        $this->addSql('DROP TABLE gender');
        $this->addSql('DROP TABLE identifier');
        $this->addSql('DROP TABLE identifier_set');
        $this->addSql('DROP TABLE identifier_type');
        $this->addSql('DROP TABLE language');
        $this->addSql('DROP TABLE publisher');
        $this->addSql('DROP TABLE publisher_type');
        $this->addSql('DROP TABLE reset_password_request');
        $this->addSql('DROP TABLE series');
        $this->addSql('DROP TABLE series_author');
        $this->addSql('DROP TABLE series_author_type');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE work');
        $this->addSql('DROP TABLE work_author');
        $this->addSql('DROP TABLE work_author_type');
        $this->addSql('DROP TABLE work_type');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
