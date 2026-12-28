<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261228173154 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE user_workshop (user_id INT NOT NULL, workshop_id INT NOT NULL, INDEX IDX_7BE2E6C4A76ED395 (user_id), INDEX IDX_7BE2E6C41FDCE57C (workshop_id), PRIMARY KEY (user_id, workshop_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE workshops (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(10) NOT NULL, title VARCHAR(100) NOT NULL, duration INT NOT NULL, places INT NOT NULL, UNIQUE INDEX UNIQ_879CA6A077153098 (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE user_workshop ADD CONSTRAINT FK_7BE2E6C4A76ED395 FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE user_workshop ADD CONSTRAINT FK_7BE2E6C41FDCE57C FOREIGN KEY (workshop_id) REFERENCES workshops (id) ON DELETE CASCADE ON UPDATE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user_workshop DROP FOREIGN KEY FK_7BE2E6C4A76ED395');
        $this->addSql('ALTER TABLE user_workshop DROP FOREIGN KEY FK_7BE2E6C41FDCE57C');
        $this->addSql('DROP TABLE user_workshop');
        $this->addSql('DROP TABLE workshops');
    }
}
