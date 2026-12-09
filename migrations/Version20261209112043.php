<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261209112043 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE artists (id INT AUTO_INCREMENT NOT NULL, firstname VARCHAR(60) NOT NULL, lastname VARCHAR(60) NOT NULL, birth_date DATE NOT NULL, gender VARCHAR(1) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE categories (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE directors (id INT AUTO_INCREMENT NOT NULL, firstname VARCHAR(60) NOT NULL, lastname VARCHAR(60) NOT NULL, nationality VARCHAR(100) NOT NULL, birth_date DATE NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE films (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(100) NOT NULL, description LONGTEXT DEFAULT NULL, annee INT NOT NULL, category_id INT NOT NULL, director_id INT DEFAULT NULL, INDEX IDX_CEECCA5112469DE2 (category_id), INDEX IDX_CEECCA51899FB366 (director_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE film_artist (film_id INT NOT NULL, artist_id INT NOT NULL, INDEX IDX_6AABAB8D567F5183 (film_id), INDEX IDX_6AABAB8DB7970CF8 (artist_id), PRIMARY KEY (film_id, artist_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE reviews (id INT AUTO_INCREMENT NOT NULL, author VARCHAR(100) NOT NULL, content LONGTEXT NOT NULL, rating INT NOT NULL, created_at DATETIME NOT NULL, film_id INT NOT NULL, INDEX IDX_6970EB0F567F5183 (film_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE films ADD CONSTRAINT FK_CEECCA5112469DE2 FOREIGN KEY (category_id) REFERENCES categories (id)');
        $this->addSql('ALTER TABLE films ADD CONSTRAINT FK_CEECCA51899FB366 FOREIGN KEY (director_id) REFERENCES directors (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE film_artist ADD CONSTRAINT FK_6AABAB8D567F5183 FOREIGN KEY (film_id) REFERENCES films (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE film_artist ADD CONSTRAINT FK_6AABAB8DB7970CF8 FOREIGN KEY (artist_id) REFERENCES artists (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE reviews ADD CONSTRAINT FK_6970EB0F567F5183 FOREIGN KEY (film_id) REFERENCES films (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE films DROP FOREIGN KEY FK_CEECCA5112469DE2');
        $this->addSql('ALTER TABLE films DROP FOREIGN KEY FK_CEECCA51899FB366');
        $this->addSql('ALTER TABLE film_artist DROP FOREIGN KEY FK_6AABAB8D567F5183');
        $this->addSql('ALTER TABLE film_artist DROP FOREIGN KEY FK_6AABAB8DB7970CF8');
        $this->addSql('ALTER TABLE reviews DROP FOREIGN KEY FK_6970EB0F567F5183');
        $this->addSql('DROP TABLE artists');
        $this->addSql('DROP TABLE categories');
        $this->addSql('DROP TABLE directors');
        $this->addSql('DROP TABLE films');
        $this->addSql('DROP TABLE film_artist');
        $this->addSql('DROP TABLE reviews');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
