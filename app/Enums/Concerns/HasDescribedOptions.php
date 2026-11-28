<?php

namespace App\Enums\Concerns;

trait HasDescribedOptions
{
    /**
     * Get the helper text shown under the option in the profile form.
     */
    abstract public function description(): string;

    /**
     * Get the cases for the profile form, including their helper text.
     *
     * @return list<array{value: string, label: string, description: string}>
     */
    public static function optionsWithDescription(): array
    {
        return array_map(
            fn (self $case): array => [
                'value' => $case->value,
                'label' => $case->label(),
                'description' => $case->description(),
            ],
            self::cases(),
        );
    }
}
