import AppLogo from '@/components/app-logo';
import { ProfileCardContent, profileCardClassName } from '@/components/profile-card';
import { Button } from '@/components/ui/button';
import { type SharedData } from '@/types';
import { type ProfileCard } from '@/types/roomie';
import { Head, Link, usePage } from '@inertiajs/react';

/**
 * Static example of a card, so the product explains itself before signing up.
 */
const EXAMPLE_PROFILE: ProfileCard = {
    id: 0,
    first_name: 'Andrea',
    initials: 'AR',
    age: 27,
    type: { value: 'offering_room', label: 'Tengo cuarto' },
    occupation: 'Diseñadora gráfica',
    neighborhoods: ['Tequisquiapan'],
    money_label: 'Renta: $4,200',
    score: 88,
    score_label: 'Muy compatibles',
    highlights: ['Horarios compatibles', 'Mismo nivel de orden', 'Dentro del presupuesto'],
};

const STEPS = [
    'Llenas tu perfil de convivencia en dos minutos.',
    'Ves primero a las personas más compatibles y por qué.',
    'Si los dos marcan "Me interesa", se escriben por WhatsApp.',
];

export default function Welcome() {
    const { auth } = usePage<SharedData>().props;

    return (
        <>
            <Head title="Encuentra con quién vivir" />

            <div className="bg-background text-foreground min-h-screen">
                <div className="mx-auto w-full max-w-5xl px-4 py-6 lg:px-8">
                    <header className="flex min-h-11 items-center justify-between gap-4">
                        <span className="flex items-center">
                            <AppLogo />
                        </span>
                        {!auth.user && (
                            <Link href={route('login')} className="flex min-h-11 items-center text-sm font-medium underline-offset-4 hover:underline">
                                Ya tengo cuenta
                            </Link>
                        )}
                    </header>

                    <main className="mt-10 grid gap-12 lg:mt-20 lg:grid-cols-2 lg:items-center lg:gap-16">
                        <section className="max-w-[640px] space-y-6">
                            <h1 className="text-3xl font-semibold tracking-tight">Encuentra con quién vivir en San Luis.</h1>
                            <p className="text-muted-foreground text-lg">
                                Antes de escribirse, ves qué tan compatibles son: horarios, orden, visitas y presupuesto. También si trabajas por
                                turnos.
                            </p>
                            <div className="flex flex-wrap items-center gap-4">
                                {auth.user ? (
                                    <Button asChild className="h-11 px-6">
                                        <Link href={route('explore')}>Ir a Explorar</Link>
                                    </Button>
                                ) : (
                                    <>
                                        <Button asChild className="h-11 px-6">
                                            <Link href={route('register')}>Crear mi perfil</Link>
                                        </Button>
                                        <Link
                                            href={route('login')}
                                            className="flex min-h-11 items-center px-2 font-medium underline underline-offset-4"
                                        >
                                            Ya tengo cuenta
                                        </Link>
                                    </>
                                )}
                            </div>
                        </section>

                        <figure className="w-full max-w-[640px] space-y-3">
                            <div className={profileCardClassName}>
                                <ProfileCardContent profile={EXAMPLE_PROFILE} />
                            </div>
                            <figcaption className="text-muted-foreground text-sm">Así se ve una persona compatible contigo.</figcaption>
                        </figure>
                    </main>

                    <section aria-labelledby="como-funciona" className="mt-16 max-w-[640px] space-y-6 lg:mt-24">
                        <h2 id="como-funciona" className="text-2xl font-semibold tracking-tight">
                            Cómo funciona
                        </h2>
                        <ol className="space-y-4">
                            {STEPS.map((step, index) => (
                                <li key={step} className="flex items-start gap-4">
                                    <span
                                        aria-hidden="true"
                                        className="bg-primary text-primary-foreground flex size-8 shrink-0 items-center justify-center rounded-full font-semibold"
                                    >
                                        {index + 1}
                                    </span>
                                    <p className="pt-1">{step}</p>
                                </li>
                            ))}
                        </ol>
                    </section>
                </div>
            </div>
        </>
    );
}
