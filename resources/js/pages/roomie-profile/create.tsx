import { AboutFields, firstStepWithError, HousingFields, LifestyleFields, ProfileTypeFields } from '@/components/roomie-profile-fields';
import StepIndicator from '@/components/step-indicator';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import { type RoomieProfileForm, type RoomieProfileFormOptions } from '@/types/roomie';
import { Head, useForm } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';
import { type FormEventHandler, useState } from 'react';

interface CreateRoomieProfileProps {
    options: RoomieProfileFormOptions;
}

const STEP_TITLES = ['¿Qué buscas?', 'Sobre ti', 'Vivienda', 'Convivencia'];

const LAST_STEP = STEP_TITLES.length - 1;

export default function CreateRoomieProfile({ options }: CreateRoomieProfileProps) {
    const [step, setStep] = useState(0);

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

    const fieldProps = { data, setData, errors, options, disabled: processing };

    return (
        <AppLayout>
            <Head title="Crea tu perfil" />

            <div className="w-full max-w-[640px] space-y-8 px-4 py-6">
                <StepIndicator current={step + 1} total={STEP_TITLES.length} />

                <h1 className="text-2xl font-semibold tracking-tight">{STEP_TITLES[step]}</h1>

                <form onSubmit={submit} className="space-y-8">
                    {step === 0 && <ProfileTypeFields {...fieldProps} />}
                    {step === 1 && <AboutFields {...fieldProps} />}
                    {step === 2 && <HousingFields {...fieldProps} />}
                    {step === 3 && <LifestyleFields {...fieldProps} />}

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
