<?php

use App\Enums\Gender;
use App\Enums\GenderPreference;
use App\Enums\ProfileType;
use App\Models\Neighborhood;
use App\Models\RoomieProfile;
use App\Models\User;
use App\Services\Compatibility\CompatibilityService;
use Illuminate\Database\Eloquent\Collection;

beforeEach(function () {
    $this->compatibility = app(CompatibilityService::class);
});

/**
 * In-memory neighborhood with a fixed id, so no database is needed.
 */
function makeNeighborhood(string $name): Neighborhood
{
    $ids = [
        'Tequisquiapan' => 1,
        'Jardín' => 2,
        'Centro Histórico' => 3,
        'Del Valle' => 4,
        'Lomas 4ª Sección' => 5,
    ];

    $neighborhood = Neighborhood::make(['name' => $name]);
    $neighborhood->id = $ids[$name];

    return $neighborhood;
}

/**
 * In-memory profile with its user and preferred neighborhoods set as relations.
 *
 * @param  array<string, mixed>  $attributes
 * @param  list<string>  $preferredNeighborhoods
 */
function makeProfile(int $id, string $fullName, array $attributes, array $preferredNeighborhoods = []): RoomieProfile
{
    $profile = RoomieProfile::make($attributes);
    $profile->id = $id;
    $profile->setRelation('user', User::make(['name' => $fullName]));
    $profile->setRelation('preferredNeighborhoods', new Collection(
        array_map(fn (string $name): Neighborhood => makeNeighborhood($name), $preferredNeighborhoods),
    ));

    return $profile;
}

/**
 * @param  array<string, mixed>  $overrides
 * @param  list<string>|null  $preferredNeighborhoods
 */
function marianaProfile(array $overrides = [], ?array $preferredNeighborhoods = null, int $id = 1): RoomieProfile
{
    return makeProfile($id, 'Mariana López', array_merge([
        'type' => ProfileType::SeekingRoom,
        'age' => 24,
        'gender' => Gender::Female,
        'roommate_gender_preference' => GenderPreference::Female,
        'schedule' => 'day',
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
        'is_active' => true,
    ], $overrides), $preferredNeighborhoods ?? ['Tequisquiapan', 'Jardín', 'Centro Histórico', 'Del Valle']);
}

/**
 * @param  array<string, mixed>  $overrides
 * @param  list<string>  $preferredNeighborhoods
 */
function andreaProfile(array $overrides = [], array $preferredNeighborhoods = [], int $id = 2): RoomieProfile
{
    return makeProfile($id, 'Andrea Ramírez', array_merge([
        'type' => ProfileType::OfferingRoom,
        'age' => 27,
        'gender' => Gender::Female,
        'roommate_gender_preference' => GenderPreference::Female,
        'schedule' => 'day',
        'cleanliness' => 5,
        'parties' => 2,
        'guests' => 4,
        'works_from_home' => true,
        'has_pets' => true,
        'accepts_pets' => true,
        'smokes' => false,
        'accepts_smokers' => false,
        'move_in_date' => '2026-12-01',
        'room_neighborhood_id' => makeNeighborhood('Tequisquiapan')->id,
        'room_rent' => 4200,
        'is_active' => true,
    ], $overrides), $preferredNeighborhoods);
}

function danielaProfile(): RoomieProfile
{
    return makeProfile(3, 'Daniela Torres', [
        'type' => ProfileType::OfferingRoom,
        'age' => 30,
        'gender' => Gender::Female,
        'roommate_gender_preference' => GenderPreference::Any,
        'schedule' => 'night',
        'cleanliness' => 2,
        'parties' => 3,
        'guests' => 2,
        'works_from_home' => false,
        'has_pets' => false,
        'accepts_pets' => true,
        'smokes' => false,
        'accepts_smokers' => false,
        'move_in_date' => '2027-01-10',
        'room_neighborhood_id' => makeNeighborhood('Centro Histórico')->id,
        'room_rent' => 3800,
        'is_active' => true,
    ]);
}

/**
 * Every field passes the filters against Mariana except smoking.
 *
 * @param  array<string, mixed>  $overrides
 */
