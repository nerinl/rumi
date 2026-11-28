export interface Option<T extends string = string> {
    value: T;
    label: string;
}

export interface DescribedOption<T extends string = string> extends Option<T> {
    description: string;
}

export type ProfileType = 'seeking_room' | 'offering_room' | 'seeking_partner';
export type CriterionKind = 'strength' | 'neutral' | 'difference';

export interface CriterionResult {
    key: string; // 'schedule', 'cleanliness', ...
    label: string; // 'Horario'
    weight: number; // 20
    factor: number; // 0..1
    points: number; // weight * factor
    kind: CriterionKind;
    sentence: string; // frase en español para la explicación
    highlight: string; // frase corta para tarjetas
}

export interface ProfileCard {
    id: number;
    first_name: string;
    initials: string;
    age: number;
    type: Option<ProfileType>;
    occupation: string; // detalle o etiqueta, ya formateado
    neighborhoods: string[]; // colonia del cuarto o colonias preferidas; vacío = cualquier colonia
    money_label: string; // "Renta: $4,200" o "Presupuesto: $3,500 a $5,000"
    score: number; // 0..100
    score_label: string; // "Muy compatibles"
    highlights: string[]; // máximo 3 frases cortas de coincidencias
}

export interface ScaleComparison {
    key: 'cleanliness' | 'parties' | 'guests';
    label: string; // 'Orden'
    min_label: string; // 'Me da igual el desorden'
    max_label: string; // 'Necesito todo en su lugar'
    viewer: number; // 1..5
    other: number; // 1..5
}

export interface FactComparison {
    key: 'schedule' | 'home_office' | 'pets' | 'smoking';
    label: string; // 'Horario'
    viewer: string; // 'De día'
    other: string; // 'De día'
}

export interface ProfileComparison {
    scales: ScaleComparison[];
    facts: FactComparison[];
}

export interface ProfileDetail extends ProfileCard {
    bio: string | null;
    schedule: string;
    lifestyle: { label: string; value: string }[];
    room: null | {
        neighborhood: string;
        rent_label: string;
        furnished: boolean;
        private_bathroom: boolean;
        description: string | null;
    };
    move_in_label: string; // "Disponible desde el 1 de diciembre"
    breakdown: CriterionResult[];
    explanation: string;
    already_interested: boolean;
    comparison: ProfileComparison;
}

export interface MatchItem {
    id: number;
    first_name: string;
    initials: string;
    age: number;
    occupation: string;
    score: number;
    whatsapp_url: string; // solo existe en matches mutuos
}

export interface NeighborhoodOption {
    id: number;
    name: string;
}

export interface RoomieProfileFormOptions {
    types: DescribedOption<ProfileType>[];
    genders: Option[];
    occupations: Option[];
    schedules: DescribedOption[];
    gender_preferences: Option[];
    neighborhoods: NeighborhoodOption[];
}

/**
 * Questionnaire data. Numbers travel as strings because they come from inputs;
 * Laravel validates them as integers.
 */
export type RoomieProfileForm = {
    type: ProfileType | '';
    age: string;
    gender: string;
    occupation: string;
    occupation_detail: string;
    phone: string;
    bio: string;
    budget_min: string;
    budget_max: string;
    neighborhood_ids: number[];
    move_in_date: string;
    room_neighborhood_id: string;
    room_rent: string;
    room_furnished: boolean;
    room_private_bathroom: boolean;
    room_description: string;
    schedule: string;
    cleanliness: string;
    parties: string;
    guests: string;
    works_from_home: boolean;
    has_pets: boolean;
    accepts_pets: boolean;
    smokes: boolean;
    accepts_smokers: boolean;
    roommate_gender_preference: string;
};
