<?php

namespace App\Http\Controllers;

use App\Enums\Gender;
use App\Enums\GenderPreference;
use App\Enums\Occupation;
use App\Enums\ProfileType;
use App\Enums\Schedule;
use App\Http\Requests\StoreRoomieProfileRequest;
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
            // TODO(post-hackaton): redirigir a roomie-profile.edit cuando /mi-perfil exista (fase 7).
            return to_route('explore');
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
