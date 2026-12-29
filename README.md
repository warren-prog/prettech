# PrêtTech

Application Symfony de gestion du prêt de matériel de l'école (ordinateurs portables,
caméras, vidéoprojecteurs, kits réseau) : parc de matériel, emprunteurs, emprunts,
retours et retards.

Projet individuel – Bachelor Dev 2026-2027.

## Technologies

- Symfony 8 (PHP 8.4 minimum)
- Doctrine ORM + migrations
- MySQL / MariaDB
- Twig + Bootstrap 5 (CDN)

## Prérequis

- PHP 8.4 ou plus, avec les extensions `pdo_mysql`, `intl`, `mbstring`, `openssl`
- Composer
- MySQL ou MariaDB (XAMPP par exemple)
- Git
- Symfony CLI (facultatif)

## Installation

```bash
git clone <url-du-depot> prettech
cd prettech
composer install
```

### Base de données

Créer un fichier `.env.local` à la racine (il n'est **jamais** versionné) avec ses
identifiants MySQL :

```dotenv
DATABASE_URL="mysql://root:@127.0.0.1:3306/prettech?serverVersion=10.11.20-MariaDB&charset=utf8mb4"
```

Créer la base, puis la construire **uniquement avec les migrations** :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

Les migrations se trouvent dans `src/Migrations/`.

### Jeu de données de démonstration

```bash
mysql -u root prettech < data/demo.sql
```

Le script vide les tables puis insère 5 catégories, 12 matériels, 6 emprunteurs et
9 emprunts (dont 2 en retard). Les dates sont calculées à partir du jour courant.

### Lancer le serveur

```bash
symfony serve
# ou, sans la CLI Symfony :
php -S 127.0.0.1:8000 -t public
```

Puis ouvrir http://127.0.0.1:8000

## Routes

```bash
php bin/console debug:router
```

| Nom                | Méthode   | URL                          | Rôle                                  |
|--------------------|-----------|------------------------------|---------------------------------------|
| `app_home`         | GET       | `/`                          | Accueil + nombre de matériels par catégorie |
| `materiel_index`   | GET       | `/materiels`                 | Liste + filtres (catégorie, état, mot-clé) |
| `materiel_new`     | GET, POST | `/materiels/nouveau`         | Ajouter un matériel                   |
| `materiel_show`    | GET       | `/materiels/{id}`            | Fiche + historique des emprunts       |
| `materiel_edit`    | GET, POST | `/materiels/{id}/modifier`   | Modifier un matériel                  |
| `materiel_delete`  | POST      | `/materiels/{id}/supprimer`  | Supprimer (CSRF)                      |
| `categorie_index`  | GET       | `/categories`                | Liste des catégories                  |
| `categorie_new`    | GET, POST | `/categories/nouvelle`       | Créer une catégorie                   |
| `emprunteur_index` | GET       | `/emprunteurs`               | Liste des emprunteurs                 |
| `emprunteur_new`   | GET, POST | `/emprunteurs/nouveau`       | Créer un emprunteur                   |
| `emprunt_index`    | GET       | `/emprunts`                  | Emprunts en cours et derniers retours |
| `emprunt_new`      | GET, POST | `/emprunts/nouveau`          | Enregistrer un emprunt                |
| `emprunt_retour`   | POST      | `/emprunts/{id}/retour`      | Déclarer le retour (CSRF)             |
| `emprunt_retards`  | GET       | `/emprunts/retards`          | Emprunts non rendus et en retard      |

## Modèle de données

```
Categorie 1 ──── * Materiel 1 ──── * Emprunt * ──── 1 Emprunteur
```

- `Materiel.categorie` : `ManyToOne` (côté propriétaire) / `Categorie.materiels` : `OneToMany`
- `Emprunt.materiel` : `ManyToOne` / `Materiel.emprunts` : `OneToMany`
- `Emprunt.emprunteur` : `ManyToOne` / `Emprunteur.emprunts` : `OneToMany`

## Règles métier

| Règle | Où elle est codée |
|-------|-------------------|
| Un matériel emprunté et non rendu ne peut pas être emprunté à nouveau | `EmpruntController::verifierDisponibilite()` + `Materiel::isEmprunte()` |
| Un matériel en réparation ou hors service ne peut pas être emprunté | `EmpruntController::verifierDisponibilite()` |
| La date de retour prévue est postérieure à la date d'emprunt | `#[Assert\GreaterThan(propertyPath: 'dateEmprunt')]` dans `Emprunt` |
| Un matériel qui a des emprunts ne peut pas être supprimé (message flash) | `MaterielController::delete()` |

Les filtres et la page des retards sont écrits dans les Repository avec le QueryBuilder
et `setParameter()` : `MaterielRepository::findByFiltres()`,
`EmpruntRepository::findEnRetard()`, `CategorieRepository::countMaterielsParCategorie()`.

## Jalons (tags Git)

| Tag       | Contenu |
|-----------|---------|
| `jalon-1` | Projet, routes `app_home` et `materiel_index`, README |
| `jalon-2` | Gabarit Bootstrap, liste et fiche depuis un tableau fictif, badges d'état |
| `jalon-3` | Entités `Categorie` et `Materiel`, migrations, contraintes `Assert` |
| `jalon-4` | `Emprunteur` et `Emprunt`, filtres combinables, retards, nombre par catégorie |
| `jalon-5` | CRUD, formulaires, CSRF, messages flash, règles métier |
