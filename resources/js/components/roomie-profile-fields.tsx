import InputError from '@/components/input-error';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group';
import { cn } from '@/lib/utils';
import { type RoomieProfileForm, type RoomieProfileFormOptions } from '@/types/roomie';
import { type ComponentType, type ReactNode } from 'react';

/**
 * Fields of the roomie profile, grouped in sections. The questionnaire shows one
 * section per step; the edit page shows all of them at once.
 */

export interface RoomieProfileFieldsProps {
    data: RoomieProfileForm;
    setData: <K extends keyof RoomieProfileForm>(key: K, value: RoomieProfileForm[K]) => void;
    errors: Partial<Record<string, string>>;
    options: RoomieProfileFormOptions;
    disabled?: boolean;
}

/**
 * Fields of each section, used to jump to the first section with a server error.
 */
export const STEP_FIELDS: (keyof RoomieProfileForm)[][] = [
    ['type'],
    ['age', 'gender', 'occupation', 'occupation_detail', 'phone', 'bio'],
    [
        'budget_min',
        'budget_max',
        'neighborhood_ids',
        'move_in_date',
        'room_neighborhood_id',
        'room_rent',
        'room_furnished',
        'room_private_bathroom',
        'room_description',
    ],
    [
        'schedule',
        'cleanliness',
        'parties',
        'guests',
        'works_from_home',
        'has_pets',
        'accepts_pets',
        'smokes',
        'accepts_smokers',
        'roommate_gender_preference',
    ],
];

/**
 * Index of the first section that contains an error, or null. "neighborhood_ids.3"
 * counts as an error of "neighborhood_ids".
 */
export function firstStepWithError(errors: Partial<Record<string, string>>): number | null {
    const fields = Object.keys(errors).map((key) => key.split('.')[0]);
    const index = STEP_FIELDS.findIndex((stepFields) => stepFields.some((field) => fields.includes(field)));

    return index === -1 ? null : index;
}

const textareaClassName =
    'flex min-h-24 w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background placeholder:text-muted-foreground focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm';

const choiceClassName =
    'h-11 data-[state=on]:border-primary data-[state=on]:bg-primary data-[state=on]:text-primary-foreground hover:data-[state=on]:bg-primary/90 hover:data-[state=on]:text-primary-foreground';

function Field({ children }: { children: ReactNode }) {
    return <div className="grid gap-2">{children}</div>;
}

function Help({ children }: { children: ReactNode }) {
    return <p className="text-muted-foreground text-sm">{children}</p>;
}

function Optional() {
    return <span className="text-muted-foreground font-normal"> (opcional)</span>;
}

/**
 * A group of related controls (ToggleGroup, checkboxes) labelled by a legend.
 */
function FieldSet({
    legend,
    hideLegend = false,
    help,
    error,
    children,
}: {
    legend: ReactNode;
    hideLegend?: boolean;
    help?: ReactNode;
    error?: string;
    children: ReactNode;
}) {
    return (
        <fieldset className="grid gap-2">
            <legend className={cn('mb-2 text-sm leading-none font-medium', hideLegend && 'sr-only')}>{legend}</legend>
            {children}
            {help && <Help>{help}</Help>}
            <InputError message={error} />
        </fieldset>
    );
}

function CheckboxField({
    id,
    label,
    checked,
    onCheckedChange,
    disabled,
}: {
    id: string;
    label: string;
    checked: boolean;
    onCheckedChange: (checked: boolean) => void;
    disabled?: boolean;
}) {
    return (
        <div className="flex items-center gap-3">
            <Checkbox id={id} checked={checked} onCheckedChange={(value) => onCheckedChange(value === true)} disabled={disabled} />
            {/* The label fills the row, so the whole row is a 44 px tap area. */}
            <Label htmlFor={id} className="flex min-h-11 flex-1 items-center py-2 leading-snug font-normal">
                {label}
            </Label>
        </div>
    );
}

export function ProfileTypeFields({ data, setData, errors, options, disabled }: RoomieProfileFieldsProps) {
    return (
        <FieldSet legend="¿Qué buscas?" hideLegend error={errors.type}>
            <ToggleGroup
                type="single"
                variant="outline"
                value={data.type}
                onValueChange={(value) => value && setData('type', value as RoomieProfileForm['type'])}
                className="flex-col items-stretch gap-3"
                disabled={disabled}
            >
                {options.types.map((option) => (
                    <ToggleGroupItem
                        key={option.value}
                        value={option.value}
                        className="data-[state=on]:border-primary data-[state=on]:ring-primary h-auto flex-col items-start gap-1 rounded-lg px-4 py-3 text-left whitespace-normal data-[state=on]:bg-transparent data-[state=on]:ring-1"
                    >
                        <span className="text-base font-semibold">{option.label}</span>
                        <span className="text-muted-foreground font-normal">{option.description}</span>
                    </ToggleGroupItem>
                ))}
            </ToggleGroup>
        </FieldSet>
    );
}

