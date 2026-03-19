# PrestaShop Module Generator — Version Selector, API Platform & Module Metadata

**Date:** 2026-03-19
**Status:** Approved

---

## Overview

Add a PrestaShop version selector (PS 8 / PS 9) to the module generator, with version-specific code generation. Add API Platform resource generation for PS 9. Add displayName and description fields to module metadata.

**Version label note:** The "PS 8" label covers PrestaShop 1.7.7+ through 8.x as a compatibility range. The existing `V1778_9` scaffold targets this range. "PS 9" targets PrestaShop 9.0+ with Symfony 6.4.

---

## 1. Module Metadata Fields

### New fields in Basic Info tab

| Field | Type | Validation | Required |
|-------|------|-----------|----------|
| `displayName` | text input | min 3 chars | yes |
| `description` | textarea | min 10 chars | yes |
| `prestashopVersion` | select | `"8"` or `"9"` | yes, default `"9"` |

### Backend validation rules

```php
'displayName' => 'required|string|min:3|max:255',
'description' => 'required|string|min:10|max:1000',
'prestashopVersion' => 'required|string|in:8,9',
```

### Integration with existing `$version` property

The existing `ModuleConfig::$version` property (currently mapped from `$data['version']`) will be **replaced** by `$data['prestashopVersion']`. Migration:
- `$this->version = $data['prestashopVersion'] ?? $config['default_version'] ?? '9';`
- The `getVersion()` method returns `"8"` or `"9"` (matching stub directory names and scaffold registry keys)
- The `$this->stubPath` calculation uses the new version values: `$stubsPath . '/' . $this->version . '/'`
- The old `$data['version']` key is no longer accepted

### Stub replacement variables

New variables added to `ModuleConfig::toArray()`:
- `displayName` — raw display name text
- `description` — raw description text

`prestashopVersion` is NOT added to `toArray()` — it drives scaffold selection only, not stub replacement.

### Generated code impact

```php
// In {modulename}.php constructor
$this->displayName = $this->trans('{displayName}', [], 'Modules.{ModuleName}.Admin');
$this->description = $this->trans('{description}', [], 'Modules.{ModuleName}.Admin');
```

---

## 2. Version Selector

### Frontend

- Select field in `basic-info-tab.tsx` with options: `"8"` (PrestaShop 8.x) and `"9"` (PrestaShop 9.x)
- Default value: `"9"`
- Stored in form state as `prestashopVersion`
- Conditionally shows/hides API Platform options per entity (visible only when PS 9)
- `module-form.tsx` passes `form.watch("prestashopVersion")` as prop to `entities-tab.tsx`

### Version switch behavior

When user switches from PS 9 to PS 8:
- API Platform fields (`exposeApi`, `apiGet`, `apiCreate`, `apiUpdate`, `apiDelete`) are **retained in form state but hidden**
- They are **ignored at generation time** (backend strips API fields when `prestashopVersion !== "9"`)
- No confirmation dialog needed — the fields simply become invisible and inactive

### Backend

- `ModuleConfig` receives `prestashopVersion` from request data, replacing the old `version` field
- `ScaffoldRegistry` reads from config (no code change needed in the class itself)
- Config file updated:
  ```php
  'scaffolds' => [
      '8' => \OpenInTech\PrestashopModuleGenerator\Scaffold\V8\Main::class,
      '9' => \OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Main::class,
  ],
  'default_version' => '9',
  ```

### Saved config migration

Existing saved configs in localStorage (from Zustand) that lack `displayName`, `description`, or `prestashopVersion` will get default values from the Zod schema defaults when loaded. No explicit migration code needed.

---

## 3. PS 9 Scaffold — Architectural Differences

### What changes between PS 8 and PS 9 scaffolds

