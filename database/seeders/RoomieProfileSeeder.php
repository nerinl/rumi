<?php

namespace Database\Seeders;

use App\Enums\Gender;
use App\Enums\GenderPreference;
use App\Enums\Occupation;
use App\Enums\ProfileType;
use App\Enums\Schedule;
use App\Models\Neighborhood;
use App\Models\User;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * About 40 generated profiles so the app looks alive. See docs/06-DATOS-SEMILLA.md, section 3.
 *
 * Rule: generated offering_room profiles never have their room in Tequisquiapan, Jardín,
 * Centro Histórico or Del Valle, so none of them pushes Andrea out of first place for Mariana.
 */
class RoomieProfileSeeder extends Seeder
{
    /**
     * fakerphp has no es_MX locale (it falls back to English names), so names come from these lists.
     *
     * @var list<string>
     */
    private const FEMALE_NAMES = [
        'Ana', 'Valeria', 'Ximena', 'Camila', 'Guadalupe', 'Montserrat', 'Diana', 'Paulina', 'Brenda', 'Alejandra',
        'Claudia', 'Mónica', 'Nayeli', 'Gabriela', 'Rocío', 'Estefanía', 'Jimena', 'Verónica', 'Adriana', 'Elena',
    ];

    /**
     * @var list<string>
     */
    private const MALE_NAMES = [
        'José', 'Juan', 'Miguel', 'Diego', 'Carlos', 'Emiliano', 'Santiago', 'Raúl', 'Fernando', 'Eduardo',
        'Héctor', 'Arturo', 'Iván', 'Óscar', 'Sergio', 'Javier', 'Rodrigo', 'Gerardo', 'Mauricio', 'Pablo',
    ];

    /**
     * @var list<string>
     */
    private const NON_BINARY_NAMES = ['Alex', 'Sam', 'Cris'];

    /**
     * @var list<string>
     */
    private const LAST_NAMES = [
        'García', 'Martínez', 'Hernández', 'González', 'Rodríguez', 'Pérez', 'Sánchez', 'Ramírez', 'Flores', 'Cruz',
        'Rivera', 'Gómez', 'Díaz', 'Reyes', 'Morales', 'Jiménez', 'Vázquez', 'Ortiz', 'Castro', 'Rangel',
        'Zavala', 'Loredo', 'Oviedo', 'Contreras', 'Delgado', 'Aguilar', 'Esquivel', 'Silva', 'Ponce', 'Montoya',
    ];

