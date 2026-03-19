import {
    FileCode,
    FileJson,
    FileText,
    Folder,
    FolderOpen,
    Palette,
} from "lucide-react"
import { cn } from "@/lib/utils"
import type { FileType } from "./types"

interface FileIconProps {
    fileType?: FileType
    nodeType: "file" | "folder"
    isOpen?: boolean
    className?: string
}

const fileTypeIconMap: Record<
    string,
    { icon: typeof FileCode; className: string }
> = {
    php: { icon: FileCode, className: "text-violet-400" },
    yml: { icon: FileJson, className: "text-amber-400" },
    yaml: { icon: FileJson, className: "text-amber-400" },
    twig: { icon: FileText, className: "text-emerald-400" },
    js: { icon: FileCode, className: "text-orange-400" },
    css: { icon: Palette, className: "text-blue-400" },
    json: { icon: FileJson, className: "text-yellow-400" },
    md: { icon: FileText, className: "text-zinc-400" },
}

export function FileIcon({ fileType, nodeType, isOpen, className }: FileIconProps) {
    const baseClass = "h-4 w-4"

    if (nodeType === "folder") {
        if (isOpen) {
            return <FolderOpen className={cn(baseClass, "text-violet-400", className)} />
        }
        return <Folder className={cn(baseClass, "text-zinc-500", className)} />
    }

    if (fileType && fileType in fileTypeIconMap) {
        const { icon: Icon, className: iconColor } = fileTypeIconMap[fileType]
        return <Icon className={cn(baseClass, iconColor, className)} />
    }

    return <FileText className={cn(baseClass, "text-zinc-500", className)} />
}
