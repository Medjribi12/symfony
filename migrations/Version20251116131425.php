<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251116131425 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE constat DROP FOREIGN KEY FK_F96EDD98181A8BA');
        $this->addSql('DROP INDEX IDX_F96EDD98181A8BA ON constat');
        $this->addSql('ALTER TABLE constat ADD voiture2_id INT DEFAULT NULL, ADD cin1 VARCHAR(50) DEFAULT NULL, ADD email1 VARCHAR(255) DEFAULT NULL, ADD assurance1 VARCHAR(255) DEFAULT NULL, ADD visit_assurance1 VARCHAR(255) DEFAULT NULL, ADD nom2 VARCHAR(255) DEFAULT NULL, ADD prenom2 VARCHAR(255) DEFAULT NULL, ADD cin2 VARCHAR(50) DEFAULT NULL, ADD email2 VARCHAR(255) DEFAULT NULL, ADD assurance2 VARCHAR(255) DEFAULT NULL, ADD visit_assurance2 VARCHAR(255) DEFAULT NULL, CHANGE temoins temoins VARCHAR(255) DEFAULT NULL, CHANGE rapport rapport VARCHAR(255) DEFAULT NULL, CHANGE voiture_id voiture1_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE constat ADD CONSTRAINT FK_F96EDD98FDD9F6A9 FOREIGN KEY (voiture1_id) REFERENCES voiture (id)');
        $this->addSql('ALTER TABLE constat ADD CONSTRAINT FK_F96EDD98EF6C5947 FOREIGN KEY (voiture2_id) REFERENCES voiture (id)');
        $this->addSql('CREATE INDEX IDX_F96EDD98FDD9F6A9 ON constat (voiture1_id)');
        $this->addSql('CREATE INDEX IDX_F96EDD98EF6C5947 ON constat (voiture2_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE constat DROP FOREIGN KEY FK_F96EDD98FDD9F6A9');
        $this->addSql('ALTER TABLE constat DROP FOREIGN KEY FK_F96EDD98EF6C5947');
        $this->addSql('DROP INDEX IDX_F96EDD98FDD9F6A9 ON constat');
        $this->addSql('DROP INDEX IDX_F96EDD98EF6C5947 ON constat');
        $this->addSql('ALTER TABLE constat ADD voiture_id INT DEFAULT NULL, DROP voiture1_id, DROP voiture2_id, DROP cin1, DROP email1, DROP assurance1, DROP visit_assurance1, DROP nom2, DROP prenom2, DROP cin2, DROP email2, DROP assurance2, DROP visit_assurance2, CHANGE temoins temoins VARCHAR(255) NOT NULL, CHANGE rapport rapport VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE constat ADD CONSTRAINT FK_F96EDD98181A8BA FOREIGN KEY (voiture_id) REFERENCES voiture (id)');
        $this->addSql('CREATE INDEX IDX_F96EDD98181A8BA ON constat (voiture_id)');
    }
}
