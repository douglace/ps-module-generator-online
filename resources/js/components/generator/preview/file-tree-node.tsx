import { useState } from "react"
import { ChevronRight } from "lucide-react"
import { cn } from "@/lib/utils"
import { FileIcon } from "./file-icon"
import { FileTagBadge } from "./file-tag"
import type { FileTreeNode } from "./types"

interface FileTreeNodeProps {
    node: FileTreeNode
    depth?: number
    onFileClick: (node: FileTreeNode) => void
}

export function FileTreeNodeComponent({
    node,
    depth = 0,
    onFileClick,
}: FileTreeNodeProps) {
    const [open, setOpen] = useState(depth === 0)

    const isFolder = node.type === "folder"
    const paddingLeft = depth * 12

    if (isFolder) {
        return (
            <div>
                <button
                    type="button"
                    onClick={() => setOpen((prev) => !prev)}
                    className={cn(
                        "flex w-full items-center gap-1.5 py-1 px-1.5 hover:bg-zinc-800/50 rounded",
                        node.isNew &&
                            "animate-in slide-in-from-left-2 fade-in-0 duration-300",
                    )}
                    style={{ paddingLeft }}
                >
                    <ChevronRight
                        className={cn(
                            "h-3 w-3 text-zinc-500 transition-transform duration-200",
                            open && "rotate-90",
                        )}
                    />
                    <FileIcon
                        nodeType="folder"
                        isOpen={open}
                    />
                    <span className="text-sm text-zinc-300 truncate">
                        {node.name}
                    </span>
                </button>

                <div
                    className={cn(
                        "grid transition-[grid-template-rows] duration-200",
                        open ? "grid-rows-[1fr]" : "grid-rows-[0fr]",
                    )}
                >
                    <div className="overflow-hidden">
                        {node.children?.map((child) => (
                            <FileTreeNodeComponent
                                key={child.path}
                                node={child}
                                depth={depth + 1}
                                onFileClick={onFileClick}
                            />
                        ))}
                    </div>
                </div>
            </div>
        )
    }

    return (
        <button
            type="button"
            onClick={() => onFileClick(node)}
            className={cn(
                "flex w-full items-center gap-1.5 py-1 px-1.5 cursor-pointer hover:bg-zinc-800/50 rounded",
                node.isNew &&
                    "animate-in slide-in-from-left-2 fade-in-0 duration-300",
            )}
            style={{ paddingLeft: paddingLeft + 16 }}
        >
            <FileIcon
                nodeType="file"
                fileType={node.fileType}
            />
            <span className="text-sm text-zinc-300 truncate">
                {node.name}
            </span>
            {node.tags?.map((tag) => (
                <FileTagBadge key={tag} tag={tag} />
            ))}
        </button>
    )
}
