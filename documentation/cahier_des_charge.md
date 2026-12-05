Un utilisateur ne consulte et ne modifie que ses propres transactions et budgets.

Une transaction est soit un REVENU , soit une DEPENSE , avec un montant strictement positif ( > 0 ).

Une catégorie peut être globale ( user_id IS NULL , ex: Salaire, Logement, Alimentation,

Transport, Loisirs, Santé, Abonnements) ou personnelle ( user_id renseigné), et son type doit correspondre à celui de la transaction.

Un budget est défini par un plafond strictement positif pour un utilisateur, une catégorie, un mois (1 à 12) et une année.

Les modifications sensibles et les imports analytiques sont tracés dans des tables d'audit dédiées.
