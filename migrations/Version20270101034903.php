<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20270101034903 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE expedition (id INT AUTO_INCREMENT NOT NULL, numero_suivi VARCHAR(255) NOT NULL, poids_kg INT NOT NULL, prix INT NOT NULL, statut VARCHAR(255) NOT NULL, date_creation DATETIME NOT NULL, client_id INT NOT NULL, agence_id INT NOT NULL, vehicule_id INT NOT NULL, tarif_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_692907E81E3E1B2 (numero_suivi), INDEX IDX_692907E19EB6921 (client_id), INDEX IDX_692907ED725330D (agence_id), INDEX IDX_692907E4A4A3511 (vehicule_id), INDEX IDX_692907E357C0A59 (tarif_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE historique_statut (id INT AUTO_INCREMENT NOT NULL, statut VARCHAR(255) NOT NULL, date_changement DATETIME NOT NULL, expedition_id INT NOT NULL, INDEX IDX_2C2650E3576EF81E (expedition_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE expedition ADD CONSTRAINT FK_692907E19EB6921 FOREIGN KEY (client_id) REFERENCES client (id)');
        $this->addSql('ALTER TABLE expedition ADD CONSTRAINT FK_692907ED725330D FOREIGN KEY (agence_id) REFERENCES agence (id)');
        $this->addSql('ALTER TABLE expedition ADD CONSTRAINT FK_692907E4A4A3511 FOREIGN KEY (vehicule_id) REFERENCES vehicule (id)');
        $this->addSql('ALTER TABLE expedition ADD CONSTRAINT FK_692907E357C0A59 FOREIGN KEY (tarif_id) REFERENCES tarif (id)');
        $this->addSql('ALTER TABLE historique_statut ADD CONSTRAINT FK_2C2650E3576EF81E FOREIGN KEY (expedition_id) REFERENCES expedition (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE expedition DROP FOREIGN KEY FK_692907E19EB6921');
        $this->addSql('ALTER TABLE expedition DROP FOREIGN KEY FK_692907ED725330D');
        $this->addSql('ALTER TABLE expedition DROP FOREIGN KEY FK_692907E4A4A3511');
        $this->addSql('ALTER TABLE expedition DROP FOREIGN KEY FK_692907E357C0A59');
        $this->addSql('ALTER TABLE historique_statut DROP FOREIGN KEY FK_2C2650E3576EF81E');
        $this->addSql('DROP TABLE expedition');
        $this->addSql('DROP TABLE historique_statut');
    }
}
