# 💰 MONEY TRACKER

## 📌 Présentation du projet

**Money Tracker** est une application web de gestion des finances personnelles. Elle permet aux utilisateurs de suivre leurs revenus et leurs dépenses, d'organiser leurs transactions et de consulter leur situation financière.

Le projet est développé avec HTML, CSS, JavaScript, PHP et MySQL.

## 🎯 Objectifs

- Gérer les revenus et les dépenses.
- Ajouter, afficher et supprimer des transactions.
- Organiser les transactions par catégories.
- Calculer le total des revenus et des dépenses.
- Consulter le solde disponible.
- Sécuriser l'accès aux données de chaque utilisateur.

## 🛠️ Technologies utilisées

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des pages |
| CSS3 | Mise en forme |
| JavaScript | Interactions dynamiques |
| PHP | Traitement côté serveur |
| PDO | Connexion à la base de données |
| MySQL | Stockage des données |
| XAMPP | Environnement local |

## ⚙️ Fonctionnalités

### 1. Authentification
- Inscription des utilisateurs.
- Connexion et déconnexion.
- Hashage des mots de passe avec `password_hash()`.
- Vérification des mots de passe avec `password_verify()`.
- Gestion des sessions PHP.

### 2. Gestion des transactions
- Ajouter une transaction.
- Définir une description, un montant et une date.
- Choisir le type : revenu ou dépense.
- Afficher les transactions.
- Supprimer une transaction.

### 3. Gestion des catégories
- Saisir librement le nom d'une catégorie.
- Ajouter automatiquement la catégorie à la base de données.
- Associer chaque catégorie à un type : revenu ou dépense.
- Relier les transactions à leurs catégories grâce à `category_id`.

### 4. Suivi financier
- Calculer le total des revenus.
- Calculer le total des dépenses.
- Calculer le solde disponible.

## 🗄️ Structure de la base de données

La base de données utilisée est `money_tracker`.

### Table : users

Stocke les informations des utilisateurs.

- `id`
- `name`
- `email`
- `password`

### Table : categories

Stocke les catégories créées par les utilisateurs.

- `category_id`
- `name`
- `type`
- `id` (identifiant de l'utilisateur)

### Table : transactions

Stocke les opérations financières.

- `id`
- `description`
- `amount`
- `date`
- `type`
- `id` (identifiant de l'utilisateur)
- `category_id`

## 📂 Structure du projet

```text
Money_Tracker/
│
├── connexionBD.php
├── inscription.php
├── login.php
├── form.php
├── ajouter.php
├── afficher.php
├── supprimer.php
├── money.html
├── script.js
├── style.css
└── README.md
```

## 🚀 Installation et lancement

### 1. Prérequis

- Installer XAMPP.
- Démarrer Apache et MySQL.
- Installer Visual Studio Code.
- Disposer de PHP et MySQL.

### 2. Récupérer le projet

```bash
git clone https://github.com/errjysafaa-sys/Money_Tracker.git
```

### 3. Installer le projet

Placer le dossier `Money_Tracker` dans :

```text
C:\xampp\htdocs\
```

### 4. Créer la base de données

Ouvrir phpMyAdmin :

```text
http://localhost/phpmyadmin
```

Créer une base de données nommée :

```sql
money_tracker
```

Créer les tables `users`, `categories` et `transactions` selon la structure SQL du projet.

### 5. Configurer la connexion PDO

Dans `connexionBD.php`, configurer les informations de connexion :

```php
$host = "localhost";
$dbname = "money_tracker";
$user = "root";
$password = "";
```

Adapter le mot de passe selon ta configuration MySQL.

### 6. Lancer le projet

Ouvrir le navigateur et accéder à :

```text
http://localhost/Money_Tracker/
```

## 🔐 Sécurité

- Utilisation de PDO et des requêtes préparées.
- Hashage des mots de passe.
- Vérification des sessions utilisateur.
- Protection des données personnelles.
- Vérification des données envoyées par les formulaires.

## 👩‍💻 Réalisation

Projet individuel réalisé dans le cadre de la formation en développement informatique à YouCode.

**Auteur : Safaa**

