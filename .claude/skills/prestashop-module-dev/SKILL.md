---
name: prestashop-module-dev
description: PrestaShop 8+ module development conventions — CQRS, Symfony services, hooks, entities, grids, forms, and module generation patterns
version: 1.0.0
metadata:
  filePattern:
    - "prestashop-stubs/**/*"
    - "**/Prestashop/**/*.php"
    - "**/prestashop/**/*.php"
    - "packages/openintech/prestashop-module-generator/**/*"
    - "storage/modules/**/*"
  bashPattern:
    - "prestashop"
    - "ps_module"
---

# PrestaShop 8+ Module Development Skill

Expert guidance for developing PrestaShop 8+ modules following official conventions: CQRS architecture, Symfony service container, grid/form framework, hook system, and entity patterns.

---

## Module File Structure

```
{modulename}/
├── {modulename}.php              # Main module class (install/uninstall/hooks)
├── composer.json
├── config/
│   ├── routes.yml               # Symfony routing
│   ├── admin/services.yml       # Admin service container
│   ├── front/services.yml       # Front service container
│   └── routes/{entity}.yml      # Per-entity routes
├── src/
│   ├── Entity/
│   │   ├── {Entity}.php         # Doctrine entity
│   │   └── {Entity}Lang.php     # Multilang entity (if multilang)
│   ├── Command/                 # CQRS commands
│   │   ├── Add{Entity}Command.php
│   │   ├── Edit{Entity}Command.php
│   │   ├── Delete{Entity}Command.php
│   │   ├── BulkDelete{Entity}Command.php
│   │   ├── Toggle{Entity}Command.php          # if entity has 'active' field
│   │   ├── BulkEnable{Entity}Command.php      # if entity has 'active' field
│   │   ├── BulkDisable{Entity}Command.php     # if entity has 'active' field
│   │   └── Update{Entity}PositionCommand.php  # if entity has 'position' field
│   ├── CommandHandler/          # CQRS command handlers (interface + impl)
│   ├── Query/                   # CQRS queries
│   ├── QueryHandler/            # CQRS query handlers
│   ├── Repository/
│   │   └── {Entity}Repository.php
│   ├── Controller/
│   │   ├── Admin{Entity}Controller.php
│   │   └── Front{Controller}.php
│   ├── Form/
│   │   ├── Type/{Entity}FormType.php
│   │   ├── Provider/{Entity}FormDataProvider.php
│   │   ├── Data/{Entity}FormData.php
│   │   ├── DataHandler/{Entity}FormDataHandler.php
│   │   └── Modifier/ProductFormModifier.php   # if product features
│   ├── Grid/
│   │   ├── Definition/DefinitionFactory.php
│   │   ├── Data/Factory/GridDataFactory.php
│   │   ├── Filters/{Entity}Filters.php
│   │   └── Query/QueryBuilder.php
│   ├── Hook/
│   │   ├── HookDispatcher.php   # Central hook router
│   │   ├── AbstractHook.php     # Base hook class
│   │   └── {HookName}.php      # Individual hook handlers
│   ├── Install/
│   │   ├── Installer.php        # Install/uninstall logic
│   │   └── Database.php         # Schema creation
│   ├── Exception/               # Domain exceptions
│   └── ValueObject/
│       └── {Entity}Id.php       # Entity identifier VO
├── views/
│   └── templates/
│       ├── admin/               # Twig admin templates
│       └── front/               # Twig front templates
└── sql/
    └── install.sql
```

---

## Naming Conventions

| Element | Format | Example | Rule |
|---------|--------|---------|------|
| Module name | lowercase | `mymodule` | `^[a-z][a-z0-9_]*$` |
| Entity name | PascalCase | `ProductReview` | `^[A-Z][a-zA-Z0-9]*$` |
| Field name | camelCase | `productName` | `^[a-zA-Z_][a-zA-Z0-9_]*$` |
| DB table | snake_case | `{prefix}{module}_{entity}` | prefixed with `_DB_PREFIX_` |
| Hook name | PascalCase + prefix | `displayMyHook`, `actionMyHook` | `^(display|action)[A-Z]...` |
| Class name | PascalCase | `ProductCommand` | PSR-4 |
| Translation domain | dotted | `Modules.{ModuleName}.Admin` | PrestaShop convention |

