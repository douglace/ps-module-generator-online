import { useEffect } from "react";

type Section =
    | "module"
    | "entities"
    | "controllers"
    | "tables"
    | "hooks"
    | "features";

interface UseKeyboardShortcutsOptions {
    onCommandPalette: () => void;
    onNavigate: (section: Section) => void;
    onSave: () => void;
    onGenerate: () => void;
    onAdd: () => void;
    onDelete: () => void;
    enabled?: boolean;
}

const sectionMap: Record<string, Section> = {
    "1": "module",
    "2": "entities",
    "3": "controllers",
    "4": "tables",
    "5": "hooks",
    "6": "features",
};

function isInputElement(target: EventTarget | null): boolean {
    if (!target || !(target instanceof HTMLElement)) return false;
    const tagName = target.tagName.toLowerCase();
    return (
        tagName === "input" ||
        tagName === "textarea" ||
        tagName === "select" ||
        target.isContentEditable
    );
}

export function useKeyboardShortcuts({
    onCommandPalette,
    onNavigate,
    onSave,
    onGenerate,
    onAdd,
    onDelete,
    enabled = true,
}: UseKeyboardShortcutsOptions) {
    useEffect(() => {
        if (!enabled) return;

        function handleKeyDown(e: KeyboardEvent) {
            const meta = e.metaKey || e.ctrlKey;

            // Meta+K -> Command palette
            if (meta && e.key === "k") {
                e.preventDefault();
                onCommandPalette();
                return;
            }

            // Meta+S -> Save
            if (meta && e.key === "s") {
                e.preventDefault();
                onSave();
                return;
            }

            // Meta+Enter -> Generate
            if (meta && e.key === "Enter") {
                e.preventDefault();
                onGenerate();
                return;
            }

            // Single-key shortcuts only when not in an input
            if (isInputElement(e.target)) return;

            // 1-6 -> Navigate sections
            const section = sectionMap[e.key];
            if (section) {
                onNavigate(section);
                return;
            }

            // N -> Add
            if (e.key === "n" || e.key === "N") {
                onAdd();
                return;
            }

            // Delete / Backspace -> Delete
            if (e.key === "Delete" || e.key === "Backspace") {
                onDelete();
                return;
            }
        }

        window.addEventListener("keydown", handleKeyDown);
        return () => window.removeEventListener("keydown", handleKeyDown);
    }, [enabled, onCommandPalette, onNavigate, onSave, onGenerate, onAdd, onDelete]);
}
