import { firstStepWithError, PROFILE_SECTIONS } from '@/components/roomie-profile-fields';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import { type RoomieProfileForm, type RoomieProfileFormOptions } from '@/types/roomie';
import { Head, useForm } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';
import { type FormEventHandler } from 'react';

interface EditRoomieProfileProps {
    profile: RoomieProfileForm;
    options: RoomieProfileFormOptions;
}

const sectionId = (index: number) => `seccion-${index}`;

export default function EditRoomieProfile({ profile, options }: EditRoomieProfileProps) {
    const { data, setData, put, processing, errors } = useForm<RoomieProfileForm>(profile);

    const submit: FormEventHandler = (e) => {
        e.preventDefault();

        put(route('roomie-profile.update'), {
            onError: (serverErrors) => {
                const sectionWithError = firstStepWithError(serverErrors);

                if (sectionWithError !== null) {
                    document.getElementById(sectionId(sectionWithError))?.scrollIntoView();
                }
            },
        });
    };

    return (
        <AppLayout>
            <Head title="Mi perfil" />

            <div className="w-full max-w-[640px] space-y-8 px-4 pt-6 pb-28 md:pb-10">
                <h1 className="text-2xl font-semibold tracking-tight">Mi perfil</h1>

                <form onSubmit={submit} className="space-y-10">
                    {PROFILE_SECTIONS.map(({ title, Fields }, index) => (
                        <section key={title} id={sectionId(index)} aria-labelledby={`${sectionId(index)}-titulo`} className="scroll-mt-20 space-y-6">
                            <h2 id={`${sectionId(index)}-titulo`} className="border-b pb-2 text-xl font-semibold tracking-tight">
                                {title}
                            </h2>
                            <Fields data={data} setData={setData} errors={errors} options={options} disabled={processing} />
                        </section>
                    ))}

                    <div className="bg-background fixed inset-x-0 bottom-0 z-10 border-t p-4 md:static md:border-t-0 md:p-0">
                        <div className="mx-auto w-full max-w-[640px] md:mx-0">
                            <Button type="submit" className="h-11 w-full md:w-auto" disabled={processing}>
                                {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                Guardar cambios
                            </Button>
                        </div>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}
