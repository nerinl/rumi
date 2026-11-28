interface StepIndicatorProps {
    current: number;
    total: number;
}

export default function StepIndicator({ current, total }: StepIndicatorProps) {
    return (
        <div className="space-y-2">
            <p className="text-muted-foreground text-sm">
                Paso {current} de {total}
            </p>
            <div
                className="bg-muted h-2 w-full overflow-hidden rounded-full"
                role="progressbar"
                aria-valuemin={1}
                aria-valuemax={total}
                aria-valuenow={current}
                aria-label={`Paso ${current} de ${total}`}
            >
                <div className="bg-primary h-full rounded-full transition-[width]" style={{ width: `${(current / total) * 100}%` }} />
            </div>
        </div>
    );
}
