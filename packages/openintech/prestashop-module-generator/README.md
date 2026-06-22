# PrestaShop Module Generator

Package Laravel pour générer des modules PrestaShop complets avec interface web et commande CLI.

## Installation

```bash
composer require openintech/prestashop-module-generator
```

### Publier la configuration

```bash
php artisan vendor:publish --tag=prestashop-generator-config
```

### Publier les assets (interface web)

```bash
php artisan vendor:publish --tag=prestashop-generator-assets
```

## Usage

### Interface web

Par défaut, l'interface est accessible à `/prestashop-generator`. Configurable dans `config/prestashop-generator.php`.

### Commande Artisan

```bash
# Depuis un fichier JSON
php artisan prestashop:generate --config=module.json

# Mode interactif
php artisan prestashop:generate

# Avec options
php artisan prestashop:generate --name=mymodule --author=Douglace
```

### Usage programmatique

```php
use OpenInTech\PrestashopModuleGenerator\Facades\PrestashopGenerator;

// Depuis un array
$result = PrestashopGenerator::generateFromArray([
    'moduleName' => 'mymodule',
    'authorName' => 'Douglace',
    'entities' => [...],
    'adminControllers' => [...],
    'frontControllers' => [],
    'tables' => [],
    'hooks' => [...],
    'features' => [],
]);

// Depuis un fichier JSON
$result = PrestashopGenerator::generateFromJsonFile('/path/to/config.json');

// $result->zipPath  — chemin vers le ZIP généré
// $result->moduleName — nom du module
```

### Injection de dépendance

```php
use OpenInTech\PrestashopModuleGenerator\ModuleGenerator;

class MyController extends Controller
{
    public function generate(ModuleGenerator $generator)
    {
        $result = $generator->generateFromArray($data);
        return response()->download($result->zipPath);
    }
}
```

## Configuration

```php
// config/prestashop-generator.php
return [
    'output_path' => storage_path('prestashop-modules'),
    'stubs_path' => null, // null = stubs du package
    'default_version' => '1.7.7.8_9',
    'default_author' => 'Douglace',
    'cleanup_after_zip' => true,
    'temp_path' => storage_path('temp'),
    'routes' => [
        'enabled' => true,
        'prefix' => 'prestashop-generator',
        'middleware' => ['web'],
    ],
];
```

## Personnalisation des stubs

```bash
php artisan vendor:publish --tag=prestashop-generator-stubs
```

Les stubs seront copiés dans `resources/prestashop-stubs/`. Modifiez-les puis configurez le chemin :

```php
'stubs_path' => resource_path('prestashop-stubs'),
```

## Structure d'un module généré

```
mymodule/
├── mymodule.php          # Fichier principal du module
├── composer.json
├── README.md
├── config/               # Configuration Symfony DI
├── controllers/          # Front controllers
├── src/
│   ├── Command/          # CQRS Commands
│   ├── CommandHandler/   # CQRS Handlers
│   ├── Controller/       # Admin controllers
│   ├── Entity/           # Doctrine entities
│   ├── Form/             # Symfony forms
│   ├── Grid/             # PrestaShop grids
│   ├── Hook/             # Hook handlers
│   ├── Install/          # Installation/désinstallation
│   └── Repository/       # Repositories
└── views/                # Templates Twig et assets
```

## Versions PrestaShop supportées

- PrestaShop 1.7.7.8 — 1.7.7.9

## Licence

Distribué sous licence **MIT**. Voir le fichier [LICENSE](LICENSE) pour le texte complet.

Copyright (c) 2024-2026 OpenInTech
