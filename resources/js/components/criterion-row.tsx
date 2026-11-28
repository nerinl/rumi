import { cn } from '@/lib/utils';
import { type ScaleComparison } from '@/types/roomie';

interface CriterionRowProps {
    scale: ScaleComparison;
    otherName: string;
}

const POINTS = [1, 2, 3, 4, 5];

/**
 * A 5-point track with two markers: "Tú" above and the other person below,
 * so it is clear at a glance where they meet.
 */
export default function CriterionRow({ scale, otherName }: CriterionRowProps) {
    const columnLabel = (point: number, value: number, text: string, className: string) => (
        <div className="flex justify-center">
            {point === value && <span className={cn('text-xs font-semibold whitespace-nowrap', className)}>{text}</span>}
        </div>
    );

    return (
        <div className="space-y-2">
            <p className="font-medium">{scale.label}</p>
            <p className="sr-only">
                Tú: {scale.viewer} de 5. {otherName}: {scale.other} de 5. Donde 1 es "{scale.min_label}" y 5 es "{scale.max_label}".
            </p>

            <div aria-hidden="true" className="space-y-1">
                <div className="grid h-4 grid-cols-5">
                    {POINTS.map((point) => (
                        <div key={point}>{columnLabel(point, scale.viewer, 'Tú', 'text-primary')}</div>
                    ))}
                </div>

                <div className="relative grid grid-cols-5">
                    <div className="bg-border absolute inset-x-[10%] top-1/2 h-0.5 -translate-y-1/2" />
                    {POINTS.map((point) => {
                        const isViewer = point === scale.viewer;
                        const isOther = point === scale.other;

                        return (
                            <div key={point} className="relative flex justify-center">
                                <span
                                    className={cn(
                                        'size-4 rounded-full border-2',
                                        isViewer && isOther && 'bg-primary border-foreground ring-primary ring-2 ring-offset-2',
                                        isViewer && !isOther && 'bg-primary border-primary',
                                        !isViewer && isOther && 'bg-foreground border-foreground',
                                        !isViewer && !isOther && 'bg-background border-border',
                                    )}
                                />
                            </div>
                        );
                    })}
                </div>

                <div className="grid h-4 grid-cols-5">
                    {POINTS.map((point) => (
                        <div key={point}>{columnLabel(point, scale.other, otherName, 'text-foreground')}</div>
                    ))}
                </div>
            </div>

            <div aria-hidden="true" className="text-muted-foreground flex justify-between gap-4 text-xs">
                <span>{scale.min_label}</span>
                <span className="text-right">{scale.max_label}</span>
            </div>
        </div>
    );
}