---

## CQRS Pattern

### Commands
Immutable request objects representing write actions:
```php
// src/Command/AddEntityCommand.php
class AddEntityCommand {
    private string $name;
    private bool $active;
    // Constructor sets all properties, only getters exposed
}
```

### Command Handlers
Process commands via the Tactician command bus:
```php
// src/CommandHandler/AddEntityCommandHandler.php
class AddEntityCommandHandler implements AddEntityCommandHandlerInterface {
    public function handle(AddEntityCommand $command): bool {
        // Persist entity, return success
    }
}
```

### Service registration (command bus tags)
```yaml
# config/admin/services.yml
{module}.command_handler.add_{entity}:
    class: 'Author\Module\CommandHandler\AddEntityCommandHandler'
    tags:
      - { name: tactician.handler, command: 'Author\Module\Command\AddEntityCommand' }
```

### Conditional commands
| Command | Generated when |
|---------|---------------|
| Toggle | Entity has `active` field |
| BulkEnable/Disable | Entity has `active` field |
| UpdatePosition | Entity has `position` field |
| DeleteImage | Entity has `hasMainImage: true` |

---

## Symfony Service Configuration

### Admin services pattern
```yaml
services:
  # Form type
  {module}.form.type.{entity}:
    class: 'Author\Module\Form\Type\EntityFormType'
    parent: 'form.type.translatable.aware'
    public: true
    tags: [{ name: form.type }]

  # Repository
  {module}.repository.{entity}:
    class: 'Author\Module\Repository\EntityRepository'
    factory: ['@doctrine.orm.default_entity_manager', 'getRepository']
    arguments: ['Author\Module\Entity\Entity']

  # Grid definition
  {module}.grid.definition.factory.{entity}:
    class: 'Author\Module\Grid\Definition\DefinitionFactory'
    arguments: ['@request_stack', '@translator', '@router']

  # Grid data
  {module}.grid.data.factory.{entity}:
    class: 'Author\Module\Grid\Data\Factory\GridDataFactory'
    arguments: ['@{module}.repository.{entity}', '@translator']

  # Configuration form (if config controller)
  {module}.form.data_provider:
    class: 'Author\Module\Form\Provider\FormDataProvider'
  {module}.form.data_handler:
    class: 'PrestaShop\PrestaShop\Core\Form\Handler'
    arguments:
      - '@form.factory'
      - '@prestashop.core.hook.dispatcher'
      - '@{module}.form.data_provider'
```

### Routing pattern
```yaml
# config/routes/{entity}.yml
{module}_{entity}_index:
    path: /{module}/{entity}/
    methods: [GET]
    defaults: { _controller: 'Author\Module\Controller\AdminEntityController::indexAction' }

{module}_{entity}_create:
    path: /{module}/{entity}/create
    methods: [GET, POST]
    defaults: { _controller: 'Author\Module\Controller\AdminEntityController::createAction' }

{module}_{entity}_edit:
    path: /{module}/{entity}/{id}/edit
    methods: [GET, POST]
    requirements: { id: '\d+' }
    defaults: { _controller: 'Author\Module\Controller\AdminEntityController::editAction' }
```

---

## Hook System

### HookDispatcher (central router)
```php
class HookDispatcher {
    private array $hooks = [];

    public function dispatch(string $hookName, array $params): string {
        if (isset($this->hooks[$hookName])) {
            return $this->hooks[$hookName]->execute($params);
        }
        return '';
    }
}
```

### Hook types
- **Display hooks**: `displayProductPage`, `displayAdminProductsExtra`, `displayHeader`, `displayFooter`
- **Action hooks**: `actionProductUpdate`, `actionAdminProductEdit`, `actionObjectUpdate`
- **Custom hooks**: Must follow `^(display|action)[A-Z][a-zA-Z0-9]*$`

### Hook registration in install
```php
// In Installer.php
public function install(): bool {
    return parent::install()
        && $this->registerHook('displayHeader')
        && $this->registerHook('displayProductPage')
        && $this->registerHook('actionProductUpdate');
}
```

---

## Entity and Database

