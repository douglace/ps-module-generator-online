# Module Preview Panel — Real-time File Tree & Code Preview

**Date:** 2026-03-19
**Status:** Approved

---

## Overview

Add a real-time file tree preview panel to the PrestaShop module generator UI. The panel shows the structure of the module being generated, updates reactively as the user fills the form, and allows clicking files to preview their generated code in a dialog.

---

## 1. Layout

### Desktop (>1024px): Right panel collapsible

```
┌──────────┬─────────────────────┬──────────────────┐
│ Sidebar  │   Formulaire        │  Preview Panel   │
│ (nav)    │   (contenu actuel)  │  (arbre fichiers)│
│ 200px    │   flex-1            │  320px, toggle   │
└──────────┴─────────────────────┴──────────────────┘
```

- Toggle button (icon `PanelRightOpen`/`PanelRightClose`) in the header area
- When collapsed, form takes full remaining width
- Open/closed state persisted in localStorage (`ps-generator-preview-open`)
- Smooth width transition (200ms ease)

### Mobile/Tablet (<1024px): Bottom sheet

```
┌─────────────────────────────┐
│  Sidebar + Formulaire       │
├─────────────────────────────┤
│  ▲ Sheet drawer (resizable) │
│  Arbre fichiers             │
└─────────────────────────────┘
```

- Shadcn Sheet component with `side="bottom"`
- Snap points at 25%, 50%, 75% height
- Floating button bottom-right to open (badge with file count)
- Closes on swipe down or button

---

## 2. File Tree — Reactive Computation

### Data structure

```typescript
interface FileTreeNode {
  name: string
  path: string           // relative path (e.g., "src/Entity/Product.php")
  type: "file" | "folder"
  fileType?: "php" | "yaml" | "twig" | "js" | "css" | "json" | "md"
  tags?: ("api" | "cqrs" | "new" | "hook" | "entity")[]
  children?: FileTreeNode[]
  isNew?: boolean        // appeared in last update cycle
}
```

### Build logic — `buildFileTree(formValues, prestashopVersion): FileTreeNode[]`

Pure function, no side effects. Rules:

**Always present:**
- `{modulename}.php`, `composer.json`, `README.md`
- `config/common.yml`, `config/routes.yml`
- `config/admin/services.yml`, `config/front/services.yml`
- `src/Install/Installer.php`, `src/Install/Database.php`
- `views/assets/css/app.css`, `views/assets/js/app.js`

**Per entity:**
- `src/Entity/{Name}.php`
- `src/Entity/{Name}Lang.php` (if isMultilang)
- `src/Command/Add{Name}Command.php`, `Edit{Name}Command.php`, `Delete{Name}Command.php`, `BulkDelete{Name}Command.php`
- `src/Command/Toggle{Name}Command.php`, `BulkEnable{Name}Command.php`, `BulkDisable{Name}Command.php` (if entity has 'active' field)
- `src/Command/Update{Name}PositionCommand.php` (if hasSortPosition)
- `src/CommandHandler/` — mirrors Command/ with Handler suffix + Interface
- `src/Query/Get{Name}State.php`
- `src/QueryHandler/Get{Name}StateHandler.php`
- `src/Repository/{Name}Repository.php`
- `src/ValueObject/{Name}Id.php`
- `src/Grid/Definition/DefinitionFactory.php`, `src/Grid/Data/Factory/GridDataFactory.php`, `src/Grid/Filters/Filters.php`, `src/Grid/Query/QueryBuilder.php`
- `src/Form/Type/{Name}FormType.php`, `src/Form/Provider/{Name}FormDataProvider.php`, `src/Form/DataHandler/{Name}FormDataHandler.php`
- `src/Uploader/CustomImageUploader.php` (if hasMainImage)

**Per entity with exposeApi (PS 9 only):**
- `src/ApiPlatform/Resources/{Name}.php` — tag: `api`
- `src/Query/Get{Name}ForEditing.php` — tag: `api`
- `src/QueryHandler/Get{Name}ForEditingHandler.php` — tag: `api`

**Per admin controller:**
- `src/Controller/{Name}.php`
- `views/templates/admin/` templates (grid, create, form)
- `config/routes/{entity}.yml` (if linked to entity)

**Per admin controller (isConfigController):**
- `src/Form/Type/{Name}Type.php`
- `src/Form/Provider/{Name}FormDataProvider.php`
- `src/Form/Data/{Name}FormData.php`
- `views/templates/admin/configure.twig`

**Per front controller:**
- `controllers/front/{name}.php`
- `views/templates/front/{name}.twig`

**Per hook:**
- `src/Hook/{HookName}.php` — tag: `hook`
- `views/templates/hook/{hook-name}.twig`
- `src/HookDispatcher.php` (once, if any hooks)
- `src/Hook/AbstractHook.php` (once, if any hooks)

**Per feature (product):**
- `src/Domain/Custom/Product/Command/CustomProductCommand.php`
- `src/Domain/Custom/Product/CommandHandler/CustomProductCommandHandler.php`
- `src/Entity/CustomProduct.php`, `src/Entity/CustomProductLang.php`
- `src/Form/Modifier/ProductFormModifier.php`
- `src/Form/Type/CustomProductTabType.php`
- `src/Hook/CustomProductHook.php`
- `src/Repository/CustomProductRepository.php`

