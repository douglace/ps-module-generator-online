import { useState } from "react"
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog"
import { Button } from "@/components/ui/button"
import { ScrollArea } from "@/components/ui/scroll-area"
import { ChevronRight, ChevronDown, File, Folder, Copy, Check, X } from "lucide-react"
import { Highlight, themes } from "prism-react-renderer"
import { toast } from "sonner"

interface PreviewFile {
    path: string
    content: string | null
    size: number
    extension: string
}

interface FullPreviewDialogProps {
    open: boolean
    onOpenChange: (open: boolean) => void
    data: {
        moduleName: string
        fileCount: number
        files: PreviewFile[]
    } | null
}

function getLanguage(ext: string): string {
    const map: Record<string, string> = {
        php: "php",
        json: "json",
        yml: "yaml",
        yaml: "yaml",
        twig: "markup",
        tpl: "markup",
        js: "javascript",
        css: "css",
        md: "markdown",
        xml: "markup",
    }
    return map[ext] || "markup"
}

function buildTree(files: PreviewFile[]): TreeNode[] {
    const root: Record<string, TreeNode> = {}

    for (const file of files) {
        const parts = file.path.split("/")
        let current = root

        for (let i = 0; i < parts.length; i++) {
            const part = parts[i]
            const isFile = i === parts.length - 1

            if (!current[part]) {
                current[part] = {
                    name: part,
                    type: isFile ? "file" : "folder",
                    children: isFile ? undefined : {},
                    file: isFile ? file : undefined,
                }
            }

            if (!isFile && current[part].children) {
                current = current[part].children as Record<string, TreeNode>
            }
        }
    }

    return sortTree(Object.values(root))
}

interface TreeNode {
    name: string
    type: "file" | "folder"
    children?: Record<string, TreeNode>
    file?: PreviewFile
}

function sortTree(nodes: TreeNode[]): TreeNode[] {
    return nodes.sort((a, b) => {
        if (a.type !== b.type) return a.type === "folder" ? -1 : 1
        return a.name.localeCompare(b.name)
    }).map(node => ({
        ...node,
        children: node.children ? Object.fromEntries(
            sortTree(Object.values(node.children)).map(n => [n.name, n])
        ) : undefined,
    }))
}

function TreeItem({ node, depth, onSelect, selectedPath }: {
    node: TreeNode
    depth: number
    onSelect: (file: PreviewFile) => void
    selectedPath: string | null
}) {
    const [expanded, setExpanded] = useState(depth < 2)
    const isSelected = node.file?.path === selectedPath

    if (node.type === "folder") {
        const children = node.children ? Object.values(node.children) : []
        return (
            <div>
                <button
                    type="button"
                    onClick={() => setExpanded(!expanded)}
                    className="flex items-center gap-1 w-full text-left px-2 py-0.5 text-xs hover:bg-zinc-800 rounded"
                    style={{ paddingLeft: `${depth * 12 + 4}px` }}
                >
                    {expanded ? <ChevronDown className="h-3 w-3 shrink-0 text-zinc-500" /> : <ChevronRight className="h-3 w-3 shrink-0 text-zinc-500" />}
                    <Folder className="h-3.5 w-3.5 shrink-0 text-amber-400" />
                    <span className="text-zinc-300 truncate">{node.name}</span>
                </button>
                {expanded && children.map(child => (
                    <TreeItem key={child.name} node={child} depth={depth + 1} onSelect={onSelect} selectedPath={selectedPath} />
                ))}
            </div>
        )
    }

    return (
        <button
            type="button"
            onClick={() => node.file && onSelect(node.file)}
            className={`flex items-center gap-1 w-full text-left px-2 py-0.5 text-xs rounded ${isSelected ? "bg-violet-600/20 text-violet-300" : "hover:bg-zinc-800 text-zinc-400"}`}
            style={{ paddingLeft: `${depth * 12 + 4}px` }}
        >
            <span className="w-3" />
            <File className="h-3.5 w-3.5 shrink-0" />
            <span className="truncate">{node.name}</span>
        </button>
    )
}

