import { useState, useMemo, useEffect, useRef, useCallback } from "react"
import { FolderTree } from "lucide-react"
import { cn } from "@/lib/utils"
import type {
    ModuleFormValues,
    PrestashopVersion,
} from "@/components/generator/schema"
import { buildFileTree, countFiles } from "./build-file-tree"
import { ModuleCompleteness } from "./module-completeness"
import { FileTree } from "./file-tree"
import { FilePreviewDialog } from "./file-preview-dialog"
import { Button } from "@/components/ui/button"
import { Sheet, SheetContent } from "@/components/ui/sheet"
import type { FileTreeNode } from "./types"

interface PreviewPanelProps {
    formValues: ModuleFormValues
    prestashopVersion: PrestashopVersion
    open: boolean
}

/**
 * Collect all paths from a tree recursively.
 */
function collectPaths(nodes: FileTreeNode[]): Set<string> {
    const paths = new Set<string>()
    for (const node of nodes) {
        paths.add(node.path)
        if (node.children) {
            for (const p of collectPaths(node.children)) {
                paths.add(p)
            }
        }
    }
    return paths
}

/**
 * Mark nodes whose path is in the newPaths set with isNew = true.
 */
function markNewNodes(
    nodes: FileTreeNode[],
    newPaths: Set<string>,
): FileTreeNode[] {
    return nodes.map((node) => {
        const isNew = newPaths.has(node.path)
        const children = node.children
            ? markNewNodes(node.children, newPaths)
            : undefined
        return { ...node, isNew, children }
    })
}

export function PreviewPanel({
    formValues,
    prestashopVersion,
    open,
}: PreviewPanelProps) {
    const [selectedFile, setSelectedFile] = useState<FileTreeNode | null>(null)
    const [dialogOpen, setDialogOpen] = useState(false)
    const [sheetOpen, setSheetOpen] = useState(false)
    const [newCounter, setNewCounter] = useState(0)

    const previousPathsRef = useRef<Set<string>>(new Set())

    const tree = useMemo(
        () => buildFileTree(formValues, prestashopVersion),
        [formValues, prestashopVersion],
    )

    const counts = useMemo(() => countFiles(tree), [tree])

    // Detect new files and mark them
    const currentPaths = useMemo(() => collectPaths(tree), [tree])

    const newPaths = useMemo(() => {
        const prev = previousPathsRef.current
        if (prev.size === 0) return new Set<string>()
        const added = new Set<string>()
        for (const p of currentPaths) {
            if (!prev.has(p)) {
                added.add(p)
            }
        }
        return added
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [currentPaths, newCounter])

    useEffect(() => {
        const prev = previousPathsRef.current
        if (prev.size === 0) {
            previousPathsRef.current = currentPaths
            return
        }

        let hasNew = false
        for (const p of currentPaths) {
            if (!prev.has(p)) {
                hasNew = true
                break
            }
        }

        previousPathsRef.current = currentPaths

        if (hasNew) {
            // Trigger re-render with new flags
            setNewCounter((c) => c + 1)

            // Clear isNew flags after 2 seconds
            const timer = setTimeout(() => {
                setNewCounter((c) => c + 1)
            }, 2000)
            return () => clearTimeout(timer)
        }
    }, [currentPaths])

    const treeWithNewFlags = useMemo(
        () => markNewNodes(tree, newPaths),
        [tree, newPaths],
    )

    const handleFileClick = useCallback((node: FileTreeNode) => {
        setSelectedFile(node)
        setDialogOpen(true)
    }, [])

    return (
        <>
            {/* Desktop panel */}
            <aside
                className={cn(
                    "hidden lg:flex flex-col border-l border-zinc-800 bg-zinc-950 transition-all duration-200 overflow-hidden",
                    open ? "w-80" : "w-0",
                )}
            >
                <div className="p-4 border-b border-zinc-800">
                    <ModuleCompleteness
                        fileCount={counts.files}
                        folderCount={counts.folders}
                        formValues={formValues}
                    />
                </div>
                <div className="flex-1 overflow-hidden">
                    <FileTree
                        tree={treeWithNewFlags}
                        onFileClick={handleFileClick}
                    />
                </div>
            </aside>

            {/* Mobile floating button */}
            <Button
                type="button"
                variant="default"
                size="icon"
                onClick={() => setSheetOpen(true)}
                className="fixed bottom-6 right-6 lg:hidden z-50 h-12 w-12 rounded-full bg-violet-600 hover:bg-violet-500 shadow-lg"
            >
                <FolderTree className="h-5 w-5 text-white" />
                {counts.files > 0 && (
                    <span className="absolute -top-1 -right-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-zinc-800 px-1 text-[10px] font-medium text-zinc-200 ring-2 ring-zinc-950">
                        {counts.files}
                    </span>
                )}
            </Button>

            {/* Mobile sheet */}
            <Sheet open={sheetOpen} onOpenChange={setSheetOpen}>
                <SheetContent
                    side="bottom"
                    className="h-[60vh] bg-zinc-950 border-zinc-800 p-0"
                >
                    <div className="flex flex-col h-full">
                        <div className="p-4 border-b border-zinc-800">
                            <ModuleCompleteness
                                fileCount={counts.files}
                                folderCount={counts.folders}
                                formValues={formValues}
                            />
                        </div>
                        <div className="flex-1 overflow-hidden">
                            <FileTree
                                tree={treeWithNewFlags}
                                onFileClick={handleFileClick}
                            />
                        </div>
                    </div>
                </SheetContent>
            </Sheet>

            {/* File preview dialog */}
            <FilePreviewDialog
                node={selectedFile}
                open={dialogOpen}
                onOpenChange={setDialogOpen}
                formValues={formValues}
            />
        </>
    )
}