export function AboutFields({ data, setData, errors, options, disabled }: RoomieProfileFieldsProps) {
    return (
        <div className="grid gap-6">
            <Field>
                <Label htmlFor="age">Edad</Label>
                <Input
                    id="age"
                    type="number"
                    inputMode="numeric"
                    min={18}
                    max={99}
                    required
                    value={data.age}
                    onChange={(e) => setData('age', e.target.value)}
                    disabled={disabled}
                    className="h-11 max-w-32"
                />
                <InputError message={errors.age} />
            </Field>

            <FieldSet legend="Género" error={errors.gender}>
                <ToggleGroup
                    type="single"
                    variant="outline"
                    value={data.gender}
                    onValueChange={(value) => value && setData('gender', value)}
                    className="flex-wrap justify-start"
                    disabled={disabled}
                >
                    {options.genders.map((option) => (
                        <ToggleGroupItem key={option.value} value={option.value} className={choiceClassName}>
                            {option.label}
                        </ToggleGroupItem>
                    ))}
                </ToggleGroup>
            </FieldSet>

            <Field>
                <Label htmlFor="occupation">Ocupación</Label>
                <Select value={data.occupation} onValueChange={(value) => setData('occupation', value)} disabled={disabled}>
                    <SelectTrigger id="occupation" className="h-11">
                        <SelectValue placeholder="Elige una opción" />
                    </SelectTrigger>
                    <SelectContent>
                        {options.occupations.map((option) => (
                            <SelectItem key={option.value} value={option.value} className="min-h-11">
                                {option.label}
                            </SelectItem>
                        ))}
                    </SelectContent>
                </Select>
                <InputError message={errors.occupation} />
            </Field>

            <Field>
                <Label htmlFor="occupation_detail">
                    Cuéntanos un poco más
                    <Optional />
                </Label>
                <Input
                    id="occupation_detail"
                    maxLength={80}
                    value={data.occupation_detail}
                    onChange={(e) => setData('occupation_detail', e.target.value)}
                    disabled={disabled}
                    placeholder="Maestría en la UASLP"
                    className="h-11"
                />
                <InputError message={errors.occupation_detail} />
            </Field>

            <Field>
                <Label htmlFor="phone">WhatsApp</Label>
                <Input
                    id="phone"
                    type="tel"
                    inputMode="numeric"
                    autoComplete="tel-national"
                    required
                    maxLength={14}
                    value={data.phone}
                    onChange={(e) => setData('phone', e.target.value)}
                    disabled={disabled}
                    aria-describedby="phone-help"
                    className="h-11"
                />
                <p id="phone-help" className="text-muted-foreground text-sm">
                    Solo lo verá alguien con quien hagas match.
                </p>
                <InputError message={errors.phone} />
            </Field>

            <Field>
                <Label htmlFor="bio">
                    Sobre ti
                    <Optional />
                </Label>
                <textarea
                    id="bio"
                    maxLength={500}
                    value={data.bio}
                    onChange={(e) => setData('bio', e.target.value)}
                    disabled={disabled}
                    placeholder="Qué te gusta hacer, cómo es un día normal para ti…"
                    className={textareaClassName}
                />
                <InputError message={errors.bio} />
            </Field>
        </div>
    );
}

export function HousingFields(props: RoomieProfileFieldsProps) {
    return props.data.type === 'offering_room' ? <RoomFields {...props} /> : <SeekingFields {...props} />;
}

