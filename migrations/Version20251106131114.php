<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251106131114 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE annonce ADD utilisateur_auth_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE annonce ADD CONSTRAINT FK_F65593E5FA89760E FOREIGN KEY (utilisateur_auth_id) REFERENCES utilisateur (id)');
        $this->addSql('CREATE INDEX IDX_F65593E5FA89760E ON annonce (utilisateur_auth_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE annonce DROP FOREIGN KEY FK_F65593E5FA89760E');
        $this->addSql('DROP INDEX IDX_F65593E5FA89760E ON annonce');
        $this->addSql('ALTER TABLE annonce DROP utilisateur_auth_id');
    }
}
