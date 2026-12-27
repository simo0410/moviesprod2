<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261227214326 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE screenings (id INT AUTO_INCREMENT NOT NULL, starts_at DATETIME NOT NULL, room VARCHAR(20) NOT NULL, price NUMERIC(5, 2) NOT NULL, available_seats INT NOT NULL, film_id INT NOT NULL, INDEX IDX_350DCAA3567F5183 (film_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE screenings ADD CONSTRAINT FK_350DCAA3567F5183 FOREIGN KEY (film_id) REFERENCES films (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE screenings DROP FOREIGN KEY FK_350DCAA3567F5183');
        $this->addSql('DROP TABLE screenings');
    }
}