    /**
     * count and the money range follow the distribution of the document (16 seeking_room,
     * 14 offering_room, 10 seeking_partner). For offering_room, "money" is the room rent.
     *
     * @var list<array{
     *     type: ProfileType,
     *     count: int,
     *     occupations: list<Occupation>,
     *     details: list<string|null>,
     *     schedules: list<Schedule>,
     *     ages: array{0: int, 1: int},
     *     money: array{0: int, 1: int},
     *     neighborhoods: list<string>,
     *     works_from_home_chance: int,
     *     bios: list<string>,
     *     room_descriptions?: list<string>,
     * }>
     */
    private const ARCHETYPES = [
        [
            'type' => ProfileType::SeekingRoom,
            'count' => 4,
            'occupations' => [Occupation::Student],
            'details' => ['Licenciatura en la UASLP'],
            'schedules' => [Schedule::Day],
            'ages' => [18, 23],
            'money' => [2500, 4000],
            'neighborhoods' => ['Centro Histórico', 'Barrio de Tlaxcala', 'Barrio de San Miguelito'],
            'works_from_home_chance' => 0,
            'bios' => [
                'Vengo de Matehuala a estudiar. Me gusta salir a caminar por el centro y estudio en las tardes.',
                'Soy de Rioverde y es mi primer año en la UASLP. Busco un lugar sencillo y cerca de la facultad.',
                'Vengo de Ciudad Valles. Entre semana casi no estoy en casa y los fines voy a ver a mi familia.',
            ],
        ],
        [
            'type' => ProfileType::SeekingPartner,
            'count' => 5,
            'occupations' => [Occupation::Student],
            'details' => ['Ingeniería en el Tec'],
            'schedules' => [Schedule::Mixed],
            'ages' => [19, 24],
            'money' => [4000, 6500],
            'neighborhoods' => ['Lomas 1ª Sección', 'Del Valle', 'Tequisquiapan'],
            'works_from_home_chance' => 0,
            'bios' => [
                'Estudio ingeniería en el Tec y busco con quién rentar un depa cerca del campus.',
                'Tengo clases en horarios muy distintos cada día. Me gusta el gimnasio y cocinar los domingos.',
                'Quiero rentar un departamento de dos recámaras con alguien ordenado y buena onda.',
            ],
        ],
        [
            'type' => ProfileType::SeekingRoom,
            'count' => 4,
            'occupations' => [Occupation::PlantWorker],
            'details' => ['Operador en planta automotriz'],
            'schedules' => [Schedule::Rotating],
            'ages' => [20, 38],
            'money' => [2300, 3800],
            'neighborhoods' => ['Villa de Pozos', 'Soledad de Graciano Sánchez', 'Las Águilas'],
            'works_from_home_chance' => 0,
            'bios' => [
                'Trabajo por turnos en una planta en la zona industrial. Cuando estoy en casa descanso; soy de pocas visitas.',
                'Llegué a San Luis por trabajo en la planta. Busco algo cerca para no perder tanto tiempo en el camión.',
                'Me toca rolar turnos cada semana, así que necesito un lugar tranquilo para dormir de día.',
            ],
        ],
        [
            'type' => ProfileType::SeekingRoom,
            'count' => 4,
            'occupations' => [Occupation::Professional],
            'details' => ['Ingeniería de procesos'],
            'schedules' => [Schedule::Day],
            'ages' => [26, 38],
            'money' => [5500, 9000],
            'neighborhoods' => ['Lomas 4ª Sección', 'Club de Golf La Loma', 'Villa Magna'],
            'works_from_home_chance' => 0,
            'bios' => [
                'Me cambiaron de planta hace poco y busco algo cerca de la zona poniente. Hago ejercicio temprano.',
                'Vengo de Monterrey por un proyecto de dos años. Busco un lugar cómodo y con estacionamiento.',
            ],
        ],
        [
            'type' => ProfileType::SeekingPartner,
            'count' => 5,
            'occupations' => [Occupation::Professional],
            'details' => ['Desarrollo de software remoto'],
            'schedules' => [Schedule::Day],
            'ages' => [24, 35],
            'money' => [4000, 6000],
            'neighborhoods' => ['Polanco', 'Himno Nacional', 'Los Filtros'],
            'works_from_home_chance' => 100,
            'bios' => [
                'Trabajo remoto para una empresa de Estados Unidos. Necesito buen internet y silencio en horario de oficina.',
                'Programo desde casa casi todo el día. En las tardes salgo a correr o a tomar un café.',
                'Hago home office y busco con quién rentar una casa con espacio para un escritorio.',
            ],
        ],
        [
            'type' => ProfileType::SeekingRoom,
            'count' => 4,
            'occupations' => [Occupation::HealthWorker],
            'details' => ['Enfermería'],
            'schedules' => [Schedule::Night],
            'ages' => [23, 40],
            'money' => [3000, 4500],
            'neighborhoods' => ['Himno Nacional', 'Los Filtros', 'Polanco'],
            'works_from_home_chance' => 0,
            'bios' => [
                'Trabajo en el turno de noche en el Hospital Central. De día duermo, así que busco un lugar tranquilo.',
                'Hago guardias nocturnas y busco un cuarto cerca de la zona de hospitales.',
            ],
        ],
        [
            'type' => ProfileType::OfferingRoom,
            'count' => 4,
            'occupations' => [Occupation::SelfEmployed, Occupation::Other],
            'details' => ['Negocio propio', null],
            'schedules' => [Schedule::Day],
            'ages' => [32, 58],
            'money' => [3000, 4500],
            'neighborhoods' => ['Barrio de San Miguelito', 'Polanco', 'Himno Nacional'],
            'works_from_home_chance' => 30,
            'bios' => [
                'Rento un cuarto de mi casa desde hace años. Me gusta que la casa esté tranquila y limpia.',
                'Mis hijos ya se fueron de la casa y me sobra un cuarto. Busco a alguien responsable.',
            ],
            'room_descriptions' => [
                'Cuarto en casa familiar con entrada independiente. Se comparten cocina y lavadero.',
                'Cuarto amplio con ventana a la calle. Incluye agua, luz e internet.',
            ],
        ],
        [
            'type' => ProfileType::OfferingRoom,
            'count' => 4,
            'occupations' => [Occupation::Professional],
            'details' => ['Mercadotecnia', 'Ingeniería industrial', 'Consultoría'],
            'schedules' => [Schedule::Day, Schedule::Mixed],
            'ages' => [25, 33],
            'money' => [4500, 7000],
            'neighborhoods' => ['Lomas 1ª Sección', 'Villa Magna', 'Lomas 4ª Sección'],
            'works_from_home_chance' => 0,
            'bios' => [
                'Tengo un departamento de dos recámaras y busco con quién compartirlo. Viajo seguido por trabajo.',
                'Me gusta cocinar y ver películas los fines. Busco a alguien con un ritmo de vida parecido.',
            ],
            'room_descriptions' => [
                'Recámara en departamento con vigilancia, alberca y estacionamiento.',
                'Cuarto con baño propio en departamento nuevo. Gas y mantenimiento incluidos.',
            ],
        ],
        [
            'type' => ProfileType::OfferingRoom,
            'count' => 3,
            'occupations' => [Occupation::PlantWorker],
            'details' => ['Producción en planta automotriz', 'Logística en parque industrial'],
            'schedules' => [Schedule::Rotating, Schedule::Night],
            'ages' => [25, 45],
            'money' => [2300, 3500],
            'neighborhoods' => ['Villa de Pozos', 'Soledad de Graciano Sánchez', 'Las Águilas'],
            'works_from_home_chance' => 0,
            'bios' => [
                'Trabajo en la zona industrial y rento un cuarto de mi casa. Busco a alguien que también trabaje por turnos.',
                'Casa cerca de la planta, ideal si trabajas en la zona industrial. Soy de pocas visitas.',
            ],
            'room_descriptions' => [
                'Cuarto sencillo a diez minutos de los parques industriales. Pasa el transporte de personal.',
                'Cuarto con clóset en casa de dos pisos. Se comparten cocina y baño.',
            ],
        ],
        [
            'type' => ProfileType::OfferingRoom,
            'count' => 3,
            'occupations' => [Occupation::Student],
            'details' => ['Licenciatura en la UASLP'],
            'schedules' => [Schedule::Mixed],
            'ages' => [19, 25],
            'money' => [2800, 4000],
            'neighborhoods' => ['Barrio de Tlaxcala', 'Los Filtros', 'Industrial Aviación'],
            'works_from_home_chance' => 0,
            'bios' => [
                'Mi roomie terminó la carrera y se fue. Subarriendo su cuarto hasta que acabe el contrato.',
                'Estudio en la UASLP y comparto casa con otros dos estudiantes. Buscamos a alguien más.',
            ],
            'room_descriptions' => [
                'Cuarto en casa de estudiantes. Se comparten cocina, sala y dos baños.',
                'Cuarto pequeño pero bien iluminado, cerca de rutas de camión a la zona universitaria.',
            ],
        ],
    ];

