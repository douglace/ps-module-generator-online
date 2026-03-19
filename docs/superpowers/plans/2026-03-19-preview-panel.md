# Module Preview Panel — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add a reactive file tree preview panel that shows the module structure in real-time as the user configures the generator form.

**Architecture:** Pure client-side computation — a function converts form values to a file tree. The tree renders in a collapsible right panel (desktop) or bottom sheet (mobile). Clicking a file opens a dialog with estimated code. No backend changes.

**Tech Stack:** React 19, TypeScript, Shadcn UI (Dialog, Sheet, ScrollArea, Badge), Lucide icons, prism-react-renderer, Tailwind CSS animations, Framer Motion (already in project)

**Spec:** `docs/superpowers/specs/2026-03-19-preview-panel-design.md`

---

## Task 1: Install dependencies & missing Shadcn components

**Files:**
- Modify: `package.json`

- [ ] **Step 1: Install prism-react-renderer**

```bash
npm install prism-react-renderer
```

- [ ] **Step 2: Install missing Shadcn scroll-area**

```bash
npx shadcn@latest add scroll-area --yes
```

- [ ] **Step 3: Verify all needed components exist**

```bash
ls resources/js/components/ui/dialog.tsx resources/js/components/ui/sheet.tsx resources/js/components/ui/scroll-area.tsx resources/js/components/ui/badge.tsx
```

Expected: All 4 files exist.

- [ ] **Step 4: Commit**

```bash
git add package.json package-lock.json resources/js/components/ui/scroll-area.tsx
git commit -m "chore: add prism-react-renderer and scroll-area component"
```

---

## Task 2: Build file tree computation

**Files:**
- Create: `resources/js/components/generator/preview/types.ts`
- Create: `resources/js/components/generator/preview/build-file-tree.ts`

- [ ] **Step 1: Create types file**

Create `resources/js/components/generator/preview/types.ts`:

```typescript
export type FileType = "php" | "yaml" | "twig" | "js" | "css" | "json" | "md"
export type FileTag = "api" | "cqrs" | "new" | "hook" | "entity"

export interface FileTreeNode {
    name: string
    path: string
    type: "file" | "folder"
    fileType?: FileType
    tags?: FileTag[]
    children?: FileTreeNode[]
    isNew?: boolean
}
```

- [ ] **Step 2: Create build-file-tree.ts**

Create `resources/js/components/generator/preview/build-file-tree.ts`:

This is the core logic — a pure function that takes `ModuleFormValues` and `prestashopVersion` and returns a flat list of file paths, then converts to a tree structure.

The function should:
1. Build a flat list of all file paths based on form values (following the rules in the spec section 2)
2. Assign `fileType` based on extension
3. Assign `tags` based on path patterns (cqrs for Command/, api for ApiPlatform/, etc.)
4. Convert the flat list to a nested tree structure (group by directory)
5. Sort: folders first, then files, both alphabetically

Key rules from spec:
- Always: `{modulename}.php`, `composer.json`, `README.md`, config files, Install/, assets
- Per entity: Entity, Command, CommandHandler, Query, QueryHandler, Repository, Grid, Form, ValueObject
- Per entity with active field: Toggle, BulkEnable, BulkDisable commands
- Per entity with hasSortPosition: UpdatePosition command
- Per entity with hasMainImage: CustomImageUploader
- Per entity with exposeApi (PS 9): ApiPlatform/Resources/, GetForEditing
- Per admin controller: Controller, templates, routes
- Per config controller: Form Type/Provider/Data, configure template
- Per front controller: controller file, template
- Per hook: Hook class, template, HookDispatcher (once), AbstractHook (once)
- Per feature: Domain/Custom/Product/, Form/Modifier, CustomProduct entities

Import `ModuleFormValues` and `PrestashopVersion` from `@/components/generator/schema`.

Export: `buildFileTree(formValues: ModuleFormValues, version: PrestashopVersion): FileTreeNode[]`

Also export a helper: `countFiles(tree: FileTreeNode[]): { files: number; folders: number }`

- [ ] **Step 3: Verify TypeScript**

```bash
npm run types
```

- [ ] **Step 4: Commit**

```bash
git add resources/js/components/generator/preview/
git commit -m "feat: add file tree computation logic (buildFileTree)"
```

