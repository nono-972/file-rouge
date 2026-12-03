<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261203141717 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acteur ADD statut TINYINT NOT NULL');
        $this->addSql('ALTER TABLE commentaire ADD statut TINYINT NOT NULL');
        $this->addSql('ALTER TABLE film ADD statut TINYINT NOT NULL');
        $this->addSql('ALTER TABLE genre ADD statut TINYINT NOT NULL');
        $this->addSql('ALTER TABLE user ADD statut TINYINT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acteur DROP statut');
        $this->addSql('ALTER TABLE commentaire DROP statut');
        $this->addSql('ALTER TABLE film DROP statut');
        $this->addSql('ALTER TABLE genre DROP statut');
        $this->addSql('ALTER TABLE user DROP statut');
    }
}