function SeekingFields({ data, setData, errors, options, disabled }: RoomieProfileFieldsProps) {
    const neighborhoodError = errors.neighborhood_ids ?? Object.entries(errors).find(([key]) => key.startsWith('neighborhood_ids.'))?.[1];

    const toggleNeighborhood = (id: number, checked: boolean) => {
        setData('neighborhood_ids', checked ? [...data.neighborhood_ids, id] : data.neighborhood_ids.filter((current) => current !== id));
    };

    return (
        <div className="grid gap-6">
            <FieldSet legend="Presupuesto mensual">
                <div className="grid grid-cols-2 gap-4">
                    <Field>
                        <Label htmlFor="budget_min" className="font-normal">
                            Desde
                        </Label>
                        <Input
                            id="budget_min"
                            type="number"
                            inputMode="numeric"
                            min={500}
                            max={50000}
                            required
                            value={data.budget_min}
                            onChange={(e) => setData('budget_min', e.target.value)}
                            disabled={disabled}
                            placeholder="$"
                            className="h-11"
                        />
                        <InputError message={errors.budget_min} />
                    </Field>
                    <Field>
                        <Label htmlFor="budget_max" className="font-normal">
                            Hasta
                        </Label>
                        <Input
                            id="budget_max"
                            type="number"
                            inputMode="numeric"
                            min={500}
                            max={50000}
                            required
                            value={data.budget_max}
                            onChange={(e) => setData('budget_max', e.target.value)}
                            disabled={disabled}
                            placeholder="$"
                            className="h-11"
                        />
                        <InputError message={errors.budget_max} />
                    </Field>
                </div>
                <Help>En pesos.</Help>
            </FieldSet>

            <FieldSet legend="Colonias que te interesan" help="Si no eliges ninguna, te mostramos todas." error={neighborhoodError}>
                <div className="grid gap-x-4 sm:grid-cols-2">
                    {options.neighborhoods.map((neighborhood) => (
                        <CheckboxField
                            key={neighborhood.id}
                            id={`neighborhood-${neighborhood.id}`}
                            label={neighborhood.name}
                            checked={data.neighborhood_ids.includes(neighborhood.id)}
                            onCheckedChange={(checked) => toggleNeighborhood(neighborhood.id, checked)}
                            disabled={disabled}
                        />
                    ))}
                </div>
            </FieldSet>

            <MoveInDateField label="¿Cuándo quieres mudarte?" data={data} setData={setData} errors={errors} disabled={disabled} />
        </div>
    );
}

function RoomFields({ data, setData, errors, options, disabled }: RoomieProfileFieldsProps) {
    return (
        <div className="grid gap-6">
            <Field>
                <Label htmlFor="room_neighborhood_id">Colonia del cuarto</Label>
                <Select value={data.room_neighborhood_id} onValueChange={(value) => setData('room_neighborhood_id', value)} disabled={disabled}>
                    <SelectTrigger id="room_neighborhood_id" className="h-11">
                        <SelectValue placeholder="Elige una colonia" />
                    </SelectTrigger>
                    <SelectContent>
                        {options.neighborhoods.map((neighborhood) => (
                            <SelectItem key={neighborhood.id} value={String(neighborhood.id)} className="min-h-11">
                                {neighborhood.name}
                            </SelectItem>
                        ))}
                    </SelectContent>
                </Select>
                <InputError message={errors.room_neighborhood_id} />
            </Field>

            <Field>
                <Label htmlFor="room_rent">Renta mensual del cuarto</Label>
                <Input
                    id="room_rent"
                    type="number"
                    inputMode="numeric"
                    min={500}
                    max={50000}
                    required
                    value={data.room_rent}
                    onChange={(e) => setData('room_rent', e.target.value)}
                    disabled={disabled}
                    placeholder="$"
                    aria-describedby="room_rent-help"
                    className="h-11 max-w-48"
                />
                <p id="room_rent-help" className="text-muted-foreground text-sm">
                    En pesos.
                </p>
                <InputError message={errors.room_rent} />
            </Field>

            <div className="grid gap-1">
                <CheckboxField
                    id="room_furnished"
                    label="Está amueblado"
                    checked={data.room_furnished}
                    onCheckedChange={(checked) => setData('room_furnished', checked)}
                    disabled={disabled}
                />
                <InputError message={errors.room_furnished} />
                <CheckboxField
                    id="room_private_bathroom"
                    label="Tiene baño propio"
                    checked={data.room_private_bathroom}
                    onCheckedChange={(checked) => setData('room_private_bathroom', checked)}
                    disabled={disabled}
                />
                <InputError message={errors.room_private_bathroom} />
            </div>

            <Field>
                <Label htmlFor="room_description">
                    Descripción del cuarto
                    <Optional />
                </Label>
                <textarea
                    id="room_description"
                    maxLength={500}
                    value={data.room_description}
                    onChange={(e) => setData('room_description', e.target.value)}
                    disabled={disabled}
                    className={textareaClassName}
                />
                <InputError message={errors.room_description} />
            </Field>

            <MoveInDateField label="Disponible desde" data={data} setData={setData} errors={errors} disabled={disabled} />
        </div>
    );
}

function MoveInDateField({ label, data, setData, errors, disabled }: Omit<RoomieProfileFieldsProps, 'options'> & { label: string }) {
    return (
        <Field>
            <Label htmlFor="move_in_date">{label}</Label>
            <Input
                id="move_in_date"
                type="date"
                required
                value={data.move_in_date}
                onChange={(e) => setData('move_in_date', e.target.value)}
                disabled={disabled}
                className="h-11 max-w-56"
            />
            <InputError message={errors.move_in_date} />
        </Field>
    );
}

