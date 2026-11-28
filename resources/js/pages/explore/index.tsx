import ProfileCard from '@/components/profile-card';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import { type ProfileCard as ProfileCardData } from '@/types/roomie';
import { Head, Link } from '@inertiajs/react';

interface ExploreProps {
    profiles: ProfileCardData[];
}

export default function Explore({ profiles }: ExploreProps) {
    return (
        <AppLayout>
            <Head title="Explorar" />
            <div className="w-full max-w-[640px] space-y-6 px-4 py-6">
                <header className="space-y-1">
                    <h1 className="text-2xl font-semibold tracking-tight">Compatibles contigo</h1>
                    {profiles.length > 0 && (
                        <p className="text-muted-foreground">
                            {profiles.length === 1 ? '1 perfil' : `${profiles.length} perfiles`}, del más al menos compatible
                        </p>
                    )}
                </header>

                {profiles.length > 0 ? (
                    <ul className="space-y-4">
                        {profiles.map((profile) => (
                            <li key={profile.id}>
                                <ProfileCard profile={profile} />
                            </li>
                        ))}
                    </ul>
                ) : (
                    <div className="bg-card space-y-4 rounded-2xl border p-6">
                        <p>Todavía no hay perfiles que encajen contigo. Prueba agregar más colonias o ampliar tu presupuesto.</p>
                        <Button asChild className="h-11">
                            <Link href="/mi-perfil">Editar mi perfil</Link>
                        </Button>
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