    /**
     * Scales from 1 to 5 with more weight on 2, 3 and 4.
     *
     * @var list<int>
     */
    private const WEIGHTED_SCALE = [1, 2, 2, 2, 3, 3, 3, 4, 4, 4, 5];

    private Generator $faker;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->faker = fake();
        $this->faker->seed(2026);

        $neighborhoodIds = Neighborhood::query()->pluck('id', 'name')->all();
        $total = array_sum(array_column(self::ARCHETYPES, 'count'));

        $genders = $this->faker->shuffleArray([
            ...array_fill(0, 19, Gender::Female),
            ...array_fill(0, 19, Gender::Male),
            ...array_fill(0, $total - 38, Gender::NonBinary),
        ]);
        $preferences = $this->distribute($total, [60 => 'any', 30 => 'same', 10 => 'other']);
        $pets = $this->faker->shuffleArray([
            ...array_fill(0, 8, ['has' => true, 'accepts' => true]),
            ...array_fill(0, 20, ['has' => false, 'accepts' => true]),
            ...array_fill(0, $total - 28, ['has' => false, 'accepts' => false]),
        ]);
        $smoking = $this->faker->shuffleArray([
            ...array_fill(0, 6, ['smokes' => true, 'accepts' => true]),
            ...array_fill(0, 10, ['smokes' => false, 'accepts' => true]),
            ...array_fill(0, $total - 16, ['smokes' => false, 'accepts' => false]),
        ]);

        $firstNames = [
            Gender::Female->value => $this->faker->shuffleArray(self::FEMALE_NAMES),
            Gender::Male->value => $this->faker->shuffleArray(self::MALE_NAMES),
            Gender::NonBinary->value => $this->faker->shuffleArray(self::NON_BINARY_NAMES),
        ];

        $index = 0;

