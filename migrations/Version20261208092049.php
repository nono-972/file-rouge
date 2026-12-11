<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208092049 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE film_image (film_id INT NOT NULL, image_id INT NOT NULL, INDEX IDX_5C51FA0F567F5183 (film_id), INDEX IDX_5C51FA0F3DA5256D (image_id), PRIMARY KEY (film_id, image_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE image (id INT AUTO_INCREMENT NOT NULL, image_name VARCHAR(255) DEFAULT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE film_image ADD CONSTRAINT FK_5C51FA0F567F5183 FOREIGN KEY (film_id) REFERENCES film (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE film_image ADD CONSTRAINT FK_5C51FA0F3DA5256D FOREIGN KEY (image_id) REFERENCES image (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE film_image DROP FOREIGN KEY FK_5C51FA0F567F5183');
        $this->addSql('ALTER TABLE film_image DROP FOREIGN KEY FK_5C51FA0F3DA5256D');
        $this->addSql('DROP TABLE film_image');
        $this->addSql('DROP TABLE image');
    }
}
