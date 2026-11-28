import AppLayout from '@/layouts/app-layout';
import { Head } from '@inertiajs/react';

// TODO(post-hackaton): página temporal; la fase 5 la reemplaza con el feed de compatibilidad.
export default function Explore() {
    return (
        <AppLayout>
            <Head title="Explorar" />
            <div className="w-full max-w-[640px] px-4 py-6">
                <h1 className="text-2xl font-semibold tracking-tight">Explorar</h1>
            </div>
        </AppLayout>
    );
}
