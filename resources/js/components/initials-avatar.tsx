import { cn } from '@/lib/utils';

interface InitialsAvatarProps {
    initials: string;
    size?: 'md' | 'lg';
    className?: string;
}

export default function InitialsAvatar({ initials, size = 'md', className }: InitialsAvatarProps) {
    return (
        <div
            aria-hidden="true"
            className={cn(
                'bg-cantera-rosa text-tinta font-display flex shrink-0 items-center justify-center rounded-full font-semibold',
                size === 'lg' ? 'size-16 text-xl' : 'size-12 text-base',
                className,
            )}
        >
            {initials}
        </div>
    );
}