        foreach (self::ARCHETYPES as $archetype) {
            for ($i = 0; $i < $archetype['count']; $i++) {
                $gender = $genders[$index];
                $firstName = array_shift($firstNames[$gender->value]);
                $fullName = $firstName.' '.$this->faker->randomElement(self::LAST_NAMES);

                $user = User::factory()->create([
                    'name' => $fullName,
                    'email' => Str::slug($fullName, '.').'.'.($index + 1).'@depamatch.test',
                ]);

                $profile = $user->roomieProfile()->create([
                    'type' => $archetype['type'],
                    'age' => $this->faker->numberBetween(...$archetype['ages']),
                    'gender' => $gender,
                    'roommate_gender_preference' => $this->genderPreference($gender, $preferences[$index]),
                    'occupation' => $this->faker->randomElement($archetype['occupations']),
                    'occupation_detail' => $this->faker->randomElement($archetype['details']),
                    'bio' => $this->faker->randomElement($archetype['bios']),
                    'phone' => '44400001'.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                    'schedule' => $this->faker->randomElement($archetype['schedules']),
                    'cleanliness' => $this->faker->randomElement(self::WEIGHTED_SCALE),
                    'parties' => $this->faker->randomElement(self::WEIGHTED_SCALE),
                    'guests' => $this->faker->randomElement(self::WEIGHTED_SCALE),
                    'works_from_home' => $this->faker->boolean($archetype['works_from_home_chance']),
                    'has_pets' => $pets[$index]['has'],
                    'accepts_pets' => $pets[$index]['accepts'],
                    'smokes' => $smoking[$index]['smokes'],
                    'accepts_smokers' => $smoking[$index]['accepts'],
                    'move_in_date' => $this->faker->dateTimeBetween('2026-12-01', '2027-02-28')->format('Y-m-d'),
                    ...$this->moneyAndRoom($archetype, $neighborhoodIds),
                ]);

                if ($archetype['type'] !== ProfileType::OfferingRoom) {
                    $preferred = $this->faker->randomElements($archetype['neighborhoods'], $this->faker->numberBetween(2, 3));
                    $profile->preferredNeighborhoods()->attach(
                        array_map(fn (string $name): int => $neighborhoodIds[$name], $preferred),
                    );
                }

                $index++;
            }
        }
    }

    /**
     * Budget for seeking profiles (at least 1,000 apart) or the room for offering_room, rounded to hundreds.
     *
     * @param  array<string, mixed>  $archetype
     * @param  array<string, int>  $neighborhoodIds
     * @return array<string, mixed>
     */
    private function moneyAndRoom(array $archetype, array $neighborhoodIds): array
    {
        [$low, $high] = $archetype['money'];

        if ($archetype['type'] === ProfileType::OfferingRoom) {
            return [
                'room_neighborhood_id' => $neighborhoodIds[$this->faker->randomElement($archetype['neighborhoods'])],
                'room_rent' => $this->faker->numberBetween(intdiv($low, 100), intdiv($high, 100)) * 100,
                'room_furnished' => $this->faker->boolean(60),
                'room_private_bathroom' => $this->faker->boolean(30),
                'room_description' => $this->faker->randomElement($archetype['room_descriptions']),
            ];
        }

        $budgetMin = $this->faker->numberBetween(intdiv($low, 100), intdiv($high - 1000, 100)) * 100;

        return [
            'budget_min' => $budgetMin,
            'budget_max' => $this->faker->numberBetween(intdiv($budgetMin + 1000, 100), intdiv($high, 100)) * 100,
        ];
    }

    /**
     * Non-binary profiles have no "same" or "other" gender option, so they accept anyone.
     */
    private function genderPreference(Gender $gender, string $kind): GenderPreference
    {
        return match (true) {
            $kind === 'any', $gender === Gender::NonBinary => GenderPreference::Any,
            $kind === 'same' => $gender === Gender::Female ? GenderPreference::Female : GenderPreference::Male,
            default => $gender === Gender::Female ? GenderPreference::Male : GenderPreference::Female,
        };
    }

    /**
     * Shuffled list of $total values following the given percentages.
     *
     * @param  array<int, string>  $percentages
     * @return list<string>
     */
    private function distribute(int $total, array $percentages): array
    {
        $values = [];

        foreach ($percentages as $percentage => $value) {
            array_push($values, ...array_fill(0, (int) round($total * $percentage / 100), $value));
        }

        return $this->faker->shuffleArray(array_slice($values, 0, $total));
    }
}
