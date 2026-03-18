import { cn } from '@/lib/utils';
import { Button } from '@/components/ui/button';

interface EmptyStateProps {
    icon?: React.ReactNode;
    title: string;
    description?: string;
    action?: { label: string; onClick: () => void };
}

export function EmptyState({ icon, title, description, action }: EmptyStateProps) {
    return (
        <div className="flex flex-col items-center justify-center rounded-lg border border-dashed border-zinc-700/70 px-6 py-10 text-center">
            {icon && (
                <div className="mb-3 text-zinc-600 [&>svg]:h-8 [&>svg]:w-8">
                    {icon}
                </div>
            )}

            <h3 className="text-sm font-medium text-zinc-400">{title}</h3>

            {description && (
                <p className="mt-1 max-w-[280px] text-xs leading-relaxed text-zinc-500">
                    {description}
                </p>
            )}

            {action && (
                <Button
                    variant="outline"
                    size="sm"
                    onClick={action.onClick}
                    className="mt-4 border-violet-500/50 text-violet-400 hover:bg-violet-500/10 hover:text-violet-300"
                >
                    {action.label}
                </Button>
            )}
        </div>
    );
}
