<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251130140745 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE constat ADD visit_assurance1_start DATE DEFAULT NULL, ADD visit_assurance1_end DATE DEFAULT NULL, ADD visit_assurance2_start DATE DEFAULT NULL, ADD visit_assurance2_end DATE DEFAULT NULL, DROP visit_assurance1, DROP visit_assurance2');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE constat ADD visit_assurance1 VARCHAR(255) DEFAULT NULL, ADD visit_assurance2 VARCHAR(255) DEFAULT NULL, DROP visit_assurance1_start, DROP visit_assurance1_end, DROP visit_assurance2_start, DROP visit_assurance2_end');
    }
}
