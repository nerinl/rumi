<?php

namespace App\Http\Controllers;

use App\Enums\Gender;
use App\Enums\GenderPreference;
use App\Enums\Occupation;
use App\Enums\ProfileType;
use App\Enums\Schedule;
use App\Http\Requests\StoreRoomieProfileRequest;
use App\Http\Requests\UpdateRoomieProfileRequest;
use App\Http\Resources\RoomieProfileFormResource;
use App\Models\Neighborhood;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class RoomieProfileController extends Controller
{
    public function create(Request $request): Response|RedirectResponse
    {
        if ($request->user()->roomieProfile()->exists()) {
            return to_route('roomie-profile.edit');
        }

        return Inertia::render('roomie-profile/create', [
            'options' => $this->formOptions(),
        ]);
    }

    public function store(StoreRoomieProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->roomieProfile()->exists()) {
            return to_route('explore');
        }

        DB::transaction(function () use ($request, $user): void {
            $profile = $user->roomieProfile()->create($request->profileAttributes());
            $profile->preferredNeighborhoods()->sync($request->preferredNeighborhoodIds());
        });

        return to_route('explore')
            ->with('success', 'Tu perfil está listo. Estas son las personas más compatibles contigo.');
    }

    public function edit(Request $request): Response
    {
        // Query instead of the relation property, so the profile is not attached
        // to the user that HandleInertiaRequests shares with the page.
        $profile = $request->user()->roomieProfile()->firstOrFail();

        return Inertia::render('roomie-profile/edit', [
            'profile' => (new RoomieProfileFormResource($profile))->resolve($request),
            'options' => $this->formOptions(),
        ]);
    }

    /**
     * Fields that do not apply to the new type end up as null, and the preferred
     * neighborhoods are emptied when the profile now offers a room.
     */
    public function update(UpdateRoomieProfileRequest $request): RedirectResponse
    {
        $profile = $request->user()->roomieProfile()->firstOrFail();

        DB::transaction(function () use ($request, $profile): void {
            $profile->update($request->profileAttributes());
            $profile->preferredNeighborhoods()->sync($request->preferredNeighborhoodIds());
        });

        return to_route('roomie-profile.edit')->with('success', 'Cambios guardados.');
    }

    /**
     * Options for the profile form selects and toggles.
     *
     * @return array<string, list<array<string, mixed>>>
     */
    private function formOptions(): array
    {
        return [
            'types' => ProfileType::optionsWithDescription(),
            'genders' => Gender::options(),
            'occupations' => Occupation::options(),
            'schedules' => Schedule::optionsWithDescription(),
            'gender_preferences' => GenderPreference::options(),
            'neighborhoods' => Neighborhood::query()
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(fn (Neighborhood $neighborhood): array => [
                    'id' => $neighborhood->id,
                    'name' => $neighborhood->name,
                ])
                ->all(),
        ];
    }
}
