<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208171621 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE edition_group (id INT AUTO_INCREMENT NOT NULL, disambiguation VARCHAR(255) DEFAULT NULL, deleted_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, alias_set_id INT NOT NULL, type_id INT DEFAULT NULL, identifier_set_id INT DEFAULT NULL, relationship_set_id INT DEFAULT NULL, author_credit_set_id INT NOT NULL, UNIQUE INDEX UNIQ_977F4E4DA27DFB3C (alias_set_id), UNIQUE INDEX UNIQ_977F4E4DD6339606 (identifier_set_id), UNIQUE INDEX UNIQ_977F4E4D6F187871 (relationship_set_id), UNIQUE INDEX UNIQ_977F4E4D12907394 (author_credit_set_id), INDEX IDX_977F4E4DC54C8C93 (type_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE edition_group_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_6BFEA774EA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE edition_group ADD CONSTRAINT FK_977F4E4DA27DFB3C FOREIGN KEY (alias_set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE edition_group ADD CONSTRAINT FK_977F4E4DC54C8C93 FOREIGN KEY (type_id) REFERENCES edition_group_type (id)');
        $this->addSql('ALTER TABLE edition_group ADD CONSTRAINT FK_977F4E4DD6339606 FOREIGN KEY (identifier_set_id) REFERENCES identifier_set (id)');
        $this->addSql('ALTER TABLE edition_group ADD CONSTRAINT FK_977F4E4D6F187871 FOREIGN KEY (relationship_set_id) REFERENCES relationship_set (id)');
        $this->addSql('ALTER TABLE edition_group ADD CONSTRAINT FK_977F4E4D12907394 FOREIGN KEY (author_credit_set_id) REFERENCES author_credit_set (id)');
        $this->addSql('ALTER TABLE edition ADD group_id INT NOT NULL');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181FFE54D947 FOREIGN KEY (group_id) REFERENCES edition_group (id)');
        $this->addSql('CREATE INDEX IDX_A891181FFE54D947 ON edition (group_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE edition_group DROP FOREIGN KEY FK_977F4E4DA27DFB3C');
        $this->addSql('ALTER TABLE edition_group DROP FOREIGN KEY FK_977F4E4DC54C8C93');
        $this->addSql('ALTER TABLE edition_group DROP FOREIGN KEY FK_977F4E4DD6339606');
        $this->addSql('ALTER TABLE edition_group DROP FOREIGN KEY FK_977F4E4D6F187871');
        $this->addSql('ALTER TABLE edition_group DROP FOREIGN KEY FK_977F4E4D12907394');
        $this->addSql('DROP TABLE edition_group');
        $this->addSql('DROP TABLE edition_group_type');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181FFE54D947');
        $this->addSql('DROP INDEX IDX_A891181FFE54D947 ON edition');
        $this->addSql('ALTER TABLE edition DROP group_id');
    }
}