### Tagging rules

| Tag | Applied to |
|-----|-----------|
| `cqrs` | Files in `Command/`, `CommandHandler/`, `Query/`, `QueryHandler/` |
| `api` | Files in `ApiPlatform/`, `Get*ForEditing*` |
| `hook` | Files in `Hook/`, `HookDispatcher.php` |
| `entity` | Files in `Entity/`, `Repository/` |
| `new` | Any file that appeared in the current update cycle (auto-expires after 2s) |

### Reactivity

- `useMemo` on `form.watch()` to recompute tree
- `useRef` stores previous tree for diff (detect `isNew` nodes)
- Debounce: 150ms after last form change to avoid excessive recomputes during typing

---

## 3. Visual Elements

### Compteur + barre de progression

Header of the preview panel:
```
┌─────────────────────────────┐
│ 📂 Structure du module       │
│ 47 fichiers · 12 dossiers   │
│ ████████████░░░░░  68%      │
└─────────────────────────────┘
```

**Completeness calculation** (weighted by section):
- Module info filled (moduleName + authorName + displayName + description): 10%
- Entities (at least 1 with fields): 25%
- Admin controllers (at least 1): 25%
- Hooks (at least 1): 15%
- Tables (at least 1): 10%
- Features (at least 1): 15%

File count animates (fast increment) when value changes.

### File icons (Lucide)

| Type | Icon | Color |
|------|------|-------|
| .php | `FileCode` | `text-violet-400` |
| .yml/.yaml | `FileJson` | `text-amber-400` |
| .twig | `FileText` | `text-emerald-400` |
| .js | `FileCode` | `text-orange-400` |
| .css | `Palette` | `text-blue-400` |
| .json | `FileJson` | `text-yellow-400` |
| .md | `FileText` | `text-zinc-400` |
| Folder (closed) | `Folder` | `text-zinc-500` |
| Folder (open) | `FolderOpen` | `text-violet-400` |

### Tags (badges)

| Tag | Color | Label |
|-----|-------|-------|
| `api` | `bg-blue-500/20 text-blue-400` | API |
| `cqrs` | `bg-violet-500/20 text-violet-400` | CQRS |
| `hook` | `bg-amber-500/20 text-amber-400` | Hook |
| `entity` | `bg-emerald-500/20 text-emerald-400` | Entity |
| `new` | `bg-green-500/20 text-green-400 animate-pulse` | NEW (auto-expires 2s) |

### Animations

- File appears: `animate-in slide-in-from-left-2 fade-in-0 duration-300`
- File disappears: `fade-out duration-200`
- Folder open/close: height transition with `overflow-hidden` (200ms)
- File count change: counter animation (fast increment)

---

## 4. Code Preview Dialog

- Shadcn `Dialog` component, `max-w-3xl`
- Title: file path in monospace font
- Body: code with syntax highlighting via `prism-react-renderer`
- "Copier" button top-right (copies to clipboard, shows toast)
- Theme: dark (matches the generator UI)

### Content generation

The dialog shows an **estimated preview** computed client-side:
- A map of stub templates (simplified) embedded in the frontend
- Variables replaced with actual form values (`{moduleName}` → `testmodule`, etc.)
- Not 100% identical to final output (conditions/loops simplified) but representative
- For files where estimation is too complex, show a placeholder: "Contenu généré à la compilation"

---

## 5. Components to Create

All new components go in `resources/js/components/generator/preview/`:

| Component | Responsibility |
|-----------|---------------|
| `preview-panel.tsx` | Responsive container (right panel desktop / sheet mobile) |
| `file-tree.tsx` | Recursive tree rendering with scroll area |
| `file-tree-node.tsx` | Individual node (file or folder) with icon, tags, animations |
| `file-preview-dialog.tsx` | Dialog with syntax-highlighted code |
| `file-icon.tsx` | Colored icon by file type |
| `file-tag.tsx` | Badge component for tags |
| `module-completeness.tsx` | File counter + progress bar |
| `build-file-tree.ts` | Pure function: `formValues → FileTreeNode[]` |
| `stub-previews.ts` | Simplified stub templates for client-side preview |

## 6. Files to Modify

| File | Change |
|------|--------|
| `resources/js/components/generator/generator-layout.tsx` | Add preview panel to layout, pass form values, add toggle button |
| `package.json` | Add `prism-react-renderer` dependency |

## 7. Dependencies

- `prism-react-renderer` — lightweight syntax highlighting (~15KB gzip)
- Shadcn components (already available or installable): `Dialog`, `Sheet`, `ScrollArea`, `Badge`
- Lucide icons (already installed)
- No backend changes

## 8. Out of Scope

- Server-side stub rendering for preview (client-side estimation only)
- Modifying the `module-form/` UI (tabs-based — only `generator/` is updated)
- Backend PHP changes
- Editing file content in the preview
