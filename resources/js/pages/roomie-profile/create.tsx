import { firstStepWithError, PROFILE_SECTIONS } from '@/components/roomie-profile-fields';
import StepIndicator from '@/components/step-indicator';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import { type RoomieProfileForm, type RoomieProfileFormOptions } from '@/types/roomie';
import { Head, useForm } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';
import { type FormEventHandler, useEffect, useRef, useState } from 'react';

interface CreateRoomieProfileProps {
    options: RoomieProfileFormOptions;
}

const LAST_STEP = PROFILE_SECTIONS.length - 1;

export default function CreateRoomieProfile({ options }: CreateRoomieProfileProps) {
    const [step, setStep] = useState(0);
    const headingRef = useRef<HTMLHeadingElement>(null);
    const isFirstRender = useRef(true);

    /**
     * Moves the focus to the title of the new step, so keyboard and screen reader
     * users start reading it from the top instead of staying on "Siguiente".
     */
    useEffect(() => {
        if (isFirstRender.current) {
            isFirstRender.current = false;

            return;
        }

        headingRef.current?.focus();
    }, [step]);

    const { data, setData, post, processing, errors } = useForm<RoomieProfileForm>({
        type: '',
        age: '',
        gender: '',
        occupation: '',
        occupation_detail: '',
        phone: '',
        bio: '',
        budget_min: '',
        budget_max: '',
        neighborhood_ids: [],
        move_in_date: '',
        room_neighborhood_id: '',
        room_rent: '',
        room_furnished: false,
        room_private_bathroom: false,
        room_description: '',
        schedule: '',
        cleanliness: '',
        parties: '',
        guests: '',
        works_from_home: false,
        has_pets: false,
        accepts_pets: false,
        smokes: false,
        accepts_smokers: false,
        roommate_gender_preference: '',
    });

    const goToStep = (nextStep: number) => {
        setStep(nextStep);
        window.scrollTo({ top: 0 });
    };

    /**
     * "Siguiente" is a submit button so the browser checks the required inputs
     * of the visible step before moving on. Only the last step posts.
     */
    const submit: FormEventHandler = (e) => {
        e.preventDefault();

        if (step < LAST_STEP) {
            goToStep(step + 1);

            return;
        }

        post(route('roomie-profile.store'), {
            onError: (serverErrors) => {
                const stepWithError = firstStepWithError(serverErrors);

                if (stepWithError !== null) {
                    goToStep(stepWithError);
                }
            },
        });
    };

    const { title, Fields } = PROFILE_SECTIONS[step];

    return (
        <AppLayout>
            <Head title="Crea tu perfil" />

            <div className="w-full max-w-[640px] space-y-8 px-4 py-6">
                <StepIndicator current={step + 1} total={PROFILE_SECTIONS.length} />

                <h1 ref={headingRef} tabIndex={-1} className="text-2xl font-semibold tracking-tight focus:outline-hidden">
                    {title}
                </h1>

                <form onSubmit={submit} className="space-y-8">
                    <Fields data={data} setData={setData} errors={errors} options={options} disabled={processing} />

                    <div className="flex items-center justify-between gap-4">
                        {step > 0 ? (
                            <Button type="button" variant="outline" className="h-11" onClick={() => goToStep(step - 1)} disabled={processing}>
                                Atrás
                            </Button>
                        ) : (
                            <span />
                        )}

                        <Button type="submit" className="h-11" disabled={processing || (step === 0 && !data.type)}>
                            {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                            {step === LAST_STEP ? 'Guardar perfil' : 'Siguiente'}
                        </Button>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}
