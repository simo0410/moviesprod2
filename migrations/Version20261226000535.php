<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226000535 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE studios (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(60) NOT NULL, country VARCHAR(60) NOT NULL, creation_year INT DEFAULT NULL, UNIQUE INDEX UNIQ_3946F2B55E237E06 (name), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE films ADD studio_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE films ADD CONSTRAINT FK_CEECCA51446F285F FOREIGN KEY (studio_id) REFERENCES studios (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX IDX_CEECCA51446F285F ON films (studio_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE studios');
        $this->addSql('ALTER TABLE films DROP FOREIGN KEY FK_CEECCA51446F285F');
        $this->addSql('DROP INDEX IDX_CEECCA51446F285F ON films');
        $this->addSql('ALTER TABLE films DROP studio_id');
    }
}
