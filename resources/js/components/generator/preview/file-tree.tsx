import { ScrollArea } from "@/components/ui/scroll-area"
import { FileTreeNodeComponent } from "./file-tree-node"
import type { FileTreeNode } from "./types"

interface FileTreeProps {
    tree: FileTreeNode[]
    onFileClick: (node: FileTreeNode) => void
}

export function FileTree({ tree, onFileClick }: FileTreeProps) {
    return (
        <ScrollArea className="h-full">
            <div className="p-3 space-y-0.5">
                {tree.map((node) => (
                    <FileTreeNodeComponent
                        key={node.path}
                        node={node}
                        onFileClick={onFileClick}
                    />
                ))}
            </div>
        </ScrollArea>
    )
}
