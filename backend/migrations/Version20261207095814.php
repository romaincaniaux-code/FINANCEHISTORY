<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261207095814 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Alignement des entités Doctrine sur le schéma existant';
    }

    public function up(Schema $schema): void
    {
        // ! audit_transaction.action et budget.uniq_budget déjà appliqués lors du premier essai
        // ! fk_budget_utilisateur supprimé automatiquement par MariaDB (remplacé par uniq_budget)
        $this->addSql('ALTER TABLE budget RENAME INDEX fk_budget_categorie TO IDX_73F2F77BC9486A13');
        $this->addSql('ALTER TABLE categorie CHANGE type type VARCHAR(20) NOT NULL');
        $this->addSql('ALTER TABLE categorie RENAME INDEX fk_categorie_utilisateur TO IDX_497DD63450EAE44');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1A81B26353464AFE ON historique_imports (identifiant_lot)');
        $this->addSql('ALTER TABLE transactions CHANGE type type VARCHAR(20) NOT NULL');
        $this->addSql('ALTER TABLE transactions RENAME INDEX fk_transactions_utilisateur TO IDX_EAA81A4C50EAE44');
        $this->addSql('ALTER TABLE transactions RENAME INDEX fk_transactions_categorie TO IDX_EAA81A4CC9486A13');
        $this->addSql('ALTER TABLE utilisateur CHANGE email email VARCHAR(180) NOT NULL, CHANGE password_hash password_hash VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE utilisateur RENAME INDEX uq_utilisateur_email TO UNIQ_1D1C63B3E7927C74');
    }

    public function down(Schema $schema): void
    {
        // ! Retour arrière non géré (migration partielle)
        $this->throwIrreversibleMigrationException();
    }
}