---

## Task 3: Atomic UI components (file-icon, file-tag, module-completeness)

**Files:**
- Create: `resources/js/components/generator/preview/file-icon.tsx`
- Create: `resources/js/components/generator/preview/file-tag.tsx`
- Create: `resources/js/components/generator/preview/module-completeness.tsx`

- [ ] **Step 1: Create file-icon.tsx**

Renders the correct Lucide icon + color based on `fileType` and `type` (file vs folder).

Props: `{ fileType?: FileType; type: "file" | "folder"; isOpen?: boolean }`

Icon mapping from spec:
- .php → `FileCode` violet-400
- .yml/.yaml → `FileJson` amber-400
- .twig → `FileText` emerald-400
- .js → `FileCode` orange-400
- .css → `Palette` blue-400
- .json → `FileJson` yellow-400
- .md → `FileText` zinc-400
- Folder closed → `Folder` zinc-500
- Folder open → `FolderOpen` violet-400

- [ ] **Step 2: Create file-tag.tsx**

Small badge component. Props: `{ tag: FileTag }`

Tag styling from spec:
- `api` → `bg-blue-500/20 text-blue-400` label "API"
- `cqrs` → `bg-violet-500/20 text-violet-400` label "CQRS"
- `hook` → `bg-amber-500/20 text-amber-400` label "Hook"
- `entity` → `bg-emerald-500/20 text-emerald-400` label "Entity"
- `new` → `bg-green-500/20 text-green-400 animate-pulse` label "NEW"

Use `cn()` for class merging. Tiny text size (`text-[10px]`), rounded-full, px-1.5 py-0.5.

- [ ] **Step 3: Create module-completeness.tsx**

Header of the preview panel showing file count + completeness bar.

Props: `{ fileCount: number; folderCount: number; formValues: ModuleFormValues }`

Completeness calculation (weighted):
- Module info (moduleName + authorName + displayName + description all filled): 10%
- Entities (at least 1 with at least 1 field): 25%
- Admin controllers (at least 1): 25%
- Hooks (at least 1): 15%
- Tables (at least 1): 10%
- Features (at least 1 with at least 1 field): 15%

Display:
```
📂 Structure du module
47 fichiers · 12 dossiers
[████████████░░░░░] 68%
```

Use Tailwind `transition-all duration-500` on the progress bar width.
Use `useEffect` + `requestAnimationFrame` for counter animation on file count changes.

- [ ] **Step 4: Verify TypeScript**

```bash
npm run types
```

- [ ] **Step 5: Commit**

```bash
git add resources/js/components/generator/preview/
git commit -m "feat: add file-icon, file-tag, module-completeness components"
```

---

## Task 4: File tree rendering (file-tree-node + file-tree)

**Files:**
- Create: `resources/js/components/generator/preview/file-tree-node.tsx`
- Create: `resources/js/components/generator/preview/file-tree.tsx`

- [ ] **Step 1: Create file-tree-node.tsx**

Recursive component for a single node.

Props: `{ node: FileTreeNode; depth: number; onFileClick: (node: FileTreeNode) => void }`

Behavior:
- Folder: click toggles open/close state (local `useState`). Shows `FolderOpen`/`Folder` icon. Children rendered with `depth + 1` indentation (`pl-{depth * 4}`).
- File: click calls `onFileClick(node)`. Shows file icon + name + tags.
- Animation on `isNew`: `animate-in slide-in-from-left-2 fade-in-0 duration-300`
- Folder open/close: use `overflow-hidden` with `grid-rows-[0fr]` / `grid-rows-[1fr]` transition pattern for smooth height animation
- Hover: `bg-zinc-800/50` subtle highlight
- Cursor: `cursor-pointer` on files

- [ ] **Step 2: Create file-tree.tsx**

Renders the full tree using `ScrollArea` from Shadcn.

Props: `{ tree: FileTreeNode[]; onFileClick: (node: FileTreeNode) => void }`

Simply maps over top-level nodes and renders `FileTreeNode` for each with `depth={0}`.

Wrap in `<ScrollArea className="h-full">`.

- [ ] **Step 3: Verify TypeScript**

```bash
npm run types
```

- [ ] **Step 4: Commit**

