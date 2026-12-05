# MLD (Modèle Logique de Données)

## Schéma

    utilisateur
    {
        int id PK
        varchar email UK
        varchar password_hash
        datetime created_at
    }

    categorie
    {
        int id PK
        int user_id FK "nullable"
        varchar nom
        varchar type
    }

    transactions
    {
        int id PK
        int user_id FK
        int categorie_id FK
        decimal montant
        varchar type
        varchar description
        date date_transaction
        datetime created_at
        datetime updated_at
    }

    budget
    {
        int id PK
        int user_id FK
        int categorie_id FK
        tinyint mois
        smallint annee
        decimal plafond
    }

    historique_imports
    {
        int id PK
        datetime date_import
        varchar statut
        int nombre_lignes
        varchar identifiant_lot UK
    }

    audit_transaction
    {
        int id PK
        int transaction_id "sans contrainte FK"
        varchar action
        json anciennes_valeurs
        json nouvelles_valeurs
        datetime date_action
    }

## Clés étrangères

| Table source      | Colonne        | Référence                            | Nullable |
| ----------------- | -------------- | ------------------------------------ | -------- |
| categorie         | user_id        | utilisateur(id)                      | Oui      |
| transactions      | user_id        | utilisateur(id)                      | Non      |
| transactions      | categorie_id   | categorie(id)                        | Non      |
| budget            | user_id        | utilisateur(id)                      | Non      |
| budget            | categorie_id   | categorie(id)                        | Non      |
| audit_transaction | transaction_id | transactions(id), sans contrainte FK | Non      |

## Contraintes d'unicité

- `utilisateur.email`
- `historique_imports.identifiant_lot`
- `budget (user_id, categorie_id, mois, annee)`

## Choix de conception

- `categorie.user_id` est nullable : une catégorie sans utilisateur est une catégorie globale.
- `audit_transaction.transaction_id` n'a pas de contrainte FK : l'audit doit survivre à la suppression de la transaction.
- `historique_imports` est indépendante : elle trace les transferts MySQL → DuckLake.
- `type` est présent dans `categorie` et `transactions` : redondance à justifier ou à supprimer.

## MCD réaliser sur MCD Designer
![alt text](FINANCE_HISTORY.png)