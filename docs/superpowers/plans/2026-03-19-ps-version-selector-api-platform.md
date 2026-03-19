# PS Version Selector, API Platform & Module Metadata — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add a PS 8/9 version selector, displayName/description fields, and API Platform resource generation to the PrestaShop module generator.

**Architecture:** Frontend adds 3 fields to the form schema + API Platform toggles per entity. Backend renames `version` to `prestashopVersion`, adds new validation rules, and wires two scaffold versions (V8 = renamed V1778_9, V9 = new with PS 9 patterns). Stubs are duplicated per version for independence.

**Tech Stack:** React 19, TypeScript, Zod, React Hook Form, Zustand, Laravel 12, PHP 8.2, binafy/laravel-stub

**Spec:** `docs/superpowers/specs/2026-03-19-ps-version-selector-api-platform-design.md`

---

## Task 1: Frontend Schema & Basic Info Tab

**Files:**
- Modify: `resources/js/components/module-form/schema.ts`
- Modify: `resources/js/components/module-form/tabs/basic-info-tab.tsx`

- [ ] **Step 1: Add new fields to Zod schema**

In `schema.ts`, add to `entitySchema`:

```typescript
// After hasSortPosition line (line 46)
exposeApi: z.boolean().optional().default(false),
apiGet: z.boolean().optional().default(true),
apiCreate: z.boolean().optional().default(true),
apiUpdate: z.boolean().optional().default(true),
apiDelete: z.boolean().optional().default(true),
```

Add to `moduleFormSchema` (before `entities`):

```typescript
displayName: z.string().min(3, "Le nom d'affichage doit comporter au moins 3 caractères"),
description: z.string().min(10, "La description doit comporter au moins 10 caractères"),
prestashopVersion: z.enum(["8", "9"]).default("9"),
```

Add the new type export at bottom:

```typescript
export type PrestashopVersion = "8" | "9"
```

- [ ] **Step 2: Update basic-info-tab.tsx**

Add imports:

```typescript
import { Textarea } from "@/components/ui/textarea"
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"
```

