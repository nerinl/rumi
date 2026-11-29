import { cn } from '@/lib/utils';

interface CompatibilityBadgeProps {
    score: number;
    label: string;
    size?: 'md' | 'lg';
    className?: string;
}

/**
 * The percentage and its label. "md" goes on white cards, in huasteca. "lg" goes on
 * the cantera-rosa block of the detail, in tinta: huasteca on cantera-rosa is only 2.8:1.
 */
export default function CompatibilityBadge({ score, label, size = 'md', className }: CompatibilityBadgeProps) {
    const large = size === 'lg';

    return (
        <div className={cn('flex flex-col', large ? 'items-start' : 'items-end text-right', className)}>
            <p className={cn('font-display leading-none font-bold tracking-tight', large ? 'text-tinta' : 'text-primary')}>
                <span className={large ? 'text-[56px]' : 'text-3xl'}>{score}</span>
                <span className={large ? 'text-2xl' : 'text-base'}>%</span>
            </p>
            <p className={cn('font-medium', large ? 'mt-2 text-xl' : 'text-muted-foreground mt-1 text-sm')}>{label}</p>
        </div>
    );
}
