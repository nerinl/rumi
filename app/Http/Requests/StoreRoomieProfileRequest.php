<?php

namespace App\Http\Requests;

use App\Enums\Gender;
use App\Enums\GenderPreference;
use App\Enums\Occupation;
use App\Enums\ProfileType;
use App\Enums\Schedule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class StoreRoomieProfileRequest extends FormRequest
{
    /**
     * Fields that only apply to seeking_room and seeking_partner.
     *
     * @var list<string>
     */
    public const SEEKING_FIELDS = [
        'budget_min',
        'budget_max',
    ];

    /**
     * Fields that only apply to offering_room.
     *
     * @var list<string>
     */
    public const ROOM_FIELDS = [
        'room_neighborhood_id',
        'room_rent',
        'room_furnished',
        'room_private_bathroom',
        'room_description',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Accept phones typed as "444 123-4567" or "(444) 1234567".
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('phone'))) {
            $this->merge([
                'phone' => preg_replace('/[\s\-()]/', '', $this->input('phone')),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(ProfileType::class)],
            'age' => ['required', 'integer', 'between:18,99'],
            'gender' => ['required', Rule::enum(Gender::class)],
            'occupation' => ['required', Rule::enum(Occupation::class)],
            'occupation_detail' => ['nullable', 'string', 'max:80'],
            'bio' => ['nullable', 'string', 'max:500'],
            'phone' => ['required', 'regex:/^\d{10}$/'],
            'schedule' => ['required', Rule::enum(Schedule::class)],
            'cleanliness' => ['required', 'integer', 'between:1,5'],
            'parties' => ['required', 'integer', 'between:1,5'],
            'guests' => ['required', 'integer', 'between:1,5'],
            'works_from_home' => ['required', 'boolean'],
            'has_pets' => ['required', 'boolean'],
            'accepts_pets' => ['required', 'boolean'],
            'smokes' => ['required', 'boolean'],
            'accepts_smokers' => ['required', 'boolean'],
            'roommate_gender_preference' => ['required', Rule::enum(GenderPreference::class)],
            'move_in_date' => $this->moveInDateRules(),

            'budget_min' => ['exclude_if:type,offering_room', 'required', 'integer', 'min:500', 'max:50000'],
            'budget_max' => ['exclude_if:type,offering_room', 'required', 'integer', 'gte:budget_min', 'max:50000'],
            'neighborhood_ids' => ['exclude_if:type,offering_room', 'nullable', 'array'],
            'neighborhood_ids.*' => ['exclude_if:type,offering_room', 'integer', 'exists:neighborhoods,id'],

            'room_neighborhood_id' => ['exclude_unless:type,offering_room', 'required', 'exists:neighborhoods,id'],
            'room_rent' => ['exclude_unless:type,offering_room', 'required', 'integer', 'min:500', 'max:50000'],
            'room_furnished' => ['exclude_unless:type,offering_room', 'required', 'boolean'],
            'room_private_bathroom' => ['exclude_unless:type,offering_room', 'required', 'boolean'],
            'room_description' => ['exclude_unless:type,offering_room', 'nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return list<string>
     */
    protected function moveInDateRules(): array
    {
        return ['required', 'date', 'after_or_equal:today'];
    }

    /**
     * Validated attributes for the roomie_profiles table. Fields that do not
     * apply to the chosen type are excluded by the rules and end up as null.
     *
     * @return array<string, mixed>
     */
    public function profileAttributes(): array
    {
        return array_merge(
            array_fill_keys([...self::SEEKING_FIELDS, ...self::ROOM_FIELDS], null),
            Arr::except($this->validated(), ['neighborhood_ids']),
        );
    }

    /**
     * Preferred neighborhoods to sync. Always empty for offering_room.
     *
     * @return list<int>
     */
    public function preferredNeighborhoodIds(): array
    {
        return array_values(array_unique(array_map('intval', $this->validated('neighborhood_ids') ?? [])));
    }
}
