<?php

namespace Database\Factories;

use App\Enums\Gender;
use App\Enums\GenderPreference;
use App\Enums\Occupation;
use App\Enums\ProfileType;
use App\Enums\Schedule;
use App\Models\Neighborhood;
use App\Models\RoomieProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Default state: a seeking_room profile that accepts any neighborhood.
 *
 * @extends Factory<RoomieProfile>
 */
class RoomieProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $budgetMin = fake()->numberBetween(25, 45) * 100;

        return [
            'user_id' => User::factory(),
            'type' => ProfileType::SeekingRoom,
            'age' => fake()->numberBetween(18, 40),
            'gender' => fake()->randomElement(Gender::cases()),
            'occupation' => fake()->randomElement(Occupation::cases()),
            'occupation_detail' => null,
            'bio' => null,
            'phone' => '444000'.fake()->numerify('####'),
            'schedule' => fake()->randomElement(Schedule::cases()),
            'cleanliness' => fake()->numberBetween(1, 5),
            'parties' => fake()->numberBetween(1, 5),
            'guests' => fake()->numberBetween(1, 5),
            'works_from_home' => fake()->boolean(),
            'has_pets' => false,
            'accepts_pets' => true,
            'smokes' => false,
            'accepts_smokers' => false,
            'roommate_gender_preference' => GenderPreference::Any,
            'move_in_date' => fake()->dateTimeBetween('+1 week', '+3 months'),
            'budget_min' => $budgetMin,
            'budget_max' => $budgetMin + fake()->numberBetween(5, 20) * 100,
            'room_neighborhood_id' => null,
            'room_rent' => null,
            'room_furnished' => null,
            'room_private_bathroom' => null,
            'room_description' => null,
            'is_active' => true,
        ];
    }

    public function seekingRoom(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => ProfileType::SeekingRoom,
        ]);
    }

    public function seekingPartner(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => ProfileType::SeekingPartner,
        ]);
    }

    public function offeringRoom(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => ProfileType::OfferingRoom,
            'budget_min' => null,
            'budget_max' => null,
            'room_neighborhood_id' => Neighborhood::factory(),
            'room_rent' => fake()->numberBetween(25, 60) * 100,
            'room_furnished' => fake()->boolean(),
            'room_private_bathroom' => fake()->boolean(),
            'room_description' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