```bash
git add resources/js/components/generator/preview/
git commit -m "feat: add file-tree and file-tree-node components"
```

---

## Task 5: Code preview dialog

**Files:**
- Create: `resources/js/components/generator/preview/stub-previews.ts`
- Create: `resources/js/components/generator/preview/file-preview-dialog.tsx`

- [ ] **Step 1: Create stub-previews.ts**

A map of simplified stub templates for client-side code preview.

```typescript
export function getStubPreview(
    filePath: string,
    variables: Record<string, string>
): string | null
```

The function:
1. Matches `filePath` against known patterns (e.g., `src/Entity/*.php`, `src/Command/Add*.php`)
2. Returns a simplified template string with variables replaced
3. Returns `null` for files where preview is too complex

Cover at minimum these templates:
- Main module file (`{modulename}.php`) — constructor with displayName, description
- `composer.json` — PSR-4 autoload
- Entity file (`src/Entity/{Name}.php`) — class with properties
- Command (`src/Command/Add{Name}Command.php`) — command class structure
- Repository (`src/Repository/{Name}Repository.php`) — repository class
- API Resource (`src/ApiPlatform/Resources/{Name}.php`) — PS 9 API resource

For everything else, return `null` → the dialog will show a placeholder.

Variables map from `ModuleFormValues`:
```typescript
export function buildVariables(formValues: ModuleFormValues): Record<string, string>
```

- [ ] **Step 2: Create file-preview-dialog.tsx**

Props: `{ node: FileTreeNode | null; open: boolean; onOpenChange: (open: boolean) => void; formValues: ModuleFormValues }`

Uses:
- Shadcn `Dialog` component
- `prism-react-renderer` with `themes.nightOwl` for dark syntax highlighting
- `Highlight` component from prism-react-renderer with `language="php"` (or detect from extension)
- "Copier" button using `navigator.clipboard.writeText()` + `toast.success("Copié !")`
- If `getStubPreview()` returns null, show: "Contenu généré à la compilation"
- Dialog title: file path in monospace (`font-mono text-sm text-zinc-400`)
- Max width: `max-w-3xl`

- [ ] **Step 3: Verify TypeScript**

```bash
npm run types
```

- [ ] **Step 4: Commit**

```bash
git add resources/js/components/generator/preview/
git commit -m "feat: add code preview dialog with syntax highlighting"
```

---

## Task 6: Preview panel container (responsive)

**Files:**
- Create: `resources/js/components/generator/preview/preview-panel.tsx`

- [ ] **Step 1: Create preview-panel.tsx**

The responsive container that wraps module-completeness + file-tree.

Props:
```typescript
{
    formValues: ModuleFormValues
    prestashopVersion: PrestashopVersion
}
```

Internal state:
- `previewOpen` — persisted in localStorage (`ps-generator-preview-open`), default `true`
- `selectedFile` — `FileTreeNode | null` for dialog
- `dialogOpen` — boolean

Logic:
- `useMemo` with 150ms debounce to compute `buildFileTree(formValues, prestashopVersion)`
- `useRef` to store previous tree, compare paths to detect `isNew` nodes
- `useEffect` to clear `isNew` after 2 seconds
- `countFiles(tree)` for the completeness header

Desktop (>= 1024px via `useMediaQuery` or Tailwind `lg:` classes):
- Right panel, `w-80` when open, `w-0` when collapsed
- `transition-all duration-200 ease-in-out`
- Border left `border-l border-zinc-800`
- Background `bg-zinc-950`

Mobile (< 1024px):
- Floating button bottom-right: `fixed bottom-6 right-6` with file count badge
- Opens Shadcn `Sheet` with `side="bottom"`
- Sheet content: module-completeness + file-tree

Both render:
1. `<ModuleCompleteness>` at top
2. `<FileTree>` below with `onFileClick` handler
3. `<FilePreviewDialog>` triggered by file clicks

- [ ] **Step 2: Verify TypeScript**

```bash
npm run types
```

- [ ] **Step 3: Commit**

```bash
git add resources/js/components/generator/preview/
git commit -m "feat: add responsive preview panel (right panel + bottom sheet)"
```

---

## Task 7: Integrate into generator layout

**Files:**
- Modify: `resources/js/components/generator/generator-layout.tsx`
- Modify: `resources/js/components/generator/generator-header.tsx`

