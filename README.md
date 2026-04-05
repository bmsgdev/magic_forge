# Magic Forge MVC - Framework PHP Professionnel

Magic Forge MVC est un framework PHP moderne, robuste et ultra-rapide conçu pour la création instantanée d'applications CRUD. Il combine la clarté du modèle MVC avec une automatisation avancée de la base de données et de l'authentification.

## Démarrage Rapide

Le framework est conçu pour générer des projets vierges et isolés. **Ne travaillez jamais directement dans ce dossier de base.**

1. **Création d'un projet** : Initiez un nouvel espace de travail :
   ```bash
   php forge make:project
   ```
   *Le script vous demandera l'emplacement cible et créera automatiquement la base de données.*

2. **Accès au projet** : Déplacez-vous dans votre nouveau dossier et lancez le serveur :
   ```bash
   cd chemin/vers/mon-projet
   php -S localhost:8000 server.php
   ```

---

## Architecture Système

*   **app/core/** : Moteur central (Routeur, Contrôleur de base, Sessions sécurisées).
*   **app/controllers/** : Logique métier des modules générés.
*   **app/views/** : Interfaces utilisateur (Bootstrap 5 natif, 100% local).
*   **app/helpers/** : Bibliothèque de fonctions (Auth, CRUD, UI Helpers).
*   **public/** : Point d'entrée et assets statiques (CSS, JS, Fonts).

---

## Le Magic Forge (Administration & Génération)

### Interface Web (Dashboard Admin)
Accédez à **/forge** pour piloter votre projet :
*   **Gestion de Table** : Créez, modifiez (ALTER), videz (TRUNCATE) ou supprimez (DROP) des tables.
*   **Relations Avancées** : Configurez des clés étrangères avec concaténation multi-colonnes (ex: afficher "Nom Prénom") persistée via les commentaires SQL.
*   **Générateur MVC** : Créez le code complet pour n'importe quelle table SQL avec réorganisation des colonnes par Drag & Drop.
*   **Console SQL** : Exécutez des requêtes directement depuis le navigateur.

### Console CLI (Terminal)
*   **php forge make:project** : Initialise un nouveau projet dans un dossier cible avec création automatique de la base de données.
*   **php forge make:crud** : Génère une table et son module complet en ligne de commande.

---

## Authentification Dynamique

Le système d'authentification est totalement configurable dans `config/config.php` :
*   **AUTH_REQUIRED** : Verrouille l'accès aux modules applicatifs si activé.
*   **AUTH_TABLE** / **AUTH_EMAIL_COL** / **AUTH_PASS_COL** : Définissez votre propre table d'utilisateurs et vos propres colonnes de connexion.
*   **Inscription Dynamique** : Le formulaire d'inscription détecte automatiquement les champs ajoutés manuellement en vue pour les enregistrer en base s'ils existent dans la table.
*   **Navigation Intelligente** : La barre latérale (Sidebar) et le menu supérieur s'adaptent automatiquement selon que l'utilisateur est connecté ou non.

---

## Arsenal des Helpers

### UI Helpers
*   **renderTable()** : Génération de tableaux de données avec détection de types (Images, Prix, Badges, Relations).
*   **renderInput()** / **renderSelect()** : Création rapide de champs de formulaire.
*   **Pagination automatique** : Intégrée pour tous les listages.

### Database Helpers
*   **findAll()** / **findById()** / **findOneWhere()**
*   **create()** / **update()** / **delete()**
*   **uploadFile()** : Gestion sécurisée des téléchargements d'images et documents.

---

## Documentation
Une documentation technique avec tous les snippets de code est intégrée et accessible via **/docs**.

*Conçu pour la performance, la flexibilité et le développement rapide.*
