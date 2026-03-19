import { useEffect, useRef, useState } from "react"
import { Search } from "lucide-react"

import { Input } from "@/components/ui/input"

interface TemplateSearchProps {
    value: string
    onChange: (value: string) => void
}

export function TemplateSearch({ value, onChange }: TemplateSearchProps) {
    const inputRef = useRef<HTMLInputElement>(null)
    const [localValue, setLocalValue] = useState(value)
    const timerRef = useRef<ReturnType<typeof setTimeout>>(null)

    useEffect(() => {
        setLocalValue(value)
    }, [value])

    function handleChange(e: React.ChangeEvent<HTMLInputElement>) {
        const next = e.target.value
        setLocalValue(next)

        if (timerRef.current) clearTimeout(timerRef.current)
        timerRef.current = setTimeout(() => onChange(next), 150)
    }

    useEffect(() => {
        return () => {
            if (timerRef.current) clearTimeout(timerRef.current)
        }
    }, [])

    useEffect(() => {
        function handleKeyDown(e: KeyboardEvent) {
            if (
                e.key === "/" &&
                !e.metaKey &&
                !e.ctrlKey &&
                document.activeElement !== inputRef.current
            ) {
                e.preventDefault()
                inputRef.current?.focus()
            }
        }
        document.addEventListener("keydown", handleKeyDown)
        return () => document.removeEventListener("keydown", handleKeyDown)
    }, [])

    return (
        <div className="relative">
            <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-500" />
            <Input
                ref={inputRef}
                value={localValue}
                onChange={handleChange}
                placeholder="Rechercher un template..."
                className="h-9 border-zinc-700 bg-zinc-800/50 pl-9 pr-8 text-sm text-zinc-100 placeholder:text-zinc-500 focus-visible:ring-violet-500"
            />
            <kbd className="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 rounded border border-zinc-700 bg-zinc-800 px-1.5 text-[10px] text-zinc-500">
                /
            </kbd>
        </div>
    )
}
