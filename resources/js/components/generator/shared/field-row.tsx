import { cn } from '@/lib/utils';
import { X } from 'lucide-react';

interface FieldRowProps {
    name: string;
    type: string;
    badges?: { text: string; icon?: React.ReactNode }[];
    onRemove: () => void;
    onClick?: () => void;
}

const typeColorMap: Record<string, string> = {
    string: 'bg-zinc-600/30 text-zinc-300',
    integer: 'bg-blue-500/15 text-blue-400',
    boolean: 'bg-amber-500/15 text-amber-400',
    html: 'bg-purple-500/15 text-purple-400',
    text: 'bg-green-500/15 text-green-400',
    date: 'bg-orange-500/15 text-orange-400',
    decimal: 'bg-cyan-500/15 text-cyan-400',
    enum: 'bg-pink-500/15 text-pink-400',
};

export function FieldRow({
    name,
    type,
    badges,
    onRemove,
    onClick,
}: FieldRowProps) {
    const typeColor = typeColorMap[type] ?? 'bg-zinc-600/30 text-zinc-300';

    return (
        <div
            role={onClick ? 'button' : undefined}
            tabIndex={onClick ? 0 : undefined}
            onClick={onClick}
            onKeyDown={
                onClick
                    ? (e) => {
                          if (e.key === 'Enter' || e.key === ' ') {
                              e.preventDefault();
                              onClick();
                          }
                      }
                    : undefined
            }
            className={cn(
                'group flex h-8 items-center gap-2 rounded-md px-2.5 transition-colors',
                onClick
                    ? 'cursor-pointer hover:bg-zinc-800/50'
                    : 'hover:bg-zinc-800/30',
            )}
        >
            <span className="min-w-0 flex-shrink truncate font-mono text-sm text-zinc-200">
                {name}
            </span>

            <span
                className={cn(
                    'shrink-0 rounded px-1.5 py-0.5 text-[10px] font-medium leading-none',
                    typeColor,
                )}
            >
                {type}
            </span>

            {badges &&
                badges.map((badge, i) => (
                    <span
                        key={i}
                        className="flex shrink-0 items-center gap-1 rounded bg-zinc-700/40 px-1.5 py-0.5 text-[10px] font-medium leading-none text-zinc-400"
                    >
                        {badge.icon && (
                            <span className="h-2.5 w-2.5 [&>svg]:h-full [&>svg]:w-full">
                                {badge.icon}
                            </span>
                        )}
                        {badge.text}
                    </span>
                ))}

            <div className="flex-1" />

            <button
                type="button"
                onClick={(e) => {
                    e.stopPropagation();
                    onRemove();
                }}
                className="flex h-5 w-5 shrink-0 items-center justify-center rounded text-zinc-600 opacity-0 transition-all hover:bg-zinc-700 hover:text-zinc-300 group-hover:opacity-100"
                aria-label={`Remove ${name}`}
            >
                <X className="h-3 w-3" />
            </button>
        </div>
    );
}