const SCALES = [
    { key: 'cleanliness', label: 'Orden', min: 'Me da igual el desorden', max: 'Necesito todo en su lugar' },
    { key: 'parties', label: 'Reuniones en casa', min: 'Nunca hago reuniones', max: 'Hago reuniones seguido' },
    { key: 'guests', label: 'Visitas', min: 'Casi nunca recibo visitas', max: 'Recibo visitas muy seguido' },
] as const;

const HABITS = [
    { key: 'works_from_home', label: 'Trabajo o estudio desde casa' },
    { key: 'has_pets', label: 'Tengo mascota' },
    { key: 'accepts_pets', label: 'Acepto vivir con mascotas' },
    { key: 'smokes', label: 'Fumo' },
    { key: 'accepts_smokers', label: 'Acepto vivir con alguien que fuma' },
] as const;

export function LifestyleFields({ data, setData, errors, options, disabled }: RoomieProfileFieldsProps) {
    return (
        <div className="grid gap-8">
            <FieldSet legend="Horario" error={errors.schedule}>
                <ToggleGroup
                    type="single"
                    variant="outline"
                    value={data.schedule}
                    onValueChange={(value) => value && setData('schedule', value)}
                    className="flex-col items-stretch gap-2"
                    disabled={disabled}
                >
                    {options.schedules.map((option) => (
                        <ToggleGroupItem
                            key={option.value}
                            value={option.value}
                            className="data-[state=on]:border-primary data-[state=on]:ring-primary h-auto min-h-11 flex-col items-start gap-0.5 rounded-lg px-4 py-2.5 text-left whitespace-normal data-[state=on]:bg-transparent data-[state=on]:ring-1"
                        >
                            <span className="font-semibold">{option.label}</span>
                            <span className="text-muted-foreground font-normal">{option.description}</span>
                        </ToggleGroupItem>
                    ))}
                </ToggleGroup>
            </FieldSet>

            {SCALES.map((scale) => (
                <FieldSet key={scale.key} legend={scale.label} error={errors[scale.key]}>
                    <ToggleGroup
                        type="single"
                        variant="outline"
                        value={data[scale.key]}
                        onValueChange={(value) => value && setData(scale.key, value)}
                        className="grid grid-cols-5 gap-2"
                        disabled={disabled}
                    >
                        {[1, 2, 3, 4, 5].map((point) => (
                            <ToggleGroupItem
                                key={point}
                                value={String(point)}
                                aria-label={point === 1 ? `1: ${scale.min}` : point === 5 ? `5: ${scale.max}` : String(point)}
                                className={cn(choiceClassName, 'w-full')}
                            >
                                {point}
                            </ToggleGroupItem>
                        ))}
                    </ToggleGroup>
                    <div className="text-muted-foreground flex justify-between gap-4 text-sm">
                        <span>{scale.min}</span>
                        <span className="text-right">{scale.max}</span>
                    </div>
                </FieldSet>
            ))}

            <div className="grid gap-1">
                {HABITS.map((habit) => (
                    <div key={habit.key}>
                        <CheckboxField
                            id={habit.key}
                            label={habit.label}
                            checked={data[habit.key]}
                            onCheckedChange={(checked) => setData(habit.key, checked)}
                            disabled={disabled}
                        />
                        <InputError message={errors[habit.key]} />
                    </div>
                ))}
            </div>

            <FieldSet legend="Prefiero vivir con" error={errors.roommate_gender_preference}>
                <ToggleGroup
                    type="single"
                    variant="outline"
                    value={data.roommate_gender_preference}
                    onValueChange={(value) => value && setData('roommate_gender_preference', value)}
                    className="flex-wrap justify-start"
                    disabled={disabled}
                >
                    {options.gender_preferences.map((option) => (
                        <ToggleGroupItem key={option.value} value={option.value} className={choiceClassName}>
                            {option.label}
                        </ToggleGroupItem>
                    ))}
                </ToggleGroup>
            </FieldSet>
        </div>
    );
}

/**
 * The four sections, in the order of the questionnaire steps and of STEP_FIELDS.
 */
export const PROFILE_SECTIONS: { title: string; Fields: ComponentType<RoomieProfileFieldsProps> }[] = [
    { title: '¿Qué buscas?', Fields: ProfileTypeFields },
    { title: 'Sobre ti', Fields: AboutFields },
    { title: 'Vivienda', Fields: HousingFields },
    { title: 'Convivencia', Fields: LifestyleFields },
];
