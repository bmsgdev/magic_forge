# Magic Forge MVC Framework

Magic Forge MVC est un écosystème PHP professionnel conçu pour la génération et la gestion ultra-rapide de modules de données. Basé sur une architecture MVC propre et légère, il automatise l'intégralité du cycle de vie d'un projet, de la création de la base de données à la génération de code sécurisé.

## Workflow de Développement

Ce framework est un "Générateur de Projets". Pour garantir la propreté de votre travail, suivez systématiquement ce cycle :

1. **Génération initiale** : N'éditez pas ce dossier source. Utilisez-le pour engendrer un nouveau projet vierge.
2. **Développement isolé** : Travaillez uniquement dans le dossier projet généré.
3. **Mise à jour à chaud** : Utilisez la Forge Web ou le CLI pour modifier vos structures sans casser votre code.

---

## Démarrage Rapide en 3 Étapes

Il est impératif de commencer par la création d'un nouvel espace de travail :

### 1. Initialiser le Projet
Lancez la commande suivante depuis ce dossier :
```bash
php forge make:project
```
*Le script créera le dossier cible, configurera l'application et tentera de créer automatiquement la base de données MySQL.*

### 2. Lancer le Projet
Déplacez-vous dans votre nouveau dossier et démarrez le serveur :
```bash
cd chemin/vers/votre-projet
php -S localhost:8000 server.php
```

### 3. Accéder à l'Administration
Ouvrez votre navigateur sur :
- **Accueil** : http://localhost:8000
- **Admin Forge** : http://localhost:8000/forge

---

## Fonctionnalités "Elite"

### Magic Forge Web (Générateur & ALTER)
L'interface `/forge` permet de piloter votre base de données sans phpMyAdmin :
* **Gestion Dynamique** : Création, modification et suppression de tables à la volée.
* **Relations Intelligentes** : Définition de clés étrangères avec concaténation de colonnes (ex: Nom + Prénom) persistée via métadonnées SQL.
* **Génération MVC 1-Click** : Production instantanée de contrôleurs, modèles et vues avec Drag & Drop pour l'ordre des colonnes.
* **Nettoyage Automatique** : Lors de la suppression d'une colonne, le système détecte et supprime les contraintes de clés étrangères associées.

### Authentification Adaptative
Le framework propose un système de sécurité global et flexible :
* **Login Forcé** : Masquage automatique de la navigation applicative pour les non-connectés.
* **Mapping Dynamique** : Personnalisez la table utilisateur, la colonne login et la colonne mot de passe via `config.php`.
* **Inscription Déductive** : Le système d'inscription détecte seul les nouveaux champs ajoutés à la base et au formulaire.
* **Layout Intelligent** : La barre latérale et le menu supérieur s'adaptent dynamiquement à l'état de session et aux droits d'accès.

### Arsenal de Helpers Techniques
* **renderTable()** : Génération de tableaux riches avec badges, icônes, détection d'images et liens de relation.
* **Database CRUD** : Méthodes simplifiées pour le cycle de vie complet des données (`create`, `update`, `delete`, `findAll`, `findOneWhere`).
* **Upload Sécurisé** : Gestion des fichiers et images avec nettoyage des noms.

---

## Structure du Projet

L'architecture suit scrupuleusement les standards MVC :
- **app/core/** : Noyau (Routeur, Base Controller).
- **app/controllers/** : Gestionnaires de modules.
- **app/views/** : Templates HTML/PHP (Bootstrap 5 natif).
- **app/helpers/** : Moteur de rendu et utilitaires métier.
- **public/** : Assets statiques et environnement client.

---

## Configuration (`config/config.php`)

Centralisez vos réglages en quelques lignes :
- `AUTH_REQUIRED` : Verrouillage total de l'application.
- `ENABLE_WEB_FORGE` : Activation des outils de génération.
- `MENU_LAYOUT` : Basculez entre 'side' (latéral) et 'top' (horizontal) instantanément.

*Conçu par des experts pour des experts. Optimisé pour la performance et la fiabilité.*
