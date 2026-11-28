import { cn } from '@/lib/utils';

interface CompatibilityBadgeProps {
    score: number;
    label: string;
    size?: 'md' | 'lg';
    className?: string;
}

/**
 * The percentage and its label. "md" goes on the cards, "lg" in the detail block.
 */
export default function CompatibilityBadge({ score, label, size = 'md', className }: CompatibilityBadgeProps) {
    const large = size === 'lg';

    return (
        <div className={cn('flex flex-col', large ? 'items-start' : 'items-end text-right', className)}>
            <p className="text-primary leading-none font-bold tracking-tight">
                <span className={large ? 'text-[56px]' : 'text-3xl'}>{score}</span>
                <span className={large ? 'text-2xl' : 'text-base'}>%</span>
            </p>
            <p className={cn('font-medium', large ? 'mt-2 text-xl' : 'text-muted-foreground mt-1 text-sm')}>{label}</p>
        </div>
    );
}