### Entity definition
```php
#[ORM\Entity(repositoryClass: EntityRepository::class)]
#[ORM\Table(name: '{prefix}{module}_{entity}')]
class Entity {
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(type: 'boolean')]
    private bool $active = true;

    #[ORM\Column(type: 'datetime')]
    private \DateTime $dateAdd;

    #[ORM\Column(type: 'datetime')]
    private \DateTime $dateUpd;
}
```

### Multilang tables
- Main table: `{prefix}{module}_{entity}` (non-translatable fields)
- Lang table: `{prefix}{module}_{entity}_lang` (translatable fields + `id_lang`)
- Multistore: adds `id_shop` column

### Field type mapping
| Type | PHP | DB | Form input |
|------|-----|-----|-----------|
| string | string | VARCHAR(255) | TextType |
| text | string | TEXT | TextareaType |
| html | string | TEXT | FormattedTextareaType |
| integer | int | INT(11) | NumberType |
| decimal | float | DECIMAL(10,2) | MoneyType |
| boolean | bool | TINYINT(1) | SwitchType |
| date | DateTime | DATETIME | DatePickerType |
| enum | string | ENUM(...) | ChoiceType |
| image | string | VARCHAR(255) | FileType |

---

## Admin Controller Actions

Standard controller provides:
- `indexAction()` — List with PrestaShop grid
- `createAction()` — Create form
- `editAction($id)` — Edit form
- `deleteAction($id)` — Delete single entity
- `bulkDeleteAction()` — Bulk delete
- `bulkStatusEnableAction()` — Bulk enable (if `active` field)
- `bulkStatusDisableAction()` — Bulk disable (if `active` field)
- `toggleAction($id)` — Toggle status via AJAX (if `active` field)
- `updatePositionsAction()` — Drag-and-drop reorder (if `position` field)
- `deleteImageAction($id)` — Remove image (if `hasMainImage`)
- `exportAction()` — CSV export

---

## Grid System

### Definition factory
Defines columns, bulk actions, and row actions:
```php
class DefinitionFactory implements GridDefinitionFactoryInterface {
    public function getDefinition(): GridDefinition {
        return (new GridDefinition())
            ->setName('entity')
            ->setColumns([
                (new DataColumn('id'))->setName('ID'),
                (new DataColumn('name'))->setName('Name'),
                (new ToggleColumn('active'))->setName('Status'),  // if active
                (new PositionColumn('position'))->setName('Position'),  // if position
                (new ImageColumn('image'))->setName('Image'),  // if hasMainImage
            ])
            ->setBulkActions([...])
            ->setGridActions([...]);
    }
}
```

---

## Product Feature Enhancement

When `pageType = 'product'`, generates:
- `CustomProductEntity` + `CustomProductRepository`
- `ProductFormModifier` — injects custom tab into product form
- `CustomProductTabType` — form fields for the tab
- `CustomProductHook` — frontend display
- DB: `{prefix}custom_product_{module}` + lang table
- Hooks: `displayAdminProductsExtra`, `actionProductUpdate`

---

## Module Generation Flow (this project)

1. User configures module via React form (Zustand store + Zod validation)
2. POST to `PrestashopModuleRequest` controller
3. `Query` class builds module config from request
4. `Builder` orchestrates generation using version-specific `Scaffold`
5. Scaffold loads stub templates, applies replacements + conditions
6. Files written to `storage/modules/{modulename}/`
7. ZIP packaged for download

### Stub template system
- 108 stub files in `stubs/1.7.7.8_9/`
- Laravel Stub package for placeholder replacement
- Conditional blocks for optional features
- Placeholders: `{moduleName}`, `{ModuleName}`, `{EntityName}`, `{authorName}`, etc.

---

## Key Integration Points

- **Symfony Container**: Services in YAML, autowiring
- **Database Prefix**: All tables use `_DB_PREFIX_`
- **Multistore Context**: `Context::getContext()` for shop/language
- **Translation**: `Modules.{ModuleName}.Admin` domain
- **Admin Tabs**: Hierarchical tab system with parent class refs
- **Command Bus**: Tactician (symfony service tags)
- **Doctrine ORM**: Entity manager for persistence
