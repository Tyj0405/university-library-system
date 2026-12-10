<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261210045744 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alias CHANGE set_id set_id INT NOT NULL');
        $this->addSql('ALTER TABLE alias_set_primary DROP FOREIGN KEY `FK_34EE67D610FB0D18`');
        $this->addSql('ALTER TABLE alias_set_primary DROP FOREIGN KEY `FK_34EE67D65E564AE2`');
        $this->addSql('ALTER TABLE alias_set_primary CHANGE alias_id alias_id INT NOT NULL');
        $this->addSql('ALTER TABLE alias_set_primary ADD CONSTRAINT FK_34EE67D610FB0D18 FOREIGN KEY (set_id) REFERENCES alias_set (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE alias_set_primary ADD CONSTRAINT FK_34EE67D65E564AE2 FOREIGN KEY (alias_id) REFERENCES alias (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE author CHANGE alias_set_id alias_set_id INT NOT NULL');
        $this->addSql('ALTER TABLE author_credit CHANGE author_id author_id INT NOT NULL');
        $this->addSql('ALTER TABLE book CHANGE edition_id edition_id INT NOT NULL, CHANGE condition_id condition_id INT NOT NULL');
        $this->addSql('ALTER TABLE booking DROP FOREIGN KEY `FK_E00CEDDEA7014910`');
        $this->addSql('ALTER TABLE booking DROP FOREIGN KEY `FK_E00CEDDEA76ED395`');
        $this->addSql('ALTER TABLE booking ADD CONSTRAINT FK_E00CEDDEA7014910 FOREIGN KEY (facility_id) REFERENCES facility (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE booking ADD CONSTRAINT FK_E00CEDDEA76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE card_renewal DROP FOREIGN KEY `FK_AA1ECDBE300D2210`');
        $this->addSql('ALTER TABLE card_renewal ADD CONSTRAINT FK_AA1ECDBE300D2210 FOREIGN KEY (library_card_id) REFERENCES library_card (user_id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE facility DROP FOREIGN KEY `FK_105994B2C54C8C93`');
        $this->addSql('ALTER TABLE facility ADD CONSTRAINT FK_105994B2C54C8C93 FOREIGN KEY (type_id) REFERENCES facility_type (id)');
        $this->addSql('ALTER TABLE file CHANGE set_id set_id INT NOT NULL');
        $this->addSql('ALTER TABLE identifier CHANGE type_id type_id INT NOT NULL, CHANGE set_id set_id INT NOT NULL');
        $this->addSql('ALTER TABLE publisher CHANGE alias_set_id alias_set_id INT NOT NULL');
        $this->addSql('ALTER TABLE reset_password_request DROP FOREIGN KEY `FK_7CE748AA76ED395`');
        $this->addSql('ALTER TABLE reset_password_request ADD CONSTRAINT FK_7CE748AA76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE series CHANGE alias_set_id alias_set_id INT NOT NULL');
        $this->addSql('ALTER TABLE work CHANGE alias_set_id alias_set_id INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alias CHANGE set_id set_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE alias_set_primary DROP FOREIGN KEY FK_34EE67D610FB0D18');
        $this->addSql('ALTER TABLE alias_set_primary DROP FOREIGN KEY FK_34EE67D65E564AE2');
        $this->addSql('ALTER TABLE alias_set_primary CHANGE alias_id alias_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE alias_set_primary ADD CONSTRAINT `FK_34EE67D610FB0D18` FOREIGN KEY (set_id) REFERENCES alias_set (id)');
        $this->addSql('ALTER TABLE alias_set_primary ADD CONSTRAINT `FK_34EE67D65E564AE2` FOREIGN KEY (alias_id) REFERENCES alias (id)');
        $this->addSql('ALTER TABLE author CHANGE alias_set_id alias_set_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE author_credit CHANGE author_id author_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE book CHANGE edition_id edition_id INT DEFAULT NULL, CHANGE condition_id condition_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE booking DROP FOREIGN KEY FK_E00CEDDEA76ED395');
        $this->addSql('ALTER TABLE booking DROP FOREIGN KEY FK_E00CEDDEA7014910');
        $this->addSql('ALTER TABLE booking ADD CONSTRAINT `FK_E00CEDDEA76ED395` FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE booking ADD CONSTRAINT `FK_E00CEDDEA7014910` FOREIGN KEY (facility_id) REFERENCES facility (id)');
        $this->addSql('ALTER TABLE card_renewal DROP FOREIGN KEY FK_AA1ECDBE300D2210');
        $this->addSql('ALTER TABLE card_renewal ADD CONSTRAINT `FK_AA1ECDBE300D2210` FOREIGN KEY (library_card_id) REFERENCES library_card (user_id)');
        $this->addSql('ALTER TABLE facility DROP FOREIGN KEY FK_105994B2C54C8C93');
        $this->addSql('ALTER TABLE facility ADD CONSTRAINT `FK_105994B2C54C8C93` FOREIGN KEY (type_id) REFERENCES facility_type (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE file CHANGE set_id set_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE identifier CHANGE type_id type_id INT DEFAULT NULL, CHANGE set_id set_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE publisher CHANGE alias_set_id alias_set_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE reset_password_request DROP FOREIGN KEY FK_7CE748AA76ED395');
        $this->addSql('ALTER TABLE reset_password_request ADD CONSTRAINT `FK_7CE748AA76ED395` FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE series CHANGE alias_set_id alias_set_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE work CHANGE alias_set_id alias_set_id INT DEFAULT NULL');
    }
}
