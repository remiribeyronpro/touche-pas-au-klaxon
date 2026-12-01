# Touche pas au klaxon

Application web de covoiturage interne permettant aux collaborateurs
d'une entreprise de proposer et de consulter des trajets entre
différentes agences.

Ce projet a été réalisé dans le cadre de la formation Développeur Web
du Centre Européen de Formation (CEF).

## 1. Objectifs du projet

- Faciliter les déplacements entre les agences de l'entreprise.
- Encourager le covoiturage entre les collaborateurs.
- Centraliser les propositions de trajets.
- Sécuriser l'accès aux fonctionnalités de l'application.
- Permettre l'administration des employés, agences et trajets.

## 2. Technologies utilisées

| Technologie | Utilisation |
|---|---|
| PHP | Développement côté serveur |
| MySQL | Base de données relationnelle |
| PDO | Accès sécurisé à la base de données |
| HTML5 | Structure des pages |
| CSS3 | Mise en forme |
| Bootstrap | Interface responsive |
| Composer | Gestion des dépendances |
| PHPUnit | Tests automatisés |
| PHPStan | Analyse statique du code |
| Git | Gestion des versions |

## 3. Fonctionnalités

### Visiteur non connecté

- Consultation des trajets futurs disposant de places disponibles.
- Accès à la page de connexion.

### Employé connecté

- Connexion et déconnexion sécurisées.
- Consultation des détails d'un trajet.
- Consultation des coordonnées du conducteur.
- Création d'un trajet.
- Modification de ses propres trajets.
- Suppression de ses propres trajets.

### Administrateur

- Accès à un tableau de bord dédié.
- Consultation de la liste des employés.
- Consultation de la liste des agences.
- Création, modification et suppression des agences.
- Consultation de l'ensemble des trajets.
- Consultation des trajets passés et complets.
- Suppression des trajets depuis l'administration.

Une agence associée à un trajet ne peut pas être supprimée.

## 4. Architecture du projet

L'application repose sur une architecture MVC
(Modèle - Vue - Contrôleur).

```text
touche-pas-au-klaxon/
|
|-- app/
|   |-- Controllers/
|   |-- Core/
|   |-- Models/
|   `-- Views/
|
|-- config/
|   `-- database.example.php
|
|-- database/
|   |-- create_database.sql
|   |-- create_tables.sql
|   |-- create_test_tables.sql
|   |-- seed_agences.sql
|   |-- seed_employes.sql
|   |-- seed_trajets.sql
|   `-- update_passwords.sql
|
|-- docs/
|-- public/
|   `-- index.php
|
|-- resources/
|-- tests/
|-- vendor/
|-- .gitignore
|-- composer.json
|-- composer.lock
|-- phpunit.xml
`-- README.md
```

### Modèles

Les modèles assurent les interactions avec la base de données
à l'aide de PDO et de requêtes préparées.

### Vues

Les vues assurent l'affichage des pages et des formulaires.

### Contrôleurs

Les contrôleurs traitent les requêtes, vérifient les autorisations,
valident les données et coordonnent les modèles et les vues.

### Point d'entrée

Le fichier `public/index.php` centralise le routage
et la configuration des sessions.

## 5. Prérequis

- PHP 8.2 ou supérieur.
- MySQL 8.0.16 ou supérieur.
- Composer.
- Git.
- Extensions PHP nécessaires au projet et aux outils de test.

Extensions principales :

- PDO
- PDO MySQL
- mbstring

## 6. Installation

### Étape 1 : récupérer le projet

Cloner le dépôt GitHub ou télécharger son archive ZIP,
puis ouvrir le dossier du projet dans un terminal.

### Étape 2 : installer les dépendances

```bash
composer install
```

Vérifier les extensions PHP nécessaires :

```bash
composer check-platform-reqs
```

### Étape 3 : créer la base de données

Ouvrir MySQL Workbench ou un autre client MySQL.

Exécuter les scripts SQL du dossier `database/`
dans l'ordre suivant :

1. create_database.sql
2. create_tables.sql
3. seed_agences.sql
4. seed_employes.sql
5. seed_trajets.sql
6. update_passwords.sql

La base de données principale se nomme :

```text
touche_pas_au_klaxon
```

### Étape 4 : configurer la connexion MySQL

Copier le fichier :

```text
config/database.example.php
```

Le renommer :

```text
config/database.php
```

Adapter son contenu à la configuration MySQL locale :

```php
<?php

