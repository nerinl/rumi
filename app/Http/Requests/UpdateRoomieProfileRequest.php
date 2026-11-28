<?php

namespace App\Http\Requests;

/**
 * Same rules as the questionnaire, except that a move-in date already saved
 * in the past is still accepted, so an old profile can be edited without
 * touching its date.
 */
class UpdateRoomieProfileRequest extends StoreRoomieProfileRequest
{
    /**
     * @return list<string>
     */
    protected function moveInDateRules(): array
    {
        // Query instead of the relation property, so the profile is not attached
        // to the user that HandleInertiaRequests shares with the page.
        $savedDate = $this->user()->roomieProfile()->value('move_in_date');

        if ($savedDate !== null && $this->input('move_in_date') === substr((string) $savedDate, 0, 10)) {
            return ['required', 'date'];
        }

        return parent::moveInDateRules();
    }
}
