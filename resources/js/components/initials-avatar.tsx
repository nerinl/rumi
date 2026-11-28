import { cn } from '@/lib/utils';

interface InitialsAvatarProps {
    initials: string;
    size?: 'md' | 'lg';
    className?: string;
}

// TODO(post-hackaton): fase 7 aplica el fondo cantera-rosa y el texto tinta.
export default function InitialsAvatar({ initials, size = 'md', className }: InitialsAvatarProps) {
    return (
        <div
            aria-hidden="true"
            className={cn(
                'bg-secondary text-secondary-foreground flex shrink-0 items-center justify-center rounded-full font-semibold',
                size === 'lg' ? 'size-16 text-xl' : 'size-12 text-base',
                className,
            )}
        >
            {initials}
        </div>
    );
}
