# PrestaShop Module Generator

> Générez des modules PrestaShop complets (entités, contrôleurs admin/front, CQRS, grids, formulaires, hooks…) via une interface web ou en ligne de commande.

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4.svg)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20.svg)](https://laravel.com)
[![React](https://img.shields.io/badge/React-19-61DAFB.svg)](https://react.dev)

Application web **Laravel 12 + React 19 / Inertia** qui scaffolde des modules
PrestaShop prêts à l'emploi à partir d'une définition saisie dans un formulaire
ou dans un fichier JSON. Le cœur de génération est isolé dans le package
réutilisable [`openintech/prestashop-module-generator`](packages/openintech/prestashop-module-generator).

## ✨ Fonctionnalités

- **Interface web** : construction visuelle d'un module (entités multilangues,
  champs typés, contrôleurs admin/front, tables, hooks).
- **CLI Artisan** : génération depuis un fichier JSON ou en mode interactif.
- **Usage programmatique** : façade et service injectable pour générer un module
  depuis votre propre code.
- **Sortie** : un module PrestaShop packagé en `.zip`, structuré en DDD/CQRS
  (Command / CommandHandler / Entity / Repository / Form / Grid / Hook…).

## 📦 Prérequis

- PHP **8.2+** avec les extensions Laravel usuelles
- Composer
- Node.js **22+** et npm
- (Optionnel) Docker + Docker Compose pour l'environnement conteneurisé

## 🚀 Installation (locale, sans Docker)

```bash
git clone https://github.com/douglace/ps-module-generator-online.git
cd ps-module-generator-online

composer install
npm install

cp .env.example .env
php artisan key:generate

# Base SQLite par défaut
touch database/database.sqlite
php artisan migrate

npm run build      # ou `npm run dev` en développement
php artisan serve
```

L'interface est alors disponible sur `http://localhost:8000/prestashop-generator`
(préfixe configurable, voir [configuration](#-configuration)).

### Avec Docker

Le projet fournit `docker-compose.yml` + `docker-compose.traefik.yml` et un
`Makefile`. La stack (services `app`, `nginx`, `vite`, `queue`) est prévue pour
fonctionner derrière un reverse proxy **Traefik** local :

```bash
make up      # build + démarre la stack (https://ps-generator.local)
make logs    # suit les logs
make shell   # shell dans le conteneur PHP
make stop    # arrête les conteneurs
```

> Le `Makefile` référence un Traefik et un réseau externes (`$HOME/docker/traefik`).
> Adaptez ces chemins à votre poste, ou utilisez l'installation locale ci-dessus.

## 🛠️ Usage

### Interface web

Rendez-vous sur `/prestashop-generator`, décrivez votre module (nom, auteur,
entités, contrôleurs, hooks…) puis téléchargez le `.zip` généré.

### Ligne de commande

```bash
# Depuis un fichier JSON
php artisan prestashop:generate --config=module.json

# Mode interactif
php artisan prestashop:generate

# Avec options
php artisan prestashop:generate --name=mymodule --author=Douglace
```

### Programmatique

```php
use OpenInTech\PrestashopModuleGenerator\Facades\PrestashopGenerator;

$result = PrestashopGenerator::generateFromArray([
    'moduleName' => 'mymodule',
    'authorName' => 'Douglace',
    'entities' => [/* ... */],
    'adminControllers' => [/* ... */],
    'hooks' => [/* ... */],
]);

// $result->zipPath — chemin du ZIP généré
```

Documentation détaillée du package : [packages/openintech/prestashop-module-generator/README.md](packages/openintech/prestashop-module-generator/README.md).

## ⚙️ Configuration

Les options de génération (chemin de sortie, version cible, préfixe de route…)
sont définies dans `config/prestashop-generator.php`. Le préfixe d'URL de
l'interface est `prestashop-generator` par défaut.

## 🧱 Compatibilité PrestaShop

Les modules générés ciblent **PrestaShop 1.7.8 → 9.x** (structure Symfony,
DDD/CQRS). Voir [`docs/`](docs) et les specs `feature-v1.md` / `feature-v2.md`.

## 🧪 Tests

```bash
php artisan test            # suite Pest de l'application
composer test
```

## 🤝 Contribuer

Les contributions sont les bienvenues ! Lisez le guide
[CONTRIBUTING.md](CONTRIBUTING.md) avant d'ouvrir une issue ou une Pull Request.
Merci de respecter notre [Code de conduite](CODE_OF_CONDUCT.md).

> Modèle de maintenance : les Pull Requests se font **vers la branche `develop`**.
> Le merge vers `main` et le déploiement sont assurés exclusivement par le
> mainteneur du projet.

## 🗺️ Roadmap

Voir [docs/ROADMAP.md](docs/ROADMAP.md) et [CHANGELOG.md](CHANGELOG.md).

## 🔒 Sécurité

Pour signaler une vulnérabilité, suivez la procédure décrite dans
[SECURITY.md](SECURITY.md) (signalement privé, jamais via une issue publique).

## 📄 Licence

Distribué sous licence **MIT**. Voir [LICENSE](LICENSE).

Copyright (c) 2024-2026 OpenInTech