function sofiaProfile(array $overrides = []): RoomieProfile
{
    return makeProfile(4, 'Sofía Navarro', array_merge([
        'type' => ProfileType::OfferingRoom,
        'age' => 26,
        'gender' => Gender::Female,
        'roommate_gender_preference' => GenderPreference::Female,
        'schedule' => 'day',
        'cleanliness' => 4,
        'parties' => 2,
        'guests' => 2,
        'works_from_home' => false,
        'has_pets' => false,
        'accepts_pets' => true,
        'smokes' => true,
        'accepts_smokers' => true,
        'move_in_date' => '2026-12-15',
        'room_neighborhood_id' => makeNeighborhood('Jardín')->id,
        'room_rent' => 4000,
        'is_active' => true,
    ], $overrides));
}

test('mariana and andrea pass the filters and score 88 as very compatible', function () {
    $mariana = marianaProfile();
    $andrea = andreaProfile();

    $result = $this->compatibility->evaluate($mariana, $andrea);

    expect($this->compatibility->passesHardFilters($mariana, $andrea))->toBeTrue()
        ->and($result->score)->toBe(88)
        ->and($result->label)->toBe('Muy compatibles');
});

test('mariana and daniela pass the filters and score 80 as compatible', function () {
    $mariana = marianaProfile();
    $daniela = danielaProfile();

    $result = $this->compatibility->evaluate($mariana, $daniela);

    expect($this->compatibility->passesHardFilters($mariana, $daniela))->toBeTrue()
        ->and($result->score)->toBe(80)
        ->and($result->label)->toBe('Compatibles');
});

test('the score is the same no matter who is viewing', function (RoomieProfile $other) {
    $mariana = marianaProfile();

    $fromMariana = $this->compatibility->evaluate($mariana, $other);
    $fromOther = $this->compatibility->evaluate($other, $mariana);

    expect($fromOther->score)->toBe($fromMariana->score);
})->with([
    'andrea' => fn () => andreaProfile(),
    'daniela' => fn () => danielaProfile(),
]);

test('two profiles seeking a room do not see each other', function () {
    $mariana = marianaProfile();
    $otherSeeker = marianaProfile(id: 10);

    expect($this->compatibility->passesHardFilters($mariana, $otherSeeker))->toBeFalse();
});

test('two profiles offering a room do not see each other', function () {
    $offerWithBudget = ['budget_min' => 3500, 'budget_max' => 5000];
    $andrea = andreaProfile($offerWithBudget, preferredNeighborhoods: ['Tequisquiapan']);
    $otherOwner = andreaProfile($offerWithBudget, preferredNeighborhoods: ['Tequisquiapan'], id: 10);

    expect($this->compatibility->passesHardFilters($andrea, $otherOwner))->toBeFalse();
});

test('two profiles seeking a partner see each other', function () {
    $partnerSeeker = ['type' => ProfileType::SeekingPartner];
    $mariana = marianaProfile($partnerSeeker);
    $otherPartnerSeeker = marianaProfile($partnerSeeker, id: 10);

    expect($this->compatibility->passesHardFilters($mariana, $otherPartnerSeeker))->toBeTrue();
});

test('a room more than 10% above the maximum budget is hidden', function () {
    $mariana = marianaProfile();
    $andrea = andreaProfile(['room_rent' => 5600]);

    expect($this->compatibility->passesHardFilters($mariana, $andrea))->toBeFalse();
});

test('a room up to 10% above the maximum budget is shown with a budget factor of 0.4', function () {
    $mariana = marianaProfile();
    $andrea = andreaProfile(['room_rent' => 5400]);

    $result = $this->compatibility->evaluate($mariana, $andrea);

    expect($this->compatibility->passesHardFilters($mariana, $andrea))->toBeTrue()
        ->and(collect($result->criteria)->firstWhere('key', 'budget')->factor)->toBe(0.4);
});

test('partially overlapping budgets without a room give a budget factor of 0.7', function () {
    $mariana = marianaProfile(['type' => ProfileType::SeekingPartner, 'budget_min' => 3000, 'budget_max' => 5000]);
    $partner = marianaProfile(['type' => ProfileType::SeekingPartner, 'budget_min' => 4000, 'budget_max' => 6000], id: 10);

    $result = $this->compatibility->evaluate($mariana, $partner);

    expect($this->compatibility->passesHardFilters($mariana, $partner))->toBeTrue()
        ->and(collect($result->criteria)->firstWhere('key', 'budget')->factor)->toBe(0.7);
});