After the existing `sm:grid-cols-2` div (after line 56's closing `</div>`), add a new section:

```tsx
<div className="grid gap-6 sm:grid-cols-2 mt-6">
    <FormField
        control={control}
        name="displayName"
        render={({ field }) => (
            <FormItem>
                <FormLabel>Nom d'affichage</FormLabel>
                <FormControl>
                    <Input placeholder="Mon Super Module" {...field} />
                </FormControl>
                <FormDescription>
                    Le nom qui sera affiché dans le back-office PrestaShop
                </FormDescription>
                <FormMessage />
            </FormItem>
        )}
    />

    <FormField
        control={control}
        name="prestashopVersion"
        render={({ field }) => (
            <FormItem>
                <FormLabel>Version PrestaShop</FormLabel>
                <Select onValueChange={field.onChange} defaultValue={field.value}>
                    <FormControl>
                        <SelectTrigger>
                            <SelectValue placeholder="Sélectionner la version" />
                        </SelectTrigger>
                    </FormControl>
                    <SelectContent>
                        <SelectItem value="8">PrestaShop 8.x</SelectItem>
                        <SelectItem value="9">PrestaShop 9.x</SelectItem>
                    </SelectContent>
                </Select>
                <FormDescription>
                    PS 9 utilise Symfony 6.4, PHP 8 attributes et API Platform
                </FormDescription>
                <FormMessage />
            </FormItem>
        )}
    />
</div>

<div className="mt-6">
    <FormField
        control={control}
        name="description"
        render={({ field }) => (
            <FormItem>
                <FormLabel>Description du module</FormLabel>
                <FormControl>
                    <Textarea
                        placeholder="Ce module permet de..."
                        className="resize-none"
                        rows={3}
                        {...field}
                    />
                </FormControl>
                <FormDescription>
                    La description affichée dans le gestionnaire de modules
                </FormDescription>
                <FormMessage />
            </FormItem>
        )}
    />
</div>
```

- [ ] **Step 3: Verify the Select and Textarea UI components exist**

Run: `ls resources/js/components/ui/select.tsx resources/js/components/ui/textarea.tsx`

If missing, install them:
```bash
npx shadcn@latest add select textarea
```

- [ ] **Step 4: Update defaultValues in module-form.tsx**

In `module-form.tsx` line 31-39, add the new defaults:

```typescript
defaultValues: {
    moduleName: "",
    authorName: "",
    displayName: "",
    description: "",
    prestashopVersion: "9",
    entities: [],
    adminControllers: [],
    frontControllers: [],
    tables: [],
    hooks: [],
    features: [],
},
```

- [ ] **Step 5: Run TypeScript check**

Run: `npm run types`
Expected: No errors

- [ ] **Step 6: Commit**

```bash
git add resources/js/components/module-form/schema.ts resources/js/components/module-form/tabs/basic-info-tab.tsx resources/js/components/module-form/module-form.tsx
git commit -m "feat: add displayName, description, prestashopVersion fields to form"
```

---

## Task 2: Entities Tab — API Platform UI

**Files:**
- Modify: `resources/js/components/module-form/tabs/entities-tab.tsx`
- Modify: `resources/js/components/module-form/module-form.tsx`

- [ ] **Step 1: Pass prestashopVersion to EntitiesTab**

In `module-form.tsx`, update the `EntitiesTab` usage (line 182-186):

```tsx
<EntitiesTab
    control={form.control}
    entities={form.watch("entities")}
    setValue={form.setValue}
    prestashopVersion={form.watch("prestashopVersion")}
/>
```

- [ ] **Step 2: Update EntitiesTab props and add API Platform UI**

In `entities-tab.tsx`, update the interface:

```typescript
import { Entity, ModuleFormValues, PrestashopVersion } from "../schema"
import { Switch } from "@/components/ui/switch"

interface EntitiesTabProps {
    control: Control<ModuleFormValues>
    entities: Entity[]
    setValue: UseFormSetValue<ModuleFormValues>
    prestashopVersion: PrestashopVersion
}
```

Update function signature:

```typescript
export function EntitiesTab({ control, entities, setValue, prestashopVersion }: EntitiesTabProps) {
```

Update `addEntity` to include API fields:

```typescript
const addEntity = () => {
    setValue("entities", [
        ...entities,
        {
            id: uuidv4(),
            name: "",
            isMultilang: false,
            isMultistore: false,
            hasMainImage: false,
            hasSortPosition: false,
            exposeApi: false,
            apiGet: true,
            apiCreate: true,
            apiUpdate: true,
            apiDelete: true,
            fields: [],
        },
    ])
}
```

After the `hasSortPosition` checkbox section (after the closing `</div>` at line 216), add the API Platform section inside `AccordionContent`:

```tsx
{prestashopVersion === "9" && (
    <div className="border-t pt-6">
        <h4 className="text-sm font-medium mb-4">API Platform (PS 9)</h4>
        <div className="space-y-4">
            <FormField
                control={control}
                name={`entities.${index}.exposeApi`}
                render={({ field }) => (
                    <FormItem className="flex flex-row items-center justify-between rounded-lg border p-4">
                        <div className="space-y-0.5">
                            <FormLabel className="text-base">
                                Exposer via API Platform
                            </FormLabel>
                            <FormDescription>
                                Génère des endpoints REST CRUD pour cette entité
                            </FormDescription>
                        </div>
                        <FormControl>
                            <Switch
                                checked={field.value || false}
                                onCheckedChange={field.onChange}
                            />
                        </FormControl>
                    </FormItem>
                )}
            />

            {entity.exposeApi && (
                <div className="grid grid-cols-2 md:grid-cols-4 gap-4 pl-4">
                    <FormField
                        control={control}
                        name={`entities.${index}.apiGet`}
                        render={({ field }) => (
                            <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                <FormControl>
                                    <Checkbox
                                        checked={field.value ?? true}
                                        onCheckedChange={field.onChange}
                                    />
                                </FormControl>
                                <FormLabel>GET</FormLabel>
                            </FormItem>
                        )}
                    />
                    <FormField
                        control={control}
                        name={`entities.${index}.apiCreate`}
                        render={({ field }) => (
                            <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                <FormControl>
                                    <Checkbox
                                        checked={field.value ?? true}
                                        onCheckedChange={field.onChange}
                                    />
                                </FormControl>
                                <FormLabel>POST</FormLabel>
                            </FormItem>
                        )}
                    />
                    <FormField
                        control={control}
                        name={`entities.${index}.apiUpdate`}
                        render={({ field }) => (
                            <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                <FormControl>
                                    <Checkbox
                                        checked={field.value ?? true}
                                        onCheckedChange={field.onChange}
                                    />
                                </FormControl>
                                <FormLabel>PATCH</FormLabel>
                            </FormItem>
                        )}
                    />
                    <FormField
                        control={control}
                        name={`entities.${index}.apiDelete`}
                        render={({ field }) => (
                            <FormItem className="flex flex-row items-start space-x-3 space-y-0">
                                <FormControl>
                                    <Checkbox
                                        checked={field.value ?? true}
                                        onCheckedChange={field.onChange}
                                    />
                                </FormControl>
                                <FormLabel>DELETE</FormLabel>
                            </FormItem>
                        )}
                    />
                </div>
            )}
        </div>
    </div>
)}
```

- [ ] **Step 3: Verify Switch component exists**

Run: `ls resources/js/components/ui/switch.tsx`

If missing: `npx shadcn@latest add switch`

- [ ] **Step 4: Run TypeScript check**

Run: `npm run types`
Expected: No errors

- [ ] **Step 5: Commit**

```bash
git add resources/js/components/module-form/tabs/entities-tab.tsx resources/js/components/module-form/module-form.tsx
git commit -m "feat: add API Platform toggle per entity (PS 9 only)"
```

---

## Task 3: Backend — ModuleConfig & Validation

**Files:**
- Modify: `packages/openintech/prestashop-module-generator/src/ModuleConfig.php`
- Modify: `packages/openintech/prestashop-module-generator/config/prestashop-generator.php`

- [ ] **Step 1: Update ModuleConfig constructor**

Replace lines 23-38 in `ModuleConfig.php`:

```php
public function __construct(array $data, array $config = [])
{
    $this->data = $data;
    $this->moduleName = strtolower($data['moduleName']);
    $this->data['moduleName'] = $this->moduleName;
    $this->authorName = $data['authorName'] ?? config('prestashop-generator.default_author', 'Dilios');
    $this->version = $data['prestashopVersion'] ?? config('prestashop-generator.default_version', '9');

    // Strip API fields when not PS 9
    if ($this->version !== '9') {
        $this->data['entities'] = array_map(function ($entity) {
            unset($entity['exposeApi'], $entity['apiGet'], $entity['apiCreate'], $entity['apiUpdate'], $entity['apiDelete']);
            return $entity;
        }, $this->data['entities'] ?? []);
    }

    $outputPath = $config['output_path'] ?? config('prestashop-generator.output_path', storage_path('prestashop-modules'));
    $this->modulePath = $outputPath.'/'.$this->moduleName;

    $stubsPath = $config['stubs_path'] ?? config('prestashop-generator.stubs_path');
    if ($stubsPath === null) {
        $stubsPath = dirname(__DIR__).'/stubs';
    }
    $this->stubPath = rtrim($stubsPath, '/').'/'.$this->version.'/';
}
```

- [ ] **Step 2: Add displayName and description to toArray()**

Replace `toArray()` method (lines 306-317):

```php
public function toArray(): array
{
    return [
        'moduleName' => Str::lower($this->getModuleName()),
        'ModuleName' => Str::ucfirst($this->getModuleName()),
        'moduleNameCamelCase' => Str::camel($this->getModuleName()),
        'moduleNameSnakeCase' => Str::snake($this->getModuleName()),
        'authorName' => Str::lower($this->getAuthorName()),
        'AuthorName' => Str::ucfirst($this->getAuthorName()),
        'authorNameCamelCase' => Str::camel($this->getAuthorName()),
        'displayName' => $this->data['displayName'] ?? Str::ucfirst($this->getModuleName()),
        'description' => $this->data['description'] ?? 'Description du module '.$this->getModuleName(),
    ];
}
```

- [ ] **Step 3: Add validation rules for new fields**

In `validationRules()`, add after `'authorName'` rule (line 138):

```php
'displayName' => 'required|string|min:3|max:255',
'description' => 'required|string|min:10|max:1000',
'prestashopVersion' => 'required|string|in:8,9',
```

Add after `'entities.*.hasSortPosition'` rule (line 146):

```php
'entities.*.exposeApi' => ['sometimes', 'boolean'],
'entities.*.apiGet' => ['required_if:entities.*.exposeApi,true', 'boolean'],
'entities.*.apiCreate' => ['required_if:entities.*.exposeApi,true', 'boolean'],
'entities.*.apiUpdate' => ['required_if:entities.*.exposeApi,true', 'boolean'],
'entities.*.apiDelete' => ['required_if:entities.*.exposeApi,true', 'boolean'],
```

- [ ] **Step 4: Add helper method hasApiEntities()**

Add after `hasFeatures()` method:

```php
public function hasApiEntities(): bool
{
    if ($this->version !== '9') {
        return false;
    }

    foreach ($this->getEntities() as $entity) {
        if (!empty($entity['exposeApi'])) {
            return true;
        }
    }

    return false;
}

public function getDisplayName(): string
{
    return $this->data['displayName'] ?? Str::ucfirst($this->getModuleName());
}

public function getDescription(): string
{
    return $this->data['description'] ?? 'Description du module '.$this->getModuleName();
}
```

- [ ] **Step 5: Update config file**

Replace `config/prestashop-generator.php`:

```php
<?php

return [
    'output_path' => storage_path('prestashop-modules'),

    'stubs_path' => null, // null = use package stubs

    'default_version' => '9',

    'default_author' => 'Douglace',

    'cleanup_after_zip' => true,

    'temp_path' => storage_path('temp'),

    'scaffolds' => [
        '8' => \OpenInTech\PrestashopModuleGenerator\Scaffold\V8\Main::class,
        '9' => \OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Main::class,
    ],

    'routes' => [
        'enabled' => true,
        'prefix' => 'prestashop-generator',
        'middleware' => ['web'],
    ],
];
```

- [ ] **Step 6: Run tests**

Run: `cd packages/openintech/prestashop-module-generator && composer test`

- [ ] **Step 7: Commit**

```bash
git add packages/openintech/prestashop-module-generator/src/ModuleConfig.php packages/openintech/prestashop-module-generator/config/prestashop-generator.php
git commit -m "feat: update ModuleConfig for prestashopVersion, displayName, description"
```

---

## Task 4: Extract shared interfaces & Rename V1778_9 to V8

**Files:**
- Create: `packages/.../src/Scaffold/ModuleSubInterface.php`
- Create: `packages/.../src/Scaffold/ModuleTrait.php`
- Move: `Scaffold/V1778_9/` → `Scaffold/V8/`
- Update: All namespace references in V8 files

- [ ] **Step 1: Create shared ModuleSubInterface**

Create `packages/openintech/prestashop-module-generator/src/Scaffold/ModuleSubInterface.php`:

```php
<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold;

interface ModuleSubInterface
{
    public function getStubs(): array;
}
```

- [ ] **Step 2: Create shared ModuleTrait**

Create `packages/openintech/prestashop-module-generator/src/Scaffold/ModuleTrait.php`:

```php
<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold;

use OpenInTech\PrestashopModuleGenerator\ModuleConfig;

trait ModuleTrait
{
    public function __construct(protected ModuleConfig $config) {}

    public function getStubs(): array
    {
        return [];
    }
}
```

- [ ] **Step 3: Copy V1778_9 directory to V8**

```bash
cp -r packages/openintech/prestashop-module-generator/src/Scaffold/V1778_9 packages/openintech/prestashop-module-generator/src/Scaffold/V8
```

- [ ] **Step 4: Update all namespaces in V8 from V1778_9 to V8**

Find and replace in all PHP files under `Scaffold/V8/`:
- `Scaffold\V1778_9` → `Scaffold\V8`
- Update `use` statements for `ModuleSubInterface` and `ModuleTrait` to point to `Scaffold\ModuleSubInterface` and `Scaffold\ModuleTrait`

```bash
# Run from packages/openintech/prestashop-module-generator/
find src/Scaffold/V8 -name '*.php' -exec sed -i '' 's/Scaffold\\V1778_9/Scaffold\\V8/g' {} +
find src/Scaffold/V8 -name '*.php' -exec sed -i '' 's/use OpenInTech\\PrestashopModuleGenerator\\Scaffold\\V8\\ModuleSubInterface/use OpenInTech\\PrestashopModuleGenerator\\Scaffold\\ModuleSubInterface/g' {} +
find src/Scaffold/V8 -name '*.php' -exec sed -i '' 's/use OpenInTech\\PrestashopModuleGenerator\\Scaffold\\V8\\ModuleTrait/use OpenInTech\\PrestashopModuleGenerator\\Scaffold\\ModuleTrait/g' {} +
```

- [ ] **Step 5: Copy stubs directory**

```bash
cp -r packages/openintech/prestashop-module-generator/stubs/1.7.7.8_9 packages/openintech/prestashop-module-generator/stubs/8
```

- [ ] **Step 6: Update modulename.stub for PS 8 to use displayName/description**

In `stubs/8/modulename.stub`, replace the hardcoded lines:
```
$this->displayName = $this->trans('{{ ModuleName }}', [], 'Modules.{{ ModuleName }}.Admin');
$this->description = $this->trans('Description du module {{ ModuleName }}', [], 'Modules.{{ ModuleName }}.Admin');
```
With:
```
$this->displayName = $this->trans('{{ displayName }}', [], 'Modules.{{ ModuleName }}.Admin');
$this->description = $this->trans('{{ description }}', [], 'Modules.{{ ModuleName }}.Admin');
```

- [ ] **Step 7: Verify V8 scaffold works**

Run: `composer test`

- [ ] **Step 8: Remove old V1778_9 directory and old stubs**

```bash
rm -rf packages/openintech/prestashop-module-generator/src/Scaffold/V1778_9
rm -rf packages/openintech/prestashop-module-generator/stubs/1.7.7.8_9
```

- [ ] **Step 9: Run tests again**

Run: `composer test`

- [ ] **Step 10: Commit**

```bash
git add packages/openintech/prestashop-module-generator/src/Scaffold/ packages/openintech/prestashop-module-generator/stubs/
git commit -m "refactor: rename V1778_9 scaffold to V8, extract shared interfaces"
```

---

## Task 5: Create V9 Scaffold — PHP Classes

**Files:**
- Create: `packages/.../src/Scaffold/V9/Main.php`
- Create: `packages/.../src/Scaffold/V9/Module/` (copy from V8, modify key files)

- [ ] **Step 1: Copy V8 scaffold to V9**

```bash
cp -r packages/openintech/prestashop-module-generator/src/Scaffold/V8 packages/openintech/prestashop-module-generator/src/Scaffold/V9
```

- [ ] **Step 2: Update all namespaces from V8 to V9**

```bash
find packages/openintech/prestashop-module-generator/src/Scaffold/V9 -name '*.php' -exec sed -i '' 's/Scaffold\\V8/Scaffold\\V9/g' {} +
```

- [ ] **Step 3: Add ApiResource scaffold class**

Create `packages/openintech/prestashop-module-generator/src/Scaffold/V9/Module/Src/ApiPlatform/ApiResource.php`:

```php
<?php

namespace OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Module\Src\ApiPlatform;

use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleTrait;
use OpenInTech\PrestashopModuleGenerator\Scaffold\ModuleSubInterface;
use OpenInTech\PrestashopModuleGenerator\Stub;
use Illuminate\Support\Str;

class ApiResource implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        if (! $this->config->hasApiEntities()) {
            return $stubs;
        }

        foreach ($this->config->getEntities() as $entity) {
            if (empty($entity['exposeApi'])) {
                continue;
            }
            $stubs[] = $this->getApiResourceStub($entity);
            if (! empty($entity['apiGet'])) {
                $stubs[] = $this->getGetForEditingStub($entity);
                $stubs[] = $this->getGetForEditingHandlerStub($entity);
            }
        }

        return $stubs;
    }

    private function getApiResourceStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->config->getStubPath().'src/ApiPlatform/ApiResource.stub');
        $stub->setTo($this->config->getModulePath().'/src/ApiPlatform/Resources');
        $stub->setName(Str::ucfirst($entity['name']));
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces($entity));
        $stub->setConditions([
            'apiGet' => ! empty($entity['apiGet']),
            'apiCreate' => ! empty($entity['apiCreate']),
            'apiUpdate' => ! empty($entity['apiUpdate']),
            'apiDelete' => ! empty($entity['apiDelete']),
        ]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    private function getGetForEditingStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->config->getStubPath().'src/Query/GetEntityForEditing.stub');
        $stub->setTo($this->config->getModulePath().'/src/Query');
        $stub->setName('Get'.Str::ucfirst($entity['name']).'ForEditing');
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    private function getGetForEditingHandlerStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->config->getStubPath().'src/QueryHandler/GetEntityForEditingHandler.stub');
        $stub->setTo($this->config->getModulePath().'/src/QueryHandler');
        $stub->setName('Get'.Str::ucfirst($entity['name']).'ForEditingHandler');
        $stub->setExt('php');
        $stub->setReplaces($this->getReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);

        return $stub;
    }

    private function getReplaces(array $entity): array
    {
        return [
            'AuthorName' => Str::ucfirst($this->config->getAuthorName()),
            'ModuleName' => Str::ucfirst($this->config->getModuleName()),
            'moduleName' => Str::lower($this->config->getModuleName()),
            'EntityName' => Str::ucfirst($entity['name']),
            'entityName' => Str::camel($entity['name']),
            'entity_name' => Str::snake($entity['name']),
        ];
    }
}
```

- [ ] **Step 4: Register ApiResource in V9 Main.php**

In `Scaffold/V9/Main.php`, add the import and class to the `$_scaffold` array:

```php
use OpenInTech\PrestashopModuleGenerator\Scaffold\V9\Module\Src\ApiPlatform\ApiResource;

// Add to $_scaffold array at the end:
ApiResource::class,
```

- [ ] **Step 5: Commit**

```bash
git add packages/openintech/prestashop-module-generator/src/Scaffold/V9/
git commit -m "feat: create V9 scaffold with ApiResource support"
```

---

## Task 6: Create V9 Stubs

**Files:**
- Create: `packages/.../stubs/9/` (copy from `8/`, modify key files)
- Create: `stubs/9/src/ApiPlatform/ApiResource.stub`
- Create: `stubs/9/src/Query/GetEntityForEditing.stub`
- Create: `stubs/9/src/QueryHandler/GetEntityForEditingHandler.stub`

- [ ] **Step 1: Copy PS 8 stubs as base for PS 9**

```bash
cp -r packages/openintech/prestashop-module-generator/stubs/8 packages/openintech/prestashop-module-generator/stubs/9
```

- [ ] **Step 2: Update modulename.stub for PS 9**

Key changes to `stubs/9/modulename.stub`:
- Change `$this->ps_versions_compliancy` min to `'9.0.0'`

- [ ] **Step 3: Update composer.stub for PS 9 namespace**

Key changes to `stubs/9/composer.stub`:
- Namespace: `{{ AuthorName }}\\Module\\{{ ModuleName }}\\` instead of `{{ AuthorName }}\\{{ ModuleName }}\\`
- PHP requirement: `"php": ">=8.1"`

- [ ] **Step 4: Update admin services.stub for PS 9 autowiring**

Replace `stubs/9/config/admin/services.stub` with autowiring pattern:

```yaml
imports:
  - { resource: ../common.yml }
  {{ entities }}

services:
  _defaults:
    autowire: true
    autoconfigure: true
    public: true

  {{ AuthorName }}\Module\{{ ModuleName }}\:
    resource: '../../src/'
    exclude: '../../src/{Entity}'

  {{ configServiceControllers }}

  {{ customProductServices }}
```

- [ ] **Step 5: Create API Platform stub**

Create `stubs/9/src/ApiPlatform/ApiResource.stub`:

```php
<?php

declare(strict_types=1);

namespace {{ AuthorName }}\Module\{{ ModuleName }}\ApiPlatform\Resources;

use ApiPlatform\Metadata\ApiResource;
{{ if apiGet }}
use PrestaShopBundle\ApiPlatform\Metadata\CQRSGet;
{{ endif }}
{{ if apiCreate }}
use PrestaShopBundle\ApiPlatform\Metadata\CQRSCreate;
{{ endif }}
{{ if apiUpdate }}
use PrestaShopBundle\ApiPlatform\Metadata\CQRSPartialUpdate;
{{ endif }}
{{ if apiDelete }}
use PrestaShopBundle\ApiPlatform\Metadata\CQRSDelete;
{{ endif }}
use {{ AuthorName }}\Module\{{ ModuleName }}\Command\Add{{ EntityName }}Command;
use {{ AuthorName }}\Module\{{ ModuleName }}\Command\Edit{{ EntityName }}Command;
use {{ AuthorName }}\Module\{{ ModuleName }}\Command\Delete{{ EntityName }}Command;
use {{ AuthorName }}\Module\{{ ModuleName }}\Query\Get{{ EntityName }}ForEditing;

#[ApiResource(
    operations: [
{{ if apiGet }}
        new CQRSGet(
            uriTemplate: '/{{ moduleName }}/{{ entity_name }}/{{{ entityName }}Id}',
            CQRSQuery: Get{{ EntityName }}ForEditing::class,
            scopes: ['{{ moduleName }}_{{ entity_name }}_read']
        ),
{{ endif }}
{{ if apiCreate }}
        new CQRSCreate(
            uriTemplate: '/{{ moduleName }}/{{ entity_name }}',
            CQRSCommand: Add{{ EntityName }}Command::class,
            scopes: ['{{ moduleName }}_{{ entity_name }}_write']
        ),
{{ endif }}
{{ if apiUpdate }}
        new CQRSPartialUpdate(
            uriTemplate: '/{{ moduleName }}/{{ entity_name }}/{{{ entityName }}Id}',
            CQRSCommand: Edit{{ EntityName }}Command::class,
            scopes: ['{{ moduleName }}_{{ entity_name }}_write']
        ),
{{ endif }}
{{ if apiDelete }}
        new CQRSDelete(
            uriTemplate: '/{{ moduleName }}/{{ entity_name }}/{{{ entityName }}Id}',
            CQRSCommand: Delete{{ EntityName }}Command::class,
            scopes: ['{{ moduleName }}_{{ entity_name }}_write']
        ),
{{ endif }}
    ],
)]
class {{ EntityName }}
{
}
```

- [ ] **Step 6: Create GetEntityForEditing query stub**

Create `stubs/9/src/Query/GetEntityForEditing.stub`:

```php
<?php

declare(strict_types=1);

namespace {{ AuthorName }}\Module\{{ ModuleName }}\Query;

class Get{{ EntityName }}ForEditing
{
    public function __construct(
        private readonly int ${{ entityName }}Id,
    ) {
    }

    public function get{{ EntityName }}Id(): int
    {
        return $this->{{ entityName }}Id;
    }
}
```

- [ ] **Step 7: Create GetEntityForEditingHandler stub**

Create `stubs/9/src/QueryHandler/GetEntityForEditingHandler.stub`:

```php
<?php

declare(strict_types=1);

namespace {{ AuthorName }}\Module\{{ ModuleName }}\QueryHandler;

use {{ AuthorName }}\Module\{{ ModuleName }}\Query\Get{{ EntityName }}ForEditing;
use {{ AuthorName }}\Module\{{ ModuleName }}\Repository\{{ EntityName }}Repository;
use PrestaShop\PrestaShop\Core\CommandBus\Attributes\AsQueryHandler;

#[AsQueryHandler]
class Get{{ EntityName }}ForEditingHandler
{
    public function __construct(
        private readonly {{ EntityName }}Repository $repository,
    ) {
    }

    public function handle(Get{{ EntityName }}ForEditing $query): array
    {
        return $this->repository->findOneById($query->get{{ EntityName }}Id());
    }
}
```

- [ ] **Step 8: Commit**

```bash
git add packages/openintech/prestashop-module-generator/stubs/9/
git commit -m "feat: create PS 9 stubs with API Platform, autowiring, PHP 8 attributes"
```

---

## Task 7: Integration Test & Final Verification

**Files:**
- Test the full generation flow for both PS 8 and PS 9

- [ ] **Step 1: Run existing tests**

```bash
cd packages/openintech/prestashop-module-generator && composer test
```

Fix any failures.

- [ ] **Step 2: Run frontend build**

```bash
npm run build
```

Expected: No errors

- [ ] **Step 3: Run TypeScript check**

```bash
npm run types
```

Expected: No errors

- [ ] **Step 4: Run linting**

```bash
npm run lint && vendor/bin/pint --test
```

- [ ] **Step 5: Manual test — start dev server**

```bash
composer dev
```

Open browser, verify:
1. Basic Info tab shows displayName, description, version selector
2. Version selector defaults to "9"
3. Switching to PS 8 hides API Platform toggles in Entities tab
4. Switching to PS 9 shows API Platform toggles
5. Generate a PS 8 module → verify ZIP downloads
6. Generate a PS 9 module with API Platform → verify ZIP contains `src/ApiPlatform/Resources/`

- [ ] **Step 6: Commit any fixes**

```bash
git add -A
git commit -m "fix: integration fixes for PS version selector"
```

---

## Task 8: Fix Dual Schema & Zustand Store

**Files:**
- Modify: `resources/js/store/module-config-store.ts`
- Modify: `resources/js/components/generator/schema.ts`

The Zustand store imports `ModuleFormValues` from `@/components/generator/schema`, NOT from `@/components/module-form/schema`. Both schemas must have the same new fields.

- [ ] **Step 1: Add new fields to generator/schema.ts**

Add the same fields as Task 1 to `resources/js/components/generator/schema.ts`:

In `entitySchema`, add after `hasSortPosition`:
```typescript
exposeApi: z.boolean().optional().default(false),
apiGet: z.boolean().optional().default(true),
apiCreate: z.boolean().optional().default(true),
apiUpdate: z.boolean().optional().default(true),
apiDelete: z.boolean().optional().default(true),
```

In `moduleFormSchema`, add before `entities`:
```typescript
displayName: z.string().min(3, "Le nom d'affichage doit comporter au moins 3 caractères"),
description: z.string().min(10, "La description doit comporter au moins 10 caractères"),
prestashopVersion: z.enum(["8", "9"]).default("9"),
```

Export the type:
```typescript
export type PrestashopVersion = "8" | "9"
```

- [ ] **Step 2: Run TypeScript check**

Run: `npm run types`
Expected: No errors (Zustand store type now matches)

- [ ] **Step 3: Commit**

```bash
git add resources/js/components/generator/schema.ts
git commit -m "feat: sync generator schema with new fields for Zustand store"
```

---

## Task 9: Update V9 Stubs for PS 9 Patterns

**Files:**
- Modify: ALL stubs in `packages/.../stubs/9/src/` for namespace, attributes, controller base class

This task is critical — without it, V9 generates PS 8-style code for everything except ApiResource.

- [ ] **Step 1: Update namespace in all V9 stubs**

Replace `{{ AuthorName }}\{{ ModuleName }}\` with `{{ AuthorName }}\Module\{{ ModuleName }}\` in ALL PHP stubs under `stubs/9/`:

```bash
cd packages/openintech/prestashop-module-generator
find stubs/9 -name '*.stub' -exec sed -i '' 's/{{ AuthorName }}\\{{ ModuleName }}/{{ AuthorName }}\\Module\\{{ ModuleName }}/g' {} +
find stubs/9 -name '*.php' -exec sed -i '' 's/{{ AuthorName }}\\{{ ModuleName }}/{{ AuthorName }}\\Module\\{{ ModuleName }}/g' {} +
```

- [ ] **Step 2: Update admin controller stub for PrestaShopAdminController**

In `stubs/9/src/Controller/AdminControllerName.stub`:

Replace:
```php
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
```
With:
```php
use PrestaShopBundle\Controller\Admin\PrestaShopAdminController;
use PrestaShop\PrestaShop\Core\Search\Filters;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;
```

Replace:
```php
class {{ ControllerName }} extends FrameworkBundleAdminController
```
With:
```php
#[IsGranted('ROLE_MOD_TAB_{{ MODULE_NAME }}_READ')]
class {{ ControllerName }} extends PrestaShopAdminController
```

- [ ] **Step 3: Add #[AsCommandHandler] to all V9 command handler stubs**

For each handler stub in `stubs/9/src/CommandHandler/` (AddCommandHandler.stub, EditCommandHandler.stub, DeleteCommandHandler.php, ToggleCommandHandler.stub, BulkEnableCommandHandler.stub, BulkDisableCommandHandler.stub, BulkDeleteCommandHandler.stub, UpdatePositionCommandHandler.stub):

Add at the top of the class (after `use` statements):
```php
use PrestaShop\PrestaShop\Core\CommandBus\Attributes\AsCommandHandler;

#[AsCommandHandler]
```

- [ ] **Step 4: Add #[AsQueryHandler] to V9 query handler stubs**

For `stubs/9/src/QueryHandler/GetEntityStateHandler.stub`:

Add:
```php
use PrestaShop\PrestaShop\Core\CommandBus\Attributes\AsQueryHandler;

#[AsQueryHandler]
```

- [ ] **Step 5: Update entity-level service configs for autowiring**

In `stubs/9/config/admin/entity.stub`, simplify service declarations to leverage autowiring (remove explicit class/arguments declarations where autowiring resolves them automatically).

In `stubs/9/config/front/services.stub` and `stubs/9/config/front/entity.stub`, add:
```yaml
services:
  _defaults:
    autowire: true
    autoconfigure: true
    public: true
```

- [ ] **Step 6: Verify diff between stubs/8 and stubs/9**

```bash
diff -rq packages/openintech/prestashop-module-generator/stubs/8 packages/openintech/prestashop-module-generator/stubs/9
```

Expected: Differences should exist in modulename.stub, composer.stub, admin/services.stub, AdminControllerName.stub, all CommandHandler stubs, QueryHandler stubs, entity service configs, and ApiPlatform directory.

- [ ] **Step 7: Commit**

```bash
git add packages/openintech/prestashop-module-generator/stubs/9/
git commit -m "feat: differentiate V9 stubs with PS 9 patterns (namespaces, attributes, autowiring)"
```

---

## Task Order & Dependencies

```
Task 1 (Frontend schema + basic info) — no deps
Task 8 (Sync generator schema + Zustand) — depends on Task 1
Task 2 (Entities tab API Platform UI) — depends on Task 1
Task 3 (Backend ModuleConfig) — no deps (can parallel with Task 1-2)
Task 4 (Extract interfaces + rename V8) — depends on Task 3
Task 5 (Create V9 scaffold classes) — depends on Task 4
Task 6 (Create V9 stubs base) — depends on Task 5
Task 9 (Differentiate V9 stubs for PS 9) — depends on Task 6
Task 7 (Integration test) — depends on all
```

Recommended parallelization: Tasks 1+8+2 (frontend) in parallel with Tasks 3+4 (backend).
