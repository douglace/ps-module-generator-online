import { cn } from '@/lib/utils';

interface SectionHeaderProps {
    title: string;
    count?: number;
    actions?: React.ReactNode;
}

export function SectionHeader({ title, count, actions }: SectionHeaderProps) {
    return (
        <div className="flex items-center gap-2">
            <h3 className="text-sm font-medium uppercase tracking-wider text-zinc-400">
                {title}
            </h3>

            {count !== undefined && (
                <span className="inline-flex h-5 min-w-5 items-center justify-center rounded-md bg-zinc-800 px-1.5 text-[11px] font-medium tabular-nums text-zinc-400">
                    {count}
                </span>
            )}

            <div className="flex-1" />

            {actions && (
                <div className="flex items-center gap-1">{actions}</div>
            )}
        </div>
    );
}
