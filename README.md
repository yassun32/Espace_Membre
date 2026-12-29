# Espace Membre

Application web de gestion des membres et d'authentification développée avec **PHP procédural** et **MySQL**.

## Description

Espace Membre est une application web qui permet aux membres d'un centre de formation de créer un compte, se connecter et gérer leurs informations personnelles.

Ce projet a été réalisé dans le cadre d'un workshop de renforcement en PHP et MySQL.

## Fonctionnalités

- **Inscription :** création d'un compte avec validation des données.
- **Connexion :** authentification sécurisée par email et mot de passe.
- **Profil :** consultation des informations personnelles.
- **Modification :** mise à jour des informations du profil.
- **Suppression :** suppression du compte après confirmation.
- **Historique :** enregistrement des connexions des membres.
- **Gestion des formations :** association de chaque membre à une formation.

## Technologies utilisées

- PHP 8 (Programmation procédurale)
- MySQL 8
- PDO
- HTML5
- CSS3
- Docker

## Structure du projet

```text
espace-membre/
│
├── config/
│   └── database.php
│
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── queries.sql
│
├── register.php
├── login.php
├── profil.php
├── logout.php
├── supprimer.php
│
└── README.md
```

## Installation et lancement

### 1. Cloner le projet

```bash
git clone <repository-url>
cd espace-membre
```

### 2. Lancer MySQL avec Docker

```bash
docker run --name espace-membre-db \
-e MYSQL_ROOT_PASSWORD=root \
-p 3309:3306 \
-d mysql:8.0
```

### 3. Créer la base de données

```bash
docker exec -i espace-membre-db \
mysql -u root -proot \
--default-character-set=utf8mb4 < database/schema.sql
```

### 4. Importer les données de test

```bash
docker exec -i espace-membre-db \
mysql -u root -proot \
--default-character-set=utf8mb4 < database/seed.sql
```

### 5. Lancer le serveur PHP

```bash
php -S localhost:8000
```

Ouvrir ensuite :

```text
http://localhost:8000/register.php
```

## Sécurité

- Utilisation de requêtes préparées avec PDO.
- Hachage des mots de passe avec `password_hash()`.
- Vérification des mots de passe avec `password_verify()`.
- Validation des données côté serveur.
- Protection des sessions.
- Échappement des données affichées avec `htmlspecialchars()`.

## Objectif pédagogique

Comprendre et mettre en pratique les quatre opérations CRUD :

- Create
- Read
- Update
- Delete

---

**Project:** Espace Membre  
**Category:** PHP & MySQL – Web Development