test('budgets that do not overlap without a room are hidden', function () {
    $mariana = marianaProfile(['type' => ProfileType::SeekingPartner, 'budget_min' => 3000, 'budget_max' => 4000]);
    $partner = marianaProfile(['type' => ProfileType::SeekingPartner, 'budget_min' => 4500, 'budget_max' => 6000], id: 10);

    expect($this->compatibility->passesHardFilters($mariana, $partner))->toBeFalse();
});

test('a room outside the preferred neighborhoods is hidden', function () {
    $mariana = marianaProfile(preferredNeighborhoods: ['Centro Histórico']);
    $andrea = andreaProfile(['room_neighborhood_id' => makeNeighborhood('Lomas 4ª Sección')->id]);

    expect($this->compatibility->passesHardFilters($mariana, $andrea))->toBeFalse();
});

test('a seeker without preferred neighborhoods sees a room in any neighborhood', function () {
    $mariana = marianaProfile(preferredNeighborhoods: []);
    $andrea = andreaProfile(['room_neighborhood_id' => makeNeighborhood('Lomas 4ª Sección')->id]);

    expect($this->compatibility->passesHardFilters($mariana, $andrea))->toBeTrue();
});

test('a pet hides the profiles from someone who does not accept pets', function (array $marianaOverrides, array $andreaOverrides) {
    $mariana = marianaProfile($marianaOverrides);
    $andrea = andreaProfile($andreaOverrides);

    expect($this->compatibility->passesHardFilters($mariana, $andrea))->toBeFalse()
        ->and($this->compatibility->passesHardFilters($andrea, $mariana))->toBeFalse();
})->with([
    'andrea has a pet and mariana does not accept pets' => [['accepts_pets' => false], []],
    'mariana has a pet and andrea does not accept pets' => [['has_pets' => true], ['accepts_pets' => false]],
]);

test('sofía is hidden from mariana only because she smokes', function () {
    $mariana = marianaProfile();

    expect($this->compatibility->passesHardFilters($mariana, sofiaProfile()))->toBeFalse()
        ->and($this->compatibility->passesHardFilters(sofiaProfile(), $mariana))->toBeFalse()
        ->and($this->compatibility->passesHardFilters($mariana, sofiaProfile(['smokes' => false])))->toBeTrue();
});

test('the gender preference decides who can be seen', function (GenderPreference $marianaPreference, Gender $andreaGender, bool $visible) {
    $mariana = marianaProfile(['roommate_gender_preference' => $marianaPreference]);
    $andrea = andreaProfile(['gender' => $andreaGender]);

    expect($this->compatibility->passesHardFilters($mariana, $andrea))->toBe($visible)
        ->and($this->compatibility->passesHardFilters($andrea, $mariana))->toBe($visible);
})->with([
    'female preference against a man' => [GenderPreference::Female, Gender::Male, false],
    'female preference against a non binary person' => [GenderPreference::Female, Gender::NonBinary, false],
    'any preference against a man' => [GenderPreference::Any, Gender::Male, true],
]);

test('the score label follows the score ranges', function (int $score, string $label) {
    expect($this->compatibility->labelFor($score))->toBe($label);
})->with([
    'lowest very compatible' => [85, 'Muy compatibles'],
    'highest compatible' => [84, 'Compatibles'],
    'lowest could work' => [50, 'Podría funcionar'],
    'highest not very compatible' => [49, 'Poco compatibles'],
]);

test('the explanation for mariana about andrea lists strengths and then differences', function () {
    $result = $this->compatibility->evaluate(marianaProfile(), andreaProfile());

    expect($result->explanation())->toBe(
        'Los dos tienen horario de día. La renta queda dentro de tu presupuesto. '
        .'Piensan igual sobre las reuniones en casa. '
        .'A tomar en cuenta: Andrea recibe visitas más seguido que tú.'
    );
});

test('the card highlights are the three strongest criteria', function () {
    $result = $this->compatibility->evaluate(marianaProfile(), andreaProfile());

    expect($result->highlights())->toBe([
        'Horarios compatibles',
        'Dentro del presupuesto',
        'Igual con las reuniones',
    ]);
});
