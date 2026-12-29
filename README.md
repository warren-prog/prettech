# PrêtTech

Application Symfony de gestion du prêt de matériel de l'école (ordinateurs, caméras,
vidéoprojecteurs, kits réseau).

Projet individuel – Bachelor Dev 2026-2027.

## Prérequis

- PHP 8.4 minimum (extensions `pdo_mysql`, `intl`, `mbstring`, `openssl`)
- Composer
- Symfony CLI (facultatif, pour `symfony serve`)
- MySQL / MariaDB (XAMPP par exemple)
- Git

## Installation

```bash
git clone <url-du-depot> prettech
cd prettech
composer install
```

## Lancer le projet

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

| Nom              | URL          |
|------------------|--------------|
| `app_home`       | `/`          |
| `materiel_index` | `/materiels` |
| `materiel_show`  | `/materiels/{id}` |
