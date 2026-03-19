export type FileType = "php" | "yml" | "yaml" | "twig" | "js" | "css" | "json" | "md"

export type FileTag = "api" | "cqrs" | "hook" | "entity" | "new"

export interface FileTreeNode {
    name: string
    path: string
    type: "file" | "folder"
    fileType?: FileType
    tags?: FileTag[]
    children?: FileTreeNode[]
    isNew?: boolean
}
