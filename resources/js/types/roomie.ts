export interface Option<T extends string = string> {
    value: T;
    label: string;
}

export interface DescribedOption<T extends string = string> extends Option<T> {
    description: string;
}

export type ProfileType = 'seeking_room' | 'offering_room' | 'seeking_partner';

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
