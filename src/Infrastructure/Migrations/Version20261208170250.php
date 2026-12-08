<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208170250 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE author_credit (position INT NOT NULL, name VARCHAR(255) NOT NULL, join_phrase VARCHAR(255) NOT NULL, set_id INT NOT NULL, author_id INT DEFAULT NULL, INDEX IDX_F90258D310FB0D18 (set_id), INDEX IDX_F90258D3F675F31B (author_id), PRIMARY KEY (set_id, position)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE author_credit_set (id INT AUTO_INCREMENT NOT NULL, begin_phrase VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE author_credit ADD CONSTRAINT FK_F90258D310FB0D18 FOREIGN KEY (set_id) REFERENCES author_credit_set (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE author_credit ADD CONSTRAINT FK_F90258D3F675F31B FOREIGN KEY (author_id) REFERENCES author (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE edition ADD author_credit_set_id INT NOT NULL, CHANGE alias_set_id alias_set_id INT NOT NULL');
        $this->addSql('ALTER TABLE edition ADD CONSTRAINT FK_A891181F12907394 FOREIGN KEY (author_credit_set_id) REFERENCES author_credit_set (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_A891181F12907394 ON edition (author_credit_set_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE author_credit DROP FOREIGN KEY FK_F90258D310FB0D18');
        $this->addSql('ALTER TABLE author_credit DROP FOREIGN KEY FK_F90258D3F675F31B');
        $this->addSql('DROP TABLE author_credit');
        $this->addSql('DROP TABLE author_credit_set');
        $this->addSql('ALTER TABLE edition DROP FOREIGN KEY FK_A891181F12907394');
        $this->addSql('DROP INDEX UNIQ_A891181F12907394 ON edition');
        $this->addSql('ALTER TABLE edition DROP author_credit_set_id, CHANGE alias_set_id alias_set_id INT DEFAULT NULL');
    }
}
