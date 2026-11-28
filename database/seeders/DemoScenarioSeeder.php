<?php

namespace Database\Seeders;

use App\Enums\Gender;
use App\Enums\GenderPreference;
use App\Enums\Occupation;
use App\Enums\ProfileType;
use App\Enums\Schedule;
use App\Models\Interest;
use App\Models\Neighborhood;
use App\Models\RoomieProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Hand-made profiles so the demo always looks the same. See docs/06-DATOS-SEMILLA.md, section 2,
 * and docs/09-DECISIONES.md, section 11. Scores are verified by tests/Feature/DemoScenarioTest.php.
 */
class DemoScenarioSeeder extends Seeder
{
    /**
     * Neighborhood ids keyed by name.
     *
     * @var array<string, int>
     */
    private array $neighborhoodIds = [];

    /**
     * Last fictitious phone used, as the 4 final digits of 444000XXXX.
     */
    private int $lastPhoneSuffix = 3;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->neighborhoodIds = Neighborhood::query()->pluck('id', 'name')->all();

        $mariana = $this->seedMariana();
        $andrea = $this->seedRoomsForMariana();
        $lucia = $this->seedHiddenAndMatchedRooms();
        $this->seedLuisScenario();

        Interest::create(['from_profile_id' => $mariana->id, 'to_profile_id' => $lucia->id]);
        Interest::create(['from_profile_id' => $lucia->id, 'to_profile_id' => $mariana->id]);
        Interest::create(['from_profile_id' => $andrea->id, 'to_profile_id' => $mariana->id]);
    }

    private function seedMariana(): RoomieProfile
    {
        return $this->createProfile('Mariana López', '4440000001', [
            'type' => ProfileType::SeekingRoom,
            'age' => 24,
            'gender' => Gender::Female,
            'roommate_gender_preference' => GenderPreference::Female,
            'occupation' => Occupation::Student,
            'occupation_detail' => 'Maestría en la UASLP',
            'schedule' => Schedule::Day,
            'cleanliness' => 4,
            'parties' => 2,
            'guests' => 2,
            'works_from_home' => false,
            'has_pets' => false,
            'accepts_pets' => true,
            'smokes' => false,
            'accepts_smokers' => false,
            'move_in_date' => '2026-12-15',
            'budget_min' => 3500,
            'budget_max' => 5000,
            'bio' => 'Vengo de Zacatecas a estudiar la maestría. Me gusta cocinar y en las noches leo o veo series. Busco un lugar tranquilo.',
        ], ['Tequisquiapan', 'Jardín', 'Centro Histórico', 'Del Valle']);
    }

    /**
     * The six rooms Mariana sees in Explore. Returns Andrea, who already marked interest in Mariana.
     */
    private function seedRoomsForMariana(): RoomieProfile
    {
        $andrea = $this->createProfile('Andrea Ramírez', $this->demoWhatsappPhone(), $this->womanOfferingRoom([
            'age' => 27,
            'occupation' => Occupation::Professional,
            'occupation_detail' => 'Diseñadora gráfica',
            'schedule' => Schedule::Day,
            'cleanliness' => 5,
            'parties' => 2,
            'guests' => 4,
            'works_from_home' => true,
            'has_pets' => true,
            'roommate_gender_preference' => GenderPreference::Female,
            'room_neighborhood' => 'Tequisquiapan',
            'room_rent' => 4200,
            'room_furnished' => true,
            'room_private_bathroom' => false,
            'move_in_date' => '2026-12-01',
            'bio' => 'Trabajo desde casa como diseñadora. Vivo con mi gata Mora, que es muy tranquila. Me gusta tener la casa en orden y los fines de semana a veces vienen amigas a cenar.',
            'room_description' => 'Cuarto amueblado con escritorio y mucha luz. Se comparten cocina, sala y baño. Internet incluido.',
        ]));

        $this->createProfile('Daniela Torres', $this->nextPhone(), $this->womanOfferingRoom([
            'age' => 30,
            'occupation' => Occupation::HealthWorker,
            'occupation_detail' => 'Enfermera, turno nocturno',
            'schedule' => Schedule::Night,
            'cleanliness' => 2,
            'parties' => 3,
            'guests' => 2,
            'works_from_home' => false,
            'has_pets' => false,
            'roommate_gender_preference' => GenderPreference::Any,
            'room_neighborhood' => 'Centro Histórico',
            'room_rent' => 3800,
            'room_furnished' => false,
            'room_private_bathroom' => true,
            'move_in_date' => '2027-01-10',
            'bio' => 'Trabajo en el turno de noche en un hospital, así que de día duermo. Soy relajada con el orden, pero respeto los espacios.',
            'room_description' => 'Cuarto con baño propio a dos cuadras de la Plaza de Armas. Se comparten cocina y sala.',
        ]));

        $this->createProfile('Fernanda Ruiz', $this->nextPhone(), $this->womanOfferingRoom([
            'age' => 29,
            'occupation' => Occupation::Professional,
            'occupation_detail' => 'Contadora',
            'schedule' => Schedule::Day,
            'cleanliness' => 3,
            'parties' => 3,
            'guests' => 3,
            'works_from_home' => true,
            'has_pets' => false,
            'roommate_gender_preference' => GenderPreference::Any,
            'room_neighborhood' => 'Del Valle',
            'room_rent' => 4800,
            'room_furnished' => true,
            'room_private_bathroom' => false,
            'move_in_date' => '2027-01-05',
            'bio' => 'Soy contadora y trabajo desde casa casi toda la semana. Me gusta hacer ejercicio en las mañanas y de vez en cuando invito a amigos a comer.',
            'room_description' => 'Cuarto amueblado en casa con patio. Se comparten cocina, sala y lavadora.',
        ]));

        $this->createProfile('Regina Castillo', $this->nextPhone(), $this->womanOfferingRoom([
            'age' => 26,
            'occupation' => Occupation::Student,
            'occupation_detail' => 'Doctorado en la UASLP',
            'schedule' => Schedule::Mixed,
            'cleanliness' => 3,
            'parties' => 4,
            'guests' => 3,
            'works_from_home' => false,
            'has_pets' => false,
            'roommate_gender_preference' => GenderPreference::Female,
            'room_neighborhood' => 'Tequisquiapan',
            'room_rent' => 4900,
            'room_furnished' => false,
            'room_private_bathroom' => false,
            'move_in_date' => '2026-12-20',
            'bio' => 'Estoy haciendo el doctorado y mis horarios cambian mucho. Me gusta organizar reuniones pequeñas con mis compañeros del laboratorio.',
            'room_description' => 'Cuarto amplio en departamento de dos recámaras, cerca de la avenida Carranza.',
        ]));

        $this->createProfile('Karla Méndez', $this->nextPhone(), $this->womanOfferingRoom([
            'age' => 31,
            'occupation' => Occupation::SelfEmployed,
            'occupation_detail' => 'Repostera',
            'schedule' => Schedule::Mixed,
            'cleanliness' => 3,
            'parties' => 4,
            'guests' => 4,
            'works_from_home' => true,
            'has_pets' => true,
            'roommate_gender_preference' => GenderPreference::Female,
            'room_neighborhood' => 'Centro Histórico',
            'room_rent' => 3600,
            'room_furnished' => false,
            'room_private_bathroom' => false,
            'move_in_date' => '2027-02-01',
            'bio' => 'Hago pasteles por encargo desde casa, así que la cocina siempre huele rico. Tengo un perro muy amigable y me encanta recibir visitas.',
            'room_description' => 'Cuarto en casa antigua del centro, con techos altos. Se comparten cocina y patio.',
        ]));

        $this->createProfile('Itzel Hernández', $this->nextPhone(), $this->womanOfferingRoom([
            'age' => 35,
            'occupation' => Occupation::PlantWorker,
            'occupation_detail' => 'Supervisora de calidad',
            'schedule' => Schedule::Rotating,
            'cleanliness' => 2,
            'parties' => 4,
            'guests' => 3,
            'works_from_home' => false,
            'has_pets' => false,
            'roommate_gender_preference' => GenderPreference::Any,
            'room_neighborhood' => 'Jardín',
            'room_rent' => 5300,
            'room_furnished' => true,
            'room_private_bathroom' => false,
            'move_in_date' => '2027-01-20',
            'bio' => 'Trabajo por turnos en la zona industrial. Cuando descanso me gusta juntarme con amigos en casa.',
            'room_description' => 'Cuarto amueblado en casa con cochera. Se comparten cocina, sala y baño.',
        ]));

        return $andrea;
    }

    /**
     * Sofía and Paola (hidden from Mariana by the hard filters) and Lucía (previous match). Returns Lucía.
     */
    private function seedHiddenAndMatchedRooms(): RoomieProfile
    {
        $this->createProfile('Sofía Navarro', $this->nextPhone(), $this->womanOfferingRoom([
            'age' => 26,
            'occupation' => Occupation::Professional,
            'occupation_detail' => 'Abogada',
            'schedule' => Schedule::Day,
            'cleanliness' => 4,
            'parties' => 2,
            'guests' => 2,
            'works_from_home' => false,
            'has_pets' => false,
            'smokes' => true,
            'accepts_smokers' => true,
            'roommate_gender_preference' => GenderPreference::Female,
            'room_neighborhood' => 'Jardín',
            'room_rent' => 4000,
            'room_furnished' => true,
            'room_private_bathroom' => false,
            'move_in_date' => '2026-12-15',
            'bio' => 'Trabajo en un despacho en el centro. Soy ordenada y tranquila; fumo, pero solo en el patio.',
            'room_description' => 'Cuarto amueblado con clóset grande. Se comparten cocina, sala y patio.',
        ]));

        $this->createProfile('Paola Gutiérrez', $this->nextPhone(), $this->womanOfferingRoom([
            'age' => 29,
            'occupation' => Occupation::Professional,
            'occupation_detail' => 'Ingeniera industrial',
            'schedule' => Schedule::Day,
            'cleanliness' => 4,
            'parties' => 2,
            'guests' => 2,
            'works_from_home' => false,
            'has_pets' => false,
            'roommate_gender_preference' => GenderPreference::Female,
            'room_neighborhood' => 'Lomas 4ª Sección',
            'room_rent' => 6000,
            'room_furnished' => true,
            'room_private_bathroom' => true,
            'move_in_date' => '2026-12-15',
            'bio' => 'Me mudé a San Luis por trabajo. Salgo temprano y regreso en la noche; los fines de semana salgo a correr.',
            'room_description' => 'Cuarto con baño propio en departamento con vigilancia y estacionamiento.',
        ]));

        return $this->createProfile('Lucía Morales', $this->nextPhone(), $this->womanOfferingRoom([
            'age' => 25,
            'occupation' => Occupation::Student,
            'occupation_detail' => 'Estudiante de Medicina',
            'schedule' => Schedule::Day,
            'cleanliness' => 4,
            'parties' => 1,
            'guests' => 2,
            'works_from_home' => false,
            'has_pets' => false,
            'roommate_gender_preference' => GenderPreference::Female,
            'room_neighborhood' => 'Jardín',
            'room_rent' => 3900,
            'room_furnished' => true,
            'room_private_bathroom' => false,
            'move_in_date' => '2026-12-10',
            'bio' => 'Estudio Medicina y paso muchas horas en el hospital. En casa busco silencio para estudiar.',
            'room_description' => 'Cuarto amueblado y tranquilo, ideal para estudiar. Se comparten cocina y baño.',
        ]));
    }

    /**
     * Luis (shift-work story) and three rooms near the industrial zone.
     */
    private function seedLuisScenario(): void
    {
        $this->createProfile('Luis Ortega', '4440000002', [
            'type' => ProfileType::SeekingRoom,
            'age' => 28,
            'gender' => Gender::Male,
            'roommate_gender_preference' => GenderPreference::Any,
            'occupation' => Occupation::PlantWorker,
            'occupation_detail' => 'Operador en planta automotriz',
            'schedule' => Schedule::Rotating,
            'cleanliness' => 3,
            'parties' => 2,
            'guests' => 2,
            'works_from_home' => false,
            'has_pets' => false,
            'accepts_pets' => true,
            'smokes' => false,
            'accepts_smokers' => true,
            'move_in_date' => '2026-12-10',
            'budget_min' => 2500,
            'budget_max' => 3800,
            'bio' => 'Vengo de Querétaro a trabajar en una planta automotriz. Trabajo por turnos rotativos, así que necesito dormir a cualquier hora.',
        ], ['Villa de Pozos', 'Soledad de Graciano Sánchez', 'Las Águilas']);

        $rooms = [
            ['Ricardo Salazar', 31, Gender::Male, 'Técnico de mantenimiento', Schedule::Rotating, 3, 2, 2, 'Villa de Pozos', 3000, '2026-12-05'],
            ['Jorge Medina', 34, Gender::Male, 'Almacenista, turno nocturno', Schedule::Night, 3, 1, 2, 'Soledad de Graciano Sánchez', 2800, '2026-12-15'],
            ['Alejandra Rivas', 27, Gender::Female, 'Ingeniera de calidad', Schedule::Rotating, 4, 2, 3, 'Las Águilas', 3400, '2026-12-20'],
        ];

        foreach ($rooms as [$name, $age, $gender, $detail, $schedule, $cleanliness, $parties, $guests, $neighborhood, $rent, $moveIn]) {
            $this->createProfile($name, $this->nextPhone(), [
                'type' => ProfileType::OfferingRoom,
                'age' => $age,
                'gender' => $gender,
                'roommate_gender_preference' => GenderPreference::Any,
                'occupation' => Occupation::PlantWorker,
                'occupation_detail' => $detail,
                'schedule' => $schedule,
                'cleanliness' => $cleanliness,
                'parties' => $parties,
                'guests' => $guests,
                'works_from_home' => false,
                'has_pets' => false,
                'accepts_pets' => true,
                'smokes' => false,
                'accepts_smokers' => false,
                'room_neighborhood' => $neighborhood,
                'room_rent' => $rent,
                'room_furnished' => true,
                'room_private_bathroom' => false,
                'move_in_date' => $moveIn,
                'bio' => 'Trabajo en la zona industrial. Busco a alguien tranquilo que respete el descanso entre turnos.',
                'room_description' => 'Cuarto amueblado a pocos minutos de los parques industriales. Se comparten cocina y baño.',
            ]);
        }
    }

    /**
     * Defaults shared by every room shown to Mariana: a woman who does not smoke and accepts pets.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function womanOfferingRoom(array $attributes): array
    {
        return array_merge([
            'type' => ProfileType::OfferingRoom,
            'gender' => Gender::Female,
            'smokes' => false,
            'accepts_smokers' => false,
            'accepts_pets' => true,
        ], $attributes);
    }

    /**
     * Creates the user (password "password") and the profile. "room_neighborhood" is a neighborhood name.
     *
     * @param  array<string, mixed>  $attributes
     * @param  list<string>  $preferredNeighborhoods
     */
    private function createProfile(string $fullName, string $phone, array $attributes, array $preferredNeighborhoods = []): RoomieProfile
    {
        $user = User::factory()->create([
            'name' => $fullName,
            'email' => Str::lower(Str::ascii(Str::before($fullName, ' '))).'@depamatch.test',
        ]);

        if (isset($attributes['room_neighborhood'])) {
            $attributes['room_neighborhood_id'] = $this->neighborhoodIds[$attributes['room_neighborhood']];
            unset($attributes['room_neighborhood']);
        }

        $profile = $user->roomieProfile()->create([...$attributes, 'phone' => $phone]);

        $profile->preferredNeighborhoods()->attach(
            array_map(fn (string $name): int => $this->neighborhoodIds[$name], $preferredNeighborhoods),
        );

        return $profile;
    }

    /**
     * Andrea's phone, so the WhatsApp button opens a real chat during the pitch.
     */
    private function demoWhatsappPhone(): string
    {
        $digits = preg_replace('/\D/', '', (string) config('depamatch.demo_whatsapp_phone'));

        return substr($digits, -10);
    }

    private function nextPhone(): string
    {
        $this->lastPhoneSuffix++;

        return '444000'.str_pad((string) $this->lastPhoneSuffix, 4, '0', STR_PAD_LEFT);
    }
}
