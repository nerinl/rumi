import AppLayout from '@/layouts/app-layout';
import { Head } from '@inertiajs/react';

interface PlaceholderProps {
    title: string;
}

// TODO(post-hackaton): página temporal para Matches y Mi perfil hasta las fases 6 y 7. Borrarla después.
export default function Placeholder({ title }: PlaceholderProps) {
    return (
        <AppLayout>
            <Head title={title} />
            <div className="w-full max-w-[640px] px-4 py-6">
                <h1 className="text-2xl font-semibold tracking-tight">{title}</h1>
            </div>
        </AppLayout>
    );
}
