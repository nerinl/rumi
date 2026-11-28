<?php

namespace App\Services\Compatibility;

final class CriterionResult
{
    public const STRENGTH = 'strength';

    public const NEUTRAL = 'neutral';

    public const DIFFERENCE = 'difference';

    /**
     * @param  string  $kind  One of the STRENGTH, NEUTRAL or DIFFERENCE constants.
     * @param  string  $sentence  Sentence written from the viewer's perspective.
     * @param  string  $highlight  Short phrase for the profile cards.
     */
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly int $weight,
        public readonly float $factor,
        public readonly string $kind,
        public readonly string $sentence,
        public readonly string $highlight,
    ) {}

    public function points(): float
    {
        return $this->weight * $this->factor;
    }
}
