import CompatibilityBadge from '@/components/compatibility-badge';
import InitialsAvatar from '@/components/initials-avatar';
import { cn } from '@/lib/utils';
import { type ProfileCard as ProfileCardData, type ProfileType } from '@/types/roomie';
import { Link } from '@inertiajs/react';

interface ProfileCardProps {
    profile: ProfileCardData;
}

const SITUATION: Record<ProfileType, string> = {
    offering_room: 'Tiene cuarto',
    seeking_room: 'Busca cuarto',
    seeking_partner: 'Busca con quién rentar',
};

const MAX_LISTED_NEIGHBORHOODS = 2;

/**
 * "en Centro Histórico, Jardín y 2 más", or "en cualquier colonia" when the list is empty.
 */
export function neighborhoodsText(neighborhoods: string[]): string {
    if (neighborhoods.length === 0) {
        return 'en cualquier colonia';
    }

    if (neighborhoods.length <= MAX_LISTED_NEIGHBORHOODS) {
        return `en ${neighborhoods.join(' y ')}`;
    }

    const rest = neighborhoods.length - MAX_LISTED_NEIGHBORHOODS;

    return `en ${neighborhoods.slice(0, MAX_LISTED_NEIGHBORHOODS).join(', ')} y ${rest} más`;
}

export function situationText(profile: Pick<ProfileCardData, 'type' | 'neighborhoods'>): string {
    return `${SITUATION[profile.type.value]} ${neighborhoodsText(profile.neighborhoods)}`;
}

export const profileCardClassName = 'bg-card text-card-foreground block rounded-2xl border p-4';

export default function ProfileCard({ profile }: ProfileCardProps) {
    return (
        <Link
            href={`/perfiles/${profile.id}`}
            prefetch
            className={cn(
                profileCardClassName,
                'hover:border-foreground/30 focus-visible:ring-ring transition-colors focus-visible:ring-2 focus-visible:outline-hidden',
            )}
        >
            <ProfileCardContent profile={profile} />
        </Link>
    );
}

/**
 * The inside of a card, without the link. The home page shows it as a static example.
 */
export function ProfileCardContent({ profile }: ProfileCardProps) {
    return (
        <>
            <div className="flex items-start gap-3">
                <InitialsAvatar initials={profile.initials} />
                <div className="min-w-0 flex-1 break-words">
                    <h2 className="text-lg leading-tight font-semibold">
                        {profile.first_name}, {profile.age}
                    </h2>
                    <p className="mt-1 text-sm">{situationText(profile)}</p>
                    <p className="text-muted-foreground text-sm">{profile.occupation}</p>
                    <p className="mt-1 text-sm font-medium">{profile.money_label}</p>
                </div>
                <CompatibilityBadge score={profile.score} label={profile.score_label} className="max-w-[6.5rem] shrink-0" />
            </div>
            {profile.highlights.length > 0 && (
                <ul className="mt-3 flex flex-wrap gap-2" aria-label="Coincidencias">
                    {profile.highlights.map((highlight) => (
                        <li key={highlight} className="bg-secondary text-secondary-foreground rounded-full px-3 py-1 text-sm">
                            {highlight}
                        </li>
                    ))}
                </ul>
            )}
        </>
    );
}
