import { useState } from "react"
import { Highlight, themes } from "prism-react-renderer"
import { Copy, Check, FileCode } from "lucide-react"
import { toast } from "sonner"

import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
} from "@/components/ui/dialog"
import { Button } from "@/components/ui/button"
import { ScrollArea } from "@/components/ui/scroll-area"
import { type FileTreeNode } from "./types"
import { type ModuleFormValues } from "@/components/generator/schema"
import { buildVariables, getStubPreview } from "./stub-previews"

// ---------------------------------------------------------------------------
// Language detection
// ---------------------------------------------------------------------------

function detectLanguage(path: string): string {
    // PHP uses "clike" because prism-react-renderer's built-in PHP grammar
    // treats content outside <?php ?> as markup, resulting in no highlighting.
    // "clike" correctly highlights keywords, strings, variables, and comments.
    if (path.endsWith(".php")) return "clike"
    if (path.endsWith(".json")) return "json"
    if (path.endsWith(".yml") || path.endsWith(".yaml")) return "yaml"
    if (path.endsWith(".twig")) return "markup"
    if (path.endsWith(".js")) return "javascript"
    if (path.endsWith(".css")) return "css"
    return "markup"
}

// ---------------------------------------------------------------------------
// Props
// ---------------------------------------------------------------------------

interface FilePreviewDialogProps {
    node: FileTreeNode | null
    open: boolean
    onOpenChange: (open: boolean) => void
    formValues: ModuleFormValues
}

// ---------------------------------------------------------------------------
// Component
// ---------------------------------------------------------------------------

export function FilePreviewDialog({
    node,
    open,
    onOpenChange,
    formValues,
}: FilePreviewDialogProps) {
    const [copied, setCopied] = useState(false)

    if (!node || node.type !== "file") {
        return null
    }

    const variables = buildVariables(formValues)
    const code = getStubPreview(node.path, variables, undefined, formValues)
    const language = detectLanguage(node.path)

    const handleCopy = () => {
        if (code) {
            navigator.clipboard.writeText(code)
            setCopied(true)
            toast.success("Copié !")
            setTimeout(() => setCopied(false), 2000)
        }
    }

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent className="max-w-3xl max-h-[80vh] p-0 bg-zinc-950 border-zinc-800">
                <DialogHeader className="flex flex-row items-center justify-between px-4 pt-4 pb-2">
                    <DialogTitle className="font-mono text-sm text-zinc-400 truncate">
                        {node.path}
                    </DialogTitle>
                    {code && (
                        <Button
                            variant="ghost"
                            size="icon"
                            className="h-8 w-8 shrink-0 text-zinc-400 hover:text-zinc-200"
                            onClick={handleCopy}
                        >
                            {copied ? (
                                <Check className="h-4 w-4" />
                            ) : (
                                <Copy className="h-4 w-4" />
                            )}
                        </Button>
                    )}
                </DialogHeader>

                {code ? (
                    <ScrollArea className="max-h-[70vh]">
                        <Highlight
                            theme={themes.nightOwl}
                            code={code}
                            language={language}
                        >
                            {({
                                className,
                                style,
                                tokens,
                                getLineProps,
                                getTokenProps,
                            }) => (
                                <pre
                                    className={className}
                                    style={{
                                        ...style,
                                        margin: 0,
                                        padding: "1rem",
                                        background: "transparent",
                                    }}
                                >
                                    {tokens.map((line, i) => (
                                        <div
                                            key={i}
                                            {...getLineProps({ line })}
                                            className="text-sm leading-6 font-mono"
                                        >
                                            {line.map((token, key) => (
                                                <span
                                                    key={key}
                                                    {...getTokenProps({ token })}
                                                />
                                            ))}
                                        </div>
                                    ))}
                                </pre>
                            )}
                        </Highlight>
                    </ScrollArea>
                ) : (
                    <div className="flex flex-col items-center justify-center gap-3 py-16">
                        <FileCode className="h-10 w-10 text-zinc-600" />
                        <p className="text-zinc-500 text-sm">
                            Contenu généré à la compilation
                        </p>
                    </div>
                )}
            </DialogContent>
        </Dialog>
    )
}