- [ ] **Step 1: Add toggle button to header**

In `generator-header.tsx`, add a `PanelRightOpen`/`PanelRightClose` toggle button.

Add props: `onTogglePreview: () => void; previewOpen: boolean`

Add button before the Save button in the header:
```tsx
<Tooltip>
    <TooltipTrigger asChild>
        <Button
            type="button"
            variant="ghost"
            size="icon"
            onClick={onTogglePreview}
            className="text-zinc-400 hover:text-zinc-200"
        >
            {previewOpen ? (
                <PanelRightClose className="h-4 w-4" />
            ) : (
                <PanelRightOpen className="h-4 w-4" />
            )}
        </Button>
    </TooltipTrigger>
    <TooltipContent>Structure du module</TooltipContent>
</Tooltip>
```

- [ ] **Step 2: Modify generator-layout.tsx**

Import `PreviewPanel`:
```typescript
import { PreviewPanel } from "@/components/generator/preview/preview-panel"
```

Add state for preview panel:
```typescript
const [previewOpen, setPreviewOpen] = useState(() => {
    if (typeof window === 'undefined') return true
    return localStorage.getItem('ps-generator-preview-open') !== 'false'
})

const togglePreview = useCallback(() => {
    setPreviewOpen(prev => {
        const next = !prev
        localStorage.setItem('ps-generator-preview-open', String(next))
        return next
    })
}, [])
```

Pass to header:
```tsx
<GeneratorHeader
    form={form}
    onSave={handleSave}
    onGenerate={handleGenerate}
    loading={loading}
    onTogglePreview={togglePreview}
    previewOpen={previewOpen}
/>
```

Add preview panel after `<main>` in the flex layout:
```tsx
<div className="flex flex-1 overflow-hidden">
    <GeneratorSidebar ... />

    <main className="flex-1 overflow-y-auto bg-zinc-900">
        ...
    </main>

    <PreviewPanel
        formValues={form.watch()}
        prestashopVersion={prestashopVersion}
        open={previewOpen}
    />
</div>
```

Note: `PreviewPanel` handles its own responsive logic internally (right panel on desktop, hidden + sheet trigger on mobile).

- [ ] **Step 3: Run TypeScript check**

```bash
npm run types
```

- [ ] **Step 4: Run build**

```bash
npm run build
```

- [ ] **Step 5: Commit**

```bash
git add resources/js/components/generator/generator-layout.tsx resources/js/components/generator/generator-header.tsx
git commit -m "feat: integrate preview panel into generator layout"
```

---

## Task 8: Visual polish & testing

**Files:**
- Possibly modify: various preview/ components for polish

- [ ] **Step 1: Run the dev server**

```bash
composer dev
```

- [ ] **Step 2: Visual verification**

Open http://localhost:8000/prestashop-generator and verify:

1. Preview panel visible on right side (desktop)
2. File count shows "11 fichiers · 5 dossiers" (base module with just moduleName)
3. Add an entity "Product" with a field "name" → files appear animated in the tree
4. Add a hook → hook files appear with amber "Hook" tag
5. Toggle PS 9 + enable API on entity → ApiPlatform files appear with blue "API" tag
6. Click a file → dialog opens with syntax-highlighted code
7. Click "Copier" → code copied, toast shown
8. Toggle panel closed/open → smooth animation
9. Refresh page → panel state persisted
10. Resize to mobile width → panel becomes bottom sheet with floating button

- [ ] **Step 3: Fix any visual issues found**

- [ ] **Step 4: Final commit**

```bash
git add -A
git commit -m "fix: visual polish for preview panel"
```

---

## Task Order & Dependencies

```
Task 1 (Dependencies) — no deps
Task 2 (buildFileTree logic) — depends on Task 1
Task 3 (Atomic UI components) — depends on Task 1
Task 4 (File tree rendering) — depends on Task 2 + 3
Task 5 (Code preview dialog) — depends on Task 1
Task 6 (Preview panel container) — depends on Task 2 + 3 + 4 + 5
Task 7 (Layout integration) — depends on Task 6
Task 8 (Visual polish) — depends on Task 7
```

Parallelizable: Tasks 2, 3, and 5 can run in parallel after Task 1.
