<?php

namespace App\Services\Compatibility;

final class CompatibilityResult
{
    private const MAX_STRENGTHS = 3;

    /**
     * @param  list<CriterionResult>  $criteria  In the order of CompatibilityService::WEIGHTS.
     */
    public function __construct(
        public readonly int $score,
        public readonly string $label,
        public readonly array $criteria,
    ) {}

    /**
     * Short phrases for the profile cards: the strongest criteria, at most three.
     *
     * @return list<string>
     */
    public function highlights(): array
    {
        return array_map(
            fn (CriterionResult $criterion): string => $criterion->highlight,
            $this->topStrengths(),
        );
    }

    /**
     * Joins the criteria sentences: strengths first, then differences or,
     * when there are none, the weakest neutral criterion.
     */
    public function explanation(): string
    {
        $sentences = array_map(
            fn (CriterionResult $criterion): string => $criterion->sentence,
            $this->topStrengths(),
        );

        $differences = $this->criteriaOfKind(CriterionResult::DIFFERENCE);

        if ($differences !== []) {
            $sentences[] = 'A tomar en cuenta:';

            foreach ($differences as $difference) {
                $sentences[] = $difference->sentence;
            }
        } else {
            $neutrals = $this->criteriaOfKind(CriterionResult::NEUTRAL);
            usort($neutrals, fn (CriterionResult $a, CriterionResult $b): int => $a->points() <=> $b->points());

            if ($neutrals !== []) {
                $sentences[] = $neutrals[0]->sentence;
            }
        }

        return implode(' ', $sentences);
    }

    /**
     * Strengths sorted by points, highest first. usort is stable, so ties
     * keep the order of the weights table.
     *
     * @return list<CriterionResult>
     */
    private function topStrengths(): array
    {
        $strengths = $this->criteriaOfKind(CriterionResult::STRENGTH);
        usort($strengths, fn (CriterionResult $a, CriterionResult $b): int => $b->points() <=> $a->points());

        return array_slice($strengths, 0, self::MAX_STRENGTHS);
    }

    /**
     * @return list<CriterionResult>
     */
    private function criteriaOfKind(string $kind): array
    {
        return array_values(array_filter(
            $this->criteria,
            fn (CriterionResult $criterion): bool => $criterion->kind === $kind,
        ));
    }
}
