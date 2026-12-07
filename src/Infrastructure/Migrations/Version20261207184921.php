<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261207184921 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE ext_log_entries (id INT AUTO_INCREMENT NOT NULL, action VARCHAR(8) NOT NULL, logged_at DATETIME NOT NULL, object_id VARCHAR(64) DEFAULT NULL, object_class VARCHAR(191) NOT NULL, version INT NOT NULL, data JSON DEFAULT NULL, username VARCHAR(191) DEFAULT NULL, INDEX log_class_lookup_idx (object_class), INDEX log_date_lookup_idx (logged_at), INDEX log_user_lookup_idx (username), INDEX log_version_lookup_idx (object_id, object_class, version), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ROW_FORMAT = DYNAMIC');
        $this->addSql('CREATE TABLE ext_translations (id INT AUTO_INCREMENT NOT NULL, locale VARCHAR(8) NOT NULL, object_class VARCHAR(191) NOT NULL, field VARCHAR(32) NOT NULL, foreign_key VARCHAR(64) NOT NULL, content LONGTEXT DEFAULT NULL, UNIQUE INDEX lookup_unique_idx (foreign_key, locale, object_class, field), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ROW_FORMAT = DYNAMIC');
        $this->addSql('ALTER TABLE alias DROP is_primary');
        $this->addSql('ALTER TABLE alias_set ADD primary_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE alias_set ADD CONSTRAINT FK_C39A985121DE0C6C FOREIGN KEY (primary_id) REFERENCES alias_set (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_C39A985121DE0C6C ON alias_set (primary_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE ext_log_entries');
        $this->addSql('DROP TABLE ext_translations');
        $this->addSql('ALTER TABLE alias ADD is_primary TINYINT NOT NULL');
        $this->addSql('ALTER TABLE alias_set DROP FOREIGN KEY FK_C39A985121DE0C6C');
        $this->addSql('DROP INDEX UNIQ_C39A985121DE0C6C ON alias_set');
        $this->addSql('ALTER TABLE alias_set DROP primary_id');
    }
}
