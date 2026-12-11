<?php

declare(strict_types=1);

namespace App\Infrastructure\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261210052949 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE author CHANGE description description LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE edition ADD description LONGTEXT DEFAULT NULL, ADD dimensions_width_mm NUMERIC(6, 2) DEFAULT NULL, ADD dimensions_height_mm NUMERIC(6, 2) DEFAULT NULL, ADD dimensions_depth_mm NUMERIC(6, 2) DEFAULT NULL, DROP dimensions_width, DROP dimensions_height, DROP dimensions_depth');
        $this->addSql('ALTER TABLE publisher DROP INDEX IDX_9CE8D546BFE653D0, ADD UNIQUE INDEX UNIQ_9CE8D546BFE653D0 (image_set_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE author CHANGE description description VARCHAR(1024) NOT NULL');
        $this->addSql('ALTER TABLE edition ADD dimensions_width INT NOT NULL, ADD dimensions_height INT NOT NULL, ADD dimensions_depth INT NOT NULL, DROP description, DROP dimensions_width_mm, DROP dimensions_height_mm, DROP dimensions_depth_mm');
        $this->addSql('ALTER TABLE publisher DROP INDEX UNIQ_9CE8D546BFE653D0, ADD INDEX IDX_9CE8D546BFE653D0 (image_set_id)');
    }
}
