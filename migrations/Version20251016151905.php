<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251016151905 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
{
    // 1) ajouter la colonne en NULL pour ne pas casser les lignes existantes
    $this->addSql("ALTER TABLE classroom 
        ADD create_at DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)'");

    // 2) backfill sur les données déjà présentes (NOW() ou la valeur que tu veux)
    $this->addSql("UPDATE classroom SET create_at = NOW() WHERE create_at IS NULL");

    // 3) verrouiller la contrainte NOT NULL une fois toutes les lignes remplies
    $this->addSql("ALTER TABLE classroom 
        MODIFY create_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)'");
}

public function down(Schema $schema): void
{
    $this->addSql("ALTER TABLE classroom DROP create_at");
}
}
