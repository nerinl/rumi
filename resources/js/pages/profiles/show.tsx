import CompatibilityBadge from '@/components/compatibility-badge';
import CriterionRow from '@/components/criterion-row';
import InitialsAvatar from '@/components/initials-avatar';
import { situationText } from '@/components/profile-card';
import ReportProfileDialog from '@/components/report-profile-dialog';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import { cn } from '@/lib/utils';
import { type CriterionKind, type Option, type ProfileDetail } from '@/types/roomie';
import { Head, Link, useForm } from '@inertiajs/react';

interface ProfileShowProps {
    profile: ProfileDetail;
    report_reasons: Option[];
}

/**
 * primary is huasteca, muted-foreground is piedra and destructive is xoconostle (resources/css/app.css).
 */
const KIND_STYLES: Record<CriterionKind, { text: string; bar: string; label: string }> = {
    strength: { text: 'text-primary', bar: 'bg-primary', label: 'Coinciden' },
    neutral: { text: 'text-muted-foreground', bar: 'bg-muted-foreground', label: 'Parecido' },
    difference: { text: 'text-destructive', bar: 'bg-destructive', label: 'Diferencia' },
};

const pointsFormat = new Intl.NumberFormat('es-MX', { maximumFractionDigits: 2 });

function Section({ title, children }: { title: string; children: React.ReactNode }) {
    return (
        <section className="space-y-4">
            <h2 className="text-xl font-semibold tracking-tight">{title}</h2>
            {children}
        </section>
    );
}

function DetailRow({ label, children }: { label: string; children: React.ReactNode }) {
    return (
        <div className="flex justify-between gap-4 border-b py-2 last:border-b-0">
            <dt className="text-muted-foreground">{label}</dt>
            <dd className="text-right font-medium">{children}</dd>
        </div>
    );
}

export default function ProfileShow({ profile, report_reasons }: ProfileShowProps) {
    const name = profile.first_name;
    const interest = useForm({});

    const markInterest = () => {
        interest.post(route('profiles.interest', profile.id));
    };

    return (
        <AppLayout>
            <Head title={name} />
            <div className="w-full max-w-[640px] space-y-8 px-4 pt-4 pb-28 md:pb-0">
                <Link
                    href="/explorar"
                    className="text-muted-foreground hover:text-foreground inline-flex min-h-11 items-center text-sm underline-offset-4 hover:underline"
                >
                    Volver a Explorar
                </Link>

                <header className="flex items-start gap-4">
                    <InitialsAvatar initials={profile.initials} size="lg" />
                    <div className="min-w-0 space-y-1">
                        <h1 className="text-2xl leading-tight font-semibold tracking-tight">
                            {name}, {profile.age}
                        </h1>
                        <p>{profile.occupation}</p>
                        <p className="text-muted-foreground text-sm">{situationText(profile)}</p>
                        {profile.room === null && (
                            <p className="text-muted-foreground text-sm">
                                {profile.money_label}. {profile.move_in_label}.
                            </p>
                        )}
                    </div>
                </header>

                <section aria-label="Compatibilidad" className="bg-cantera-rosa text-tinta space-y-4 rounded-2xl p-5">
                    <CompatibilityBadge score={profile.score} label={profile.score_label} size="lg" />
                    <p className="leading-relaxed">{profile.explanation}</p>
                </section>

                <Section title="Cómo conviven">
                    <div className="space-y-6">
                        {profile.comparison.scales.map((scale) => (
                            <CriterionRow key={scale.key} scale={scale} otherName={name} />
                        ))}
                    </div>
                    <dl className="bg-card rounded-2xl border px-4 py-2">
                        {profile.comparison.facts.map((fact) => (
                            <div key={fact.key} className="border-b py-3 last:border-b-0">
                                <dt className="font-medium">{fact.label}</dt>
                                <dd className="text-muted-foreground text-sm">
                                    Tú: {fact.viewer}. {name}: {fact.other}.
                                </dd>
                            </div>
                        ))}
                    </dl>
                    <dl className="text-sm">
                        {profile.lifestyle.map((item) => (
                            <DetailRow key={item.label} label={item.label}>
                                {item.value}
                            </DetailRow>
                        ))}
                    </dl>
                </Section>

                {profile.room && (
                    <Section title="Su cuarto">
                        <dl className="bg-card rounded-2xl border px-4 py-2">
                            <DetailRow label="Colonia">{profile.room.neighborhood}</DetailRow>
                            <DetailRow label="Renta">{profile.room.rent_label}</DetailRow>
                            <DetailRow label="Amueblado">{profile.room.furnished ? 'Sí' : 'No'}</DetailRow>
                            <DetailRow label="Baño propio">{profile.room.private_bathroom ? 'Sí' : 'No'}</DetailRow>
                        </dl>
                        {profile.room.description && <p className="leading-relaxed">{profile.room.description}</p>}
                        <p className="font-medium">{profile.move_in_label}</p>
                    </Section>
                )}

                {profile.bio && (
                    <Section title={`Sobre ${name}`}>
                        <p className="leading-relaxed">{profile.bio}</p>
                    </Section>
                )}

                <Section title="Desglose del puntaje">
                    <ul className="space-y-4">
                        {profile.breakdown.map((criterion) => {
                            const style = KIND_STYLES[criterion.kind];

                            return (
                                <li key={criterion.key} className="space-y-1.5">
                                    <div className="flex items-baseline justify-between gap-4">
                                        <span className="font-medium">{criterion.label}</span>
                                        <span className={cn('text-sm font-semibold whitespace-nowrap', style.text)}>
                                            {style.label}: {pointsFormat.format(criterion.points)} de {criterion.weight}
                                        </span>
                                    </div>
                                    <div className="bg-muted h-2 overflow-hidden rounded-full" aria-hidden="true">
                                        <div className={cn('h-full rounded-full', style.bar)} style={{ width: `${criterion.factor * 100}%` }} />
                                    </div>
                                    <p className="text-muted-foreground text-sm">{criterion.sentence}</p>
                                </li>
                            );
                        })}
                    </ul>
                </Section>

                <ReportProfileDialog profileId={profile.id} name={name} reasons={report_reasons} />
            </div>

            <div className="bg-background fixed inset-x-0 bottom-0 z-10 border-t p-4 md:static md:border-t-0 md:p-0">
                <div className="mx-auto w-full max-w-[640px] md:mx-0 md:px-4 md:pb-10">
                    <Button type="button" className="h-11 w-full" disabled={profile.already_interested || interest.processing} onClick={markInterest}>
                        {profile.already_interested ? 'Ya te interesa' : 'Me interesa'}
                    </Button>
                </div>
            </div>
        </AppLayout>
    );
}