| Component | PS 8 | PS 9 |
|-----------|------|------|
| Admin Controllers | `extends FrameworkBundleAdminController` | `extends PrestaShopAdminController` + `#[AdminSecurity]` |
| CQRS Handlers | YAML tags `tactician.handler` | `#[AsCommandHandler]` / `#[AsQueryHandler]` attributes |
| Services YAML | Explicit service declarations | Autowiring-first + PSR-4 resource discovery |
| Context access | `Context::getContext()` singleton | Injectable services: `EmployeeContext`, `ShopContext`, `LanguageContext` |
| Composer namespace | `{AuthorName}\{ModuleName}\` | `{AuthorName}\Module\{ModuleName}\` convention |
| PHP version | PHP 7.2-8.1 | PHP 8.1-8.4 |
| Symfony | 4.4 | 6.4 |

### What stays the same

- Module file structure
- Doctrine entities and repositories
- Grid system (DefinitionFactory, GridDataFactory, QueryBuilder, Filters)
- Form types, data providers, data handlers
- Twig admin templates
- Hook dispatcher pattern
- Installer / Database schema creation
- Front controllers
- Value objects, exceptions

### Stub organization

```
stubs/
├── 8/                    # PS 8 stubs (current 1.7.7.8_9 stubs, adapted)
│   ├── modulename.stub
│   ├── composer.stub
│   ├── config/
│   ├── src/
│   └── views/
└── 9/                    # PS 9 stubs (new)
    ├── modulename.stub   # Updated: displayName, description, PS 9 min version
    ├── composer.stub      # Updated: PSR-4 namespace convention, PHP 8.1+
    ├── config/
    │   ├── services.stub  # Updated: autowiring defaults, PSR-4 resource discovery
    │   └── ...
    ├── src/
    │   ├── Controller/Admin*.stub  # Updated: PrestaShopAdminController, #[AdminSecurity]
    │   ├── CommandHandler/*.stub   # Updated: #[AsCommandHandler] attributes
    │   ├── QueryHandler/*.stub     # Updated: #[AsQueryHandler] attributes
    │   ├── ApiPlatform/            # New: API resource classes
    │   └── ...
    └── views/                      # Same as PS 8
```

Stubs that are identical between PS 8 and PS 9 will be duplicated (not shared) to keep each version self-contained and independently maintainable.

### Shared interfaces

`ModuleSubInterface` and `ModuleTrait` are **extracted to `Scaffold/` root level** (shared between V8 and V9) since they are identical across versions:

```
Scaffold/
├── ModuleSubInterface.php   # Shared interface (extracted from V1778_9)
├── ModuleTrait.php          # Shared trait (extracted from V1778_9)
├── V8/
│   ├── Main.php             # PS 8 orchestrator (adapted from V1778_9/Main.php)
│   └── Module/              # PS 8 sub-scaffolds (moved from V1778_9/Module/)
└── V9/
    ├── Main.php             # PS 9 orchestrator (adds ApiPlatform scaffolds)
    └── Module/              # PS 9 sub-scaffolds (modified from V8)
        ├── Src/
        │   ├── AdminController.php     # Modified for PrestaShopAdminController
        │   ├── CommandHandler.php       # Modified for #[AsCommandHandler]
        │   ├── ApiResource.php          # New: API Platform resource scaffold
        │   ├── GetEntityForEditing.php  # New: CQRS query for API read
        │   ├── GetEntityForEditingHandler.php  # New: handler
        │   └── ... (rest follows V8 pattern)
        └── Config/
            └── AdminServices.php        # Modified for autowiring
```

---

## 4. API Platform (PS 9 Only)

### Frontend UI

In the Entities tab, when `prestashopVersion === "9"`:
- Toggle per entity: **"Exposer via API Platform"** (`exposeApi: boolean`, default `false`)
- When enabled, checkboxes for operations:
  - `apiGet` (default `true`)
  - `apiCreate` (default `true`)
  - `apiUpdate` (default `true`)
  - `apiDelete` (default `true`)

When `prestashopVersion === "8"`, these fields are hidden and not validated.

### Schema additions

```typescript
// In entity schema (conditional on prestashopVersion)
exposeApi: z.boolean().optional().default(false),
apiGet: z.boolean().optional().default(true),
apiCreate: z.boolean().optional().default(true),
apiUpdate: z.boolean().optional().default(true),
apiDelete: z.boolean().optional().default(true),
```

### Backend validation

```php
// In ModuleConfig validation rules — array syntax to avoid pipe ambiguity
'entities.*.exposeApi' => ['sometimes', 'boolean'],
'entities.*.apiGet' => ['required_if:entities.*.exposeApi,true', 'boolean'],
'entities.*.apiCreate' => ['required_if:entities.*.exposeApi,true', 'boolean'],
'entities.*.apiUpdate' => ['required_if:entities.*.exposeApi,true', 'boolean'],
'entities.*.apiDelete' => ['required_if:entities.*.exposeApi,true', 'boolean'],
```

API fields are **stripped/ignored** when `prestashopVersion === "8"` in `ModuleConfig` constructor.

### Generated files (per entity with exposeApi=true)

**`src/ApiPlatform/Resources/{Entity}.php`**

The namespace follows the PS 9 module convention:
```php
<?php
declare(strict_types=1);

namespace {AuthorName}\Module\{ModuleName}\ApiPlatform\Resources;

use ApiPlatform\Metadata\ApiResource;
use PrestaShop\PrestaShop\Core\Domain\ApiPlatform\CQRSGet;
use PrestaShop\PrestaShop\Core\Domain\ApiPlatform\CQRSCreate;
use PrestaShop\PrestaShop\Core\Domain\ApiPlatform\CQRSPartialUpdate;
use PrestaShop\PrestaShop\Core\Domain\ApiPlatform\CQRSDelete;

#[ApiResource(
    operations: [
        {{@if apiGet}}
        new CQRSGet(
            uriTemplate: '/{modulename}/{entity}/{entityId}',
            CQRSQuery: Get{Entity}ForEditing::class,
            scopes: ['{modulename}_{entity}_read']
        ),
        {{@endif}}
        {{@if apiCreate}}
        new CQRSCreate(
            uriTemplate: '/{modulename}/{entity}',
            CQRSCommand: Add{Entity}Command::class,
            scopes: ['{modulename}_{entity}_write']
        ),
        {{@endif}}
        {{@if apiUpdate}}
        new CQRSPartialUpdate(
            uriTemplate: '/{modulename}/{entity}/{entityId}',
            CQRSCommand: Edit{Entity}Command::class,
            scopes: ['{modulename}_{entity}_write']
        ),
        {{@endif}}
        {{@if apiDelete}}
        new CQRSDelete(
            uriTemplate: '/{modulename}/{entity}/{entityId}',
            CQRSCommand: Delete{Entity}Command::class,
            scopes: ['{modulename}_{entity}_write']
        ),
        {{@endif}}
    ],
)]
class {Entity}
{
    // DTO properties mapped from entity fields
}
```

Operations are conditionally included using the existing Laravel Stub `conditions` system (`{{@if}}` / `{{@endif}}`).

### Relationship with existing GetEntityState

`GetEntityForEditing` is **separate** from the existing `GetEntityState`:
- `GetEntityState` returns status/summary info (used in admin grid context)
- `GetEntityForEditing` returns the full entity DTO shaped for the API response (all fields, including multilang)
- Both reuse the same `EntityRepository` for data access

### Empty API state

When PS 9 is selected but no entity has `exposeApi: true`:
- No `src/ApiPlatform/` directory is created
- The `ApiResource` scaffold returns an empty array from `getStubs()` (follows existing pattern)

### Additional generated files

**`src/Query/Get{Entity}ForEditing.php`** — CQRS query for API read endpoint
**`src/QueryHandler/Get{Entity}ForEditingHandler.php`** — Handler returning entity DTO

Existing Add/Edit/Delete commands are reused (no duplication).

---

## 5. Files Impacted

### Frontend (modify)

| File | Changes |
|------|---------|
| `resources/js/components/module-form/schema.ts` | Add `displayName`, `description`, `prestashopVersion`, API Platform fields per entity |
| `resources/js/components/module-form/tabs/basic-info-tab.tsx` | Add displayName input, description textarea, version select |
| `resources/js/components/module-form/tabs/entities-tab.tsx` | Add API Platform toggle + operation checkboxes (conditional on PS 9) |
| `resources/js/components/module-form/module-form.tsx` | Pass `prestashopVersion` watcher to entities tab |

### Backend (modify)

| File | Changes |
|------|---------|
| `packages/.../src/ModuleConfig.php` | Replace `$data['version']` with `$data['prestashopVersion']`; accept `displayName`, `description`; add to `toArray()`; strip API fields for PS 8; add validation rules |
| `packages/.../config/prestashop-generator.php` | Register V8 and V9 scaffolds, update default_version to `'9'` |

### Backend (create)

| File | Purpose |
|------|---------|
| `packages/.../src/Scaffold/ModuleSubInterface.php` | Extracted shared interface |
| `packages/.../src/Scaffold/ModuleTrait.php` | Extracted shared trait |
| `packages/.../src/Scaffold/V8/Main.php` | PS 8 scaffold orchestrator (adapted from V1778_9) |
| `packages/.../src/Scaffold/V8/Module/*` | PS 8 sub-scaffolds (moved from V1778_9) |
| `packages/.../src/Scaffold/V9/Main.php` | PS 9 scaffold orchestrator |
| `packages/.../src/Scaffold/V9/Module/*` | PS 9 sub-scaffolds (modified from V8) |
| `packages/.../src/Scaffold/V9/Module/Src/ApiResource.php` | API Platform resource scaffold |
| `packages/.../src/Scaffold/V9/Module/Src/GetEntityForEditing.php` | CQRS query scaffold |
| `packages/.../src/Scaffold/V9/Module/Src/GetEntityForEditingHandler.php` | CQRS handler scaffold |

### Stubs (create)

| Directory | Purpose |
|-----------|---------|
| `stubs/8/` | PS 8 stubs (copy of current `1.7.7.8_9/` with displayName/description added) |
| `stubs/9/` | PS 9 stubs (modified templates for Symfony 6.4 patterns) |
| `stubs/9/src/ApiPlatform/` | API resource stub templates |

### Cleanup

| Action | Detail |
|--------|--------|
| Remove `stubs/1.7.7.8_9/` | Replaced by `stubs/8/` |
| Remove `Scaffold/V1778_9/` | Replaced by `Scaffold/V8/` + shared interfaces extracted |

---

## 6. Out of Scope

These items are deferred to future phases per the roadmap:
- Payment/Carrier module types
- Test scaffolding (PHPUnit/Pest)
- GDPR compliance hooks
- Email/Mail templates
- Hummingbird theme hooks
- Entity relationships (FK, M:M)
- Module upgrade scripts
- Console commands / Cron tasks
- Widget interface
- CI/CD templates
- Docker dev environment
- Marketplace metadata