return [
    'host' => 'localhost',
    'port' => 3306,
    'dbname' => 'touche_pas_au_klaxon',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
];
```

Le nom d'utilisateur et le mot de passe doivent correspondre
à la configuration MySQL de l'environnement utilisé.

Le fichier contenant les véritables identifiants est exclu
du dépôt Git grâce au fichier `.gitignore`.

### Étape 5 : lancer l'application

Depuis la racine du projet :

```bash
php -S localhost:8000 -t public
```

Ouvrir ensuite l'adresse suivante dans un navigateur :

http://localhost:8000

Le serveur PHP intégré est destiné au développement local.

## 7. Base de données

La base de données repose sur trois tables principales.

### employes

Contient les informations des collaborateurs :

- Identifiant
- Nom
- Prénom
- Téléphone
- Adresse e-mail
- Mot de passe haché
- Rôle

### agences

Contient les agences de l'entreprise :

- Identifiant
- Ville

### trajets

Contient les propositions de covoiturage :

- Identifiant
- Employé
- Agence de départ
- Agence d'arrivée
- Date et heure de départ
- Date et heure d'arrivée
- Nombre total de places
- Nombre de places disponibles

Les relations sont assurées par des clés étrangères.

Des contraintes garantissent également la cohérence
des informations enregistrées.

## 8. Routes principales

| Route | Méthode | Fonctionnalité |
|---|---|---|
| / | GET | Page d'accueil |
| /login | GET, POST | Connexion |
| /logout | POST | Déconnexion |
| /trajets/details | GET | Détails d'un trajet |
| /trajets/create | GET, POST | Création d'un trajet |
| /trajets/edit | GET, POST | Modification d'un trajet |
| /trajets/delete | POST | Suppression d'un trajet |
| /admin | GET | Tableau de bord |
| /admin/employes | GET | Liste des employés |
| /admin/agences | GET | Liste des agences |
| /admin/agences/create | GET, POST | Création d'une agence |
| /admin/agences/edit | GET, POST | Modification d'une agence |
| /admin/agences/delete | POST | Suppression d'une agence |
| /admin/trajets | GET | Liste administrative des trajets |
| /admin/trajets/delete | POST | Suppression administrative |

## 9. Sécurité

Plusieurs mécanismes de sécurité sont mis en place :

- Requêtes SQL préparées avec PDO.
- Désactivation des requêtes préparées émulées.
- Vérification des mots de passe avec password_verify().
- Protection CSRF des opérations sensibles.
- Validation des données côté serveur.
- Vérification des droits administrateur.
- Vérification de la propriété des trajets.
- Régénération de l'identifiant de session après connexion.
- Destruction de la session lors de la déconnexion.
- Cookies de session HttpOnly.
- Cookies SameSite Lax.
- Cookies Secure lorsque HTTPS est détecté.
- Activation du mode strict des sessions PHP.
- Protection contre le clickjacking.
- En-têtes HTTP de sécurité.
- Exclusion des identifiants de connexion du dépôt Git.

Une revue manuelle des principaux contrôleurs, modèles
et fichiers de configuration a également été réalisée.

Un déploiement en production nécessite une configuration
HTTPS et des permissions MySQL adaptées.

## 10. Tests automatisés

Les tests sont réalisés avec PHPUnit.

### Configuration de la base de test

La base de données utilisée pour les tests se nomme :

```text
touche_pas_au_klaxon_test
```

Exécuter le script suivant dans MySQL :

```text
database/create_test_tables.sql
```

Le fichier `phpunit.xml` configure l'environnement de test.

Les tests utilisent une base distincte afin de ne pas modifier
les données de l'application principale.

### Exécution des tests

```bash
composer test
```

### Résultats obtenus

| Indicateur | Résultat |
|---|---|
| Tests exécutés | 31 |
| Tests réussis | 31 |
| Assertions | 97 |
| Taux de réussite | 100 % |

Les tests couvrent notamment :

- La connexion à la base de données.
- L'isolation de la base de test.
- L'authentification des employés.
- La gestion des agences.
- La gestion des trajets.
- Les restrictions de propriété.
- La protection des agences utilisées.
- Le filtrage des trajets indisponibles.

## 11. Analyse statique

L'analyse statique est réalisée avec PHPStan au niveau 5.

```bash
composer analyse
```

Résultats obtenus :

- 19 fichiers analysés.
- Aucune erreur détectée.

## 12. Vérification des dépendances

```bash
composer audit
```

Lors de la dernière vérification, aucune vulnérabilité connue
n'a été signalée dans les dépendances installées.

Validation de la configuration Composer :

```bash
composer validate
```

## 13. Tests fonctionnels

Les vérifications manuelles suivantes ont été réalisées :

| Fonctionnalité | Résultat |
|---|---|
| Affichage de l'accueil | Réussi |
| Connexion employé | Réussi |
| Consultation d'un trajet | Réussi |
| Création d'un trajet | Réussi |
| Modification d'un trajet | Réussi |
| Suppression d'un trajet | Réussi |
| Refus d'accès administrateur non autorisé | Réussi |
| Connexion administrateur | Réussi |
| Consultation des employés | Réussi |
| Gestion des agences | Réussi |
| Suppression administrative d'un trajet | Réussi |
| Déconnexion | Réussi |
| Gestion des pages inexistantes | Réussi |

## 14. Améliorations envisageables

- Système de réservation des places.
- Notifications par e-mail.
- Recherche avancée des trajets.
- Historique personnel des déplacements.
- Limitation des tentatives de connexion.
- Statistiques de covoiturage.

## 15. Auteur

Rémi Ribeyron

Projet réalisé dans le cadre de la formation Développeur Web
du Centre Européen de Formation.

## 16. Licence

Projet pédagogique.

Licence déclarée dans Composer : proprietary.
