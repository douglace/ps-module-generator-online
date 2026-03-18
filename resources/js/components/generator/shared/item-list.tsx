import { cn } from '@/lib/utils';
import { Button } from '@/components/ui/button';
import { Package, Plus } from 'lucide-react';

interface ItemListProps<T extends { id: string }> {
    items: T[];
    selectedId: string | null;
    onSelect: (id: string) => void;
    onAdd: () => void;
    renderItem: (item: T) => {
        id: string;
        label: string;
        sublabel?: string;
        badges?: { text: string; variant?: string }[];
    };
    emptyLabel: string;
    addLabel: string;
}

export function ItemList<T extends { id: string }>({
    items,
    selectedId,
    onSelect,
    onAdd,
    renderItem,
    emptyLabel,
    addLabel,
}: ItemListProps<T>) {
    if (items.length === 0) {
        return (
            <div className="flex flex-col items-center justify-center rounded-lg border border-dashed border-zinc-700 px-4 py-8 text-center">
                <Package className="mb-3 h-8 w-8 text-zinc-600" />
                <p className="mb-3 text-sm text-zinc-500">{emptyLabel}</p>
                <Button
                    variant="outline"
                    size="sm"
                    onClick={onAdd}
                    className="border-violet-500/50 text-violet-400 hover:bg-violet-500/10 hover:text-violet-300"
                >
                    <Plus className="mr-1.5 h-3.5 w-3.5" />
                    {addLabel}
                </Button>
            </div>
        );
    }

    return (
        <div className="flex flex-col gap-px">
            <Button
                variant="ghost"
                size="sm"
                onClick={onAdd}
                className="mb-1 h-7 justify-start gap-1.5 px-2 text-xs text-zinc-400 hover:bg-zinc-800/50 hover:text-violet-400"
            >
                <Plus className="h-3.5 w-3.5" />
                {addLabel}
            </Button>

            <div className="flex flex-col gap-px">
                {items.map((item) => {
                    const rendered = renderItem(item);
                    const isSelected = selectedId === rendered.id;

                    return (
                        <button
                            key={rendered.id}
                            type="button"
                            onClick={() => onSelect(rendered.id)}
                            className={cn(
                                'group flex w-full items-center gap-2 rounded-md px-2.5 py-1.5 text-left text-sm transition-colors',
                                isSelected
                                    ? 'border-l-2 border-l-violet-500 bg-zinc-800 pl-2 text-white'
                                    : 'border-l-2 border-l-transparent text-zinc-300 hover:bg-zinc-800/50',
                            )}
                        >
                            <div className="min-w-0 flex-1">
                                <div className="truncate font-medium">
                                    {rendered.label}
                                </div>
                                {rendered.sublabel && (
                                    <div className="truncate text-xs text-zinc-500">
                                        {rendered.sublabel}
                                    </div>
                                )}
                            </div>

                            {rendered.badges && rendered.badges.length > 0 && (
                                <div className="flex shrink-0 items-center gap-1">
                                    {rendered.badges.map((badge, i) => (
                                        <span
                                            key={i}
                                            className={cn(
                                                'rounded px-1.5 py-0.5 text-[10px] font-medium leading-none',
                                                badge.variant === 'violet'
                                                    ? 'bg-violet-500/15 text-violet-400'
                                                    : badge.variant === 'blue'
                                                      ? 'bg-blue-500/15 text-blue-400'
                                                      : badge.variant === 'amber'
                                                        ? 'bg-amber-500/15 text-amber-400'
                                                        : badge.variant === 'green'
                                                          ? 'bg-green-500/15 text-green-400'
                                                          : 'bg-zinc-700/50 text-zinc-400',
                                            )}
                                        >
                                            {badge.text}
                                        </span>
                                    ))}
                                </div>
                            )}
                        </button>
                    );
                })}
            </div>
        </div>
    );
}
