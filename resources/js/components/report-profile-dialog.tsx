import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import { type Option } from '@/types/roomie';
import { useForm } from '@inertiajs/react';
import { type FormEvent, useState } from 'react';

interface ReportProfileDialogProps {
    profileId: number;
    name: string;
    reasons: Option[];
}

type ReportForm = {
    reason: string;
    details: string;
};

// TODO(post-hackaton): extraer junto con el de roomie-profile-fields a un componente Textarea.
const textareaClassName =
    'flex min-h-24 w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background placeholder:text-muted-foreground focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm';

export default function ReportProfileDialog({ profileId, name, reasons }: ReportProfileDialogProps) {
    const [open, setOpen] = useState(false);
    const { data, setData, post, processing, errors, reset, clearErrors } = useForm<ReportForm>({
        reason: '',
        details: '',
    });

    const handleOpenChange = (value: boolean) => {
        setOpen(value);

        if (!value) {
            reset();
            clearErrors();
        }
    };

    const submit = (event: FormEvent) => {
        event.preventDefault();
        post(route('profiles.report', profileId), { preserveScroll: true });
    };

    return (
        <Dialog open={open} onOpenChange={handleOpenChange}>
            <DialogTrigger asChild>
                <Button type="button" variant="link" className="text-destructive h-11 px-0">
                    Reportar perfil
                </Button>
            </DialogTrigger>
            <DialogContent className="max-h-[calc(100dvh-2rem)] max-w-[calc(100%-2rem)] overflow-y-auto rounded-2xl sm:max-w-lg">
                <form onSubmit={submit} className="grid gap-6">
                    <DialogHeader className="pr-10 text-left">
                        <DialogTitle className="text-xl">Reportar a {name}</DialogTitle>
                        <DialogDescription>Ya no verás este perfil después de enviar el reporte.</DialogDescription>
                    </DialogHeader>

                    <fieldset className="grid gap-2">
                        <legend className="mb-2 text-sm leading-none font-medium">Motivo</legend>
                        <ToggleGroup
                            type="single"
                            variant="outline"
                            value={data.reason}
                            onValueChange={(value) => value && setData('reason', value)}
                            className="flex-col items-stretch gap-2"
                            disabled={processing}
                        >
                            {reasons.map((reason) => (
                                <ToggleGroupItem
                                    key={reason.value}
                                    value={reason.value}
                                    className="data-[state=on]:border-destructive data-[state=on]:ring-destructive h-11 justify-start rounded-md px-4 text-left data-[state=on]:bg-transparent data-[state=on]:ring-1"
                                >
                                    {reason.label}
                                </ToggleGroupItem>
                            ))}
                        </ToggleGroup>
                        <InputError message={errors.reason} />
                    </fieldset>

                    <div className="grid gap-2">
                        <Label htmlFor="report-details">
                            Detalles <span className="text-muted-foreground font-normal">(opcional)</span>
                        </Label>
                        <textarea
                            id="report-details"
                            maxLength={500}
                            value={data.details}
                            onChange={(event) => setData('details', event.target.value)}
                            disabled={processing}
                            className={textareaClassName}
                        />
                        <InputError message={errors.details} />
                    </div>

                    <DialogFooter className="gap-3 sm:gap-2">
                        <Button type="button" variant="outline" className="h-11" onClick={() => handleOpenChange(false)}>
                            Cancelar
                        </Button>
                        <Button type="submit" variant="destructive" className="h-11" disabled={processing}>
                            Enviar reporte
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    );
}
