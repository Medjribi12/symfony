<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251130124918 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE constat ADD circumstances1 VARCHAR(255) DEFAULT NULL, ADD circumstances2 VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE utilisateur ADD adresse VARCHAR(255) DEFAULT NULL, ADD permis_conduite_number VARCHAR(50) DEFAULT NULL, ADD permis_delivery_date DATE DEFAULT NULL, ADD insurance_company VARCHAR(255) DEFAULT NULL, ADD insurance_policy_number VARCHAR(50) DEFAULT NULL, ADD insurance_check_date DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE voiture ADD vehicle_assurer_name VARCHAR(255) DEFAULT NULL, ADD policy_number VARCHAR(50) DEFAULT NULL, ADD insurance_agency VARCHAR(255) DEFAULT NULL, ADD attestation_valid_date DATE DEFAULT NULL, ADD vehicle_type VARCHAR(255) DEFAULT NULL, ADD number_of_seats INT DEFAULT NULL, ADD total_mass VARCHAR(50) DEFAULT NULL, ADD max_mass VARCHAR(50) DEFAULT NULL, ADD registration_date DATE DEFAULT NULL, ADD engine_power VARCHAR(50) DEFAULT NULL, ADD technical_check_date DATE DEFAULT NULL, ADD circumstance VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE constat DROP circumstances1, DROP circumstances2');
        $this->addSql('ALTER TABLE utilisateur DROP adresse, DROP permis_conduite_number, DROP permis_delivery_date, DROP insurance_company, DROP insurance_policy_number, DROP insurance_check_date');
        $this->addSql('ALTER TABLE voiture DROP vehicle_assurer_name, DROP policy_number, DROP insurance_agency, DROP attestation_valid_date, DROP vehicle_type, DROP number_of_seats, DROP total_mass, DROP max_mass, DROP registration_date, DROP engine_power, DROP technical_check_date, DROP circumstance');
    }
}
