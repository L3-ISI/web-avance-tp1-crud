# TP1 : CRUD des étudiants en PHP natif

Gestion d'une table `etudiants` (lister, ajouter, modifier, supprimer) en PHP sans framework,
avec PDO et PostgreSQL. C'est la base qu'on retrouvera ensuite dans Laravel
(routes, contrôleurs, vues Blade, validation, Eloquent).

## Prérequis

- PHP 8 avec l'extension `pdo_pgsql`
- PostgreSQL : conteneur Docker `dev-postgres` (voir `~/DevEnv/databases/LISEZ-MOI.md`)
- `curl` (seulement pour le script de test)

## Installation

1. **Démarrer PostgreSQL**
   ```bash
   cd ~/DevEnv/databases
   docker compose up -d postgres
   ```

2. **Créer la base et la table** (une seule fois). Depuis le dossier du TP :
   ```bash
   docker exec dev-postgres createdb -U dev smart_university
   docker exec -i dev-postgres psql -U dev -d smart_university < schema.sql
   ```

3. **Configurer la connexion** : copier le modèle, puis remplir `DB_PASSWORD`
   (valeur de `POSTGRES_PASSWORD` dans `~/DevEnv/databases/.env`), sans guillemets.
   ```bash
   cp .env.example .env
   ```
   Le fichier `.env` est ignoré par Git : il ne doit jamais être commité.

## Lancer l'application

Depuis le dossier du TP :
```bash
php -S localhost:8000
```
Puis ouvrir http://localhost:8000.

## Tester

```bash
bash tests/test_crud.sh
```
Le script crée une base de test séparée (`smart_university_test`), lance le serveur
PHP intégré sur le port 8765 avec cette base, envoie les formulaires avec `curl` et vérifie
le résultat : création, validation, doublons, XSS, recherche, modification, suppression.
La base de test est supprimée à la fin : la vraie base et ses données ne sont jamais touchées.

Code de sortie : 0 si tout passe, 1 sinon.

## Structure

| Fichier | Rôle |
|---|---|
| `schema.sql` | Création de la table `etudiants` |
| `.env.example` | Modèle de configuration (à copier en `.env`) |
| `db.php` | Connexion PDO, identifiants lus dans `.env` (`DB_NAME` peut être remplacé par une variable d'environnement) |
| `validation.php` | Lecture et validation des champs, messages de doublons |
| `index.php` | **R** : liste des étudiants, recherche par nom, liens Modifier / Supprimer |
| `create.php` | **C** : ajout d'un étudiant |
| `edit.php` | **U** : modification d'un étudiant |
| `delete.php` | **D** : suppression (POST uniquement) |
| `_form.php` | Formulaire partagé par `create.php` et `edit.php` |
| `style.css` | Feuille de style commune, liée par toutes les pages |
| `tests/test_crud.sh` | Test de bout en bout |

## Notions mises en œuvre

- **Requêtes préparées** (`prepare` / `execute`) : protection contre l'injection SQL.
- **`htmlspecialchars`** à chaque affichage : protection contre le XSS.
- **Post-Redirect-Get** : après un POST réussi, redirection vers la liste
  (un F5 ne renvoie pas le formulaire).
- **Validation côté serveur** : les attributs HTML (`required`, `maxlength`…) se contournent,
  seul le contrôle en PHP compte. Les doublons sont détectés par les contraintes `UNIQUE`
  de PostgreSQL (code d'erreur `23505`).
- **Recherche en GET avec `ILIKE`** : la recherche est dans l'URL ; requête préparée et jokers
  `%` et `_` échappés (`addcslashes`).
- **Suppression en POST** : une simple URL en GET ne doit jamais pouvoir supprimer une donnée.
- **Configuration hors du code** : identifiants dans `.env`, non commité.
- **CSS séparé du HTML** : une seule feuille `style.css` et des classes (`btn`, `erreurs`…),
  aucun style écrit dans les balises.