export function FullPreviewDialog({ open, onOpenChange, data }: FullPreviewDialogProps) {
    const [selectedFile, setSelectedFile] = useState<PreviewFile | null>(null)
    const [copied, setCopied] = useState(false)

    if (!data) return null

    const tree = buildTree(data.files)
    const textFiles = data.files.filter(f => f.content !== null).length
    const binaryFiles = data.files.filter(f => f.content === null).length

    const handleCopy = () => {
        if (selectedFile?.content) {
            navigator.clipboard.writeText(selectedFile.content)
            setCopied(true)
            toast.success("Copié !")
            setTimeout(() => setCopied(false), 2000)
        }
    }

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent className="max-w-[95vw] w-[95vw] max-h-[90vh] h-[90vh] p-0 gap-0 bg-zinc-950 border-zinc-800">
                <DialogHeader className="px-4 py-3 border-b border-zinc-800 shrink-0">
                    <div className="flex items-center justify-between">
                        <DialogTitle className="text-sm font-medium text-zinc-200">
                            Preview: {data.moduleName} — {data.fileCount} fichiers ({textFiles} sources, {binaryFiles} binaires)
                        </DialogTitle>
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            onClick={() => onOpenChange(false)}
                            className="h-7 w-7 text-zinc-400 hover:text-zinc-200"
                        >
                            <X className="h-4 w-4" />
                        </Button>
                    </div>
                </DialogHeader>

                <div className="flex flex-1 overflow-hidden">
                    {/* File tree sidebar */}
                    <div className="w-64 shrink-0 border-r border-zinc-800 overflow-hidden">
                        <ScrollArea className="h-full">
                            <div className="py-2">
                                {tree.map(node => (
                                    <TreeItem
                                        key={node.name}
                                        node={node}
                                        depth={0}
                                        onSelect={setSelectedFile}
                                        selectedPath={selectedFile?.path ?? null}
                                    />
                                ))}
                            </div>
                        </ScrollArea>
                    </div>

                    {/* Code preview */}
                    <div className="flex-1 overflow-hidden flex flex-col">
                        {selectedFile ? (
                            <>
                                <div className="flex items-center justify-between px-4 py-2 border-b border-zinc-800 shrink-0">
                                    <span className="font-mono text-xs text-zinc-400">{selectedFile.path}</span>
                                    {selectedFile.content && (
                                        <Button
                                            type="button"
                                            variant="ghost"
                                            size="sm"
                                            onClick={handleCopy}
                                            className="h-7 text-xs text-zinc-400 hover:text-zinc-200"
                                        >
                                            {copied ? <Check className="h-3 w-3 mr-1" /> : <Copy className="h-3 w-3 mr-1" />}
                                            {copied ? "Copié" : "Copier"}
                                        </Button>
                                    )}
                                </div>
                                <ScrollArea className="flex-1">
                                    {selectedFile.content ? (
                                        <Highlight
                                            theme={themes.nightOwl}
                                            code={selectedFile.content}
                                            language={getLanguage(selectedFile.extension)}
                                        >
                                            {({ style, tokens, getLineProps, getTokenProps }) => (
                                                <pre style={{ ...style, margin: 0, padding: "16px", fontSize: "12px", lineHeight: "1.5" }}>
                                                    {tokens.map((line, i) => (
                                                        <div key={i} {...getLineProps({ line })}>
                                                            <span className="inline-block w-8 text-right mr-4 text-zinc-600 select-none text-[11px]">{i + 1}</span>
                                                            {line.map((token, key) => (
                                                                <span key={key} {...getTokenProps({ token })} />
                                                            ))}
                                                        </div>
                                                    ))}
                                                </pre>
                                            )}
                                        </Highlight>
                                    ) : (
                                        <div className="p-8 text-center text-zinc-500 text-sm">
                                            Fichier binaire ({selectedFile.size} octets)
                                        </div>
                                    )}
                                </ScrollArea>
                            </>
                        ) : (
                            <div className="flex-1 flex items-center justify-center text-zinc-500 text-sm">
                                Sélectionnez un fichier pour voir son contenu
                            </div>
                        )}
                    </div>
                </div>
            </DialogContent>
        </Dialog>
    )
}
