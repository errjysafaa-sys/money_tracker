# Money Tracker — Gestion des finances personnelles

## Présentation du projet

Money Tracker est une application de gestion des finances personnelles qui permet à l'utilisateur de suivre ses revenus et ses dépenses.

L'objectif est de faciliter la gestion du budget personnel grâce à l'enregistrement, la consultation et l'analyse des transactions financières.

## Objectifs

- Enregistrer les revenus et les dépenses.
- Consulter les transactions.
- Rechercher des transactions selon différents critères.
- Trier les transactions par date ou par montant.
- Calculer les statistiques financières.
- Consulter le solde disponible.

## Technologies utilisées

- **HTML5** : structure de l'application.
- **CSS3** : mise en forme et design.
- **JavaScript (ES6)** : gestion des interactions.
- **LocalStorage** : stockage des données côté navigateur dans la version frontend.
- **MySQL** : création et gestion de la base de données.
- **SQL** : manipulation et interrogation des données.

## Structure de la base de données

Nom de la base de données : `money_tracker`

La base de données contient deux tables principales :

### 1. Table `categories`

| Champ | Type | Description |
|---|---|---|
| id | INT | Clé primaire, auto-incrémentée |
| name | VARCHAR(100) | Nom de la catégorie, obligatoire et unique |
| description | TEXT | Description facultative |

### 2. Table `transactions`

| Champ | Type | Description |
|---|---|---|
| id | INT | Clé primaire, auto-incrémentée |
| amount | DECIMAL(10,2) | Montant de la transaction |
| description | TEXT | Description de la transaction |
| type | ENUM | income ou expense |
| transaction_date | DATE | Date de la transaction |
| category_id | INT | Clé étrangère vers categories |

## Fonctionnalités SQL

### Gestion des données
- Création des tables.
- Insertion des catégories et des transactions.
- Modification d'une transaction avec `UPDATE`.
- Suppression d'une transaction avec `DELETE`.

### Recherche et consultation
- Afficher toutes les transactions.
- Afficher les revenus (`income`).
- Afficher les dépenses (`expense`).
- Rechercher les transactions dont le montant dépasse 500 DH.
- Rechercher les transactions entre deux dates.
- Rechercher les transactions par catégorie.
- Rechercher une transaction par mot-clé dans sa description.

### Tri des données
- Trier les transactions par date.
- Trier les transactions par montant.
- Afficher les 5 transactions ayant les montants les plus élevés.
- Afficher les 10 transactions les plus récentes.

### Statistiques financières
- Total des revenus.
- Total des dépenses.
- Solde : revenus - dépenses.
- Nombre total de transactions.
- Moyenne des dépenses.
- Dépense la plus élevée.
- Dépense la plus faible.
- Total des dépenses par mois.
- Total des revenus par mois.

## Installation et exécution

1. Installer MySQL et Visual Studio Code.
2. Installer l'extension SQLTools ainsi que son driver MySQL.
3. Créer une connexion MySQL avec les informations de connexion locales.
4. Créer la base de données `money_tracker`.
5. Ouvrir le fichier `database.sql` dans Visual Studio Code.
6. Exécuter les requêtes SQL pour créer les tables et manipuler les données.

## Organisation du projet

```text
Money-Tracker/
│
├── index.html
├── style.css
├── script.js
├── database.sql
└── README.md
```

## Remarque

La version frontend utilise actuellement LocalStorage pour gérer les données dans le navigateur. La base MySQL est préparée et manipulée séparément avec SQL. Une connexion réelle entre l'interface et MySQL nécessitera une couche backend.

## Conclusion

Ce projet permet de mettre en pratique les bases du développement web et de la gestion des bases de données relationnelles, notamment la création des tables, les relations entre les données, les requêtes SQL et le calcul des statistiques financières.