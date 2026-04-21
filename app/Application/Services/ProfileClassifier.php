<?php

namespace App\Application\Services;

use App\Domain\ValueObjects\AgeGroup;

class ProfileClassifier
{
    public function classify(array $gender, array $age, array $nation): array
    {
        if (!$gender['gender'] || $gender['count'] == 0) {
            throw new \Exception("Genderize");
        }

        if (!$age['age']) {
            throw new \Exception("Agify");
        }

        if (empty($nation['country'])) {
            throw new \Exception("Nationalize");
        }

        $topCountry = collect($nation['country'])
            ->sortByDesc('probability')
            ->first();

        return [
            'gender' => $gender['gender'],
            'gender_probability' => $gender['probability'],
            'sample_size' => $gender['count'],
            'age' => $age['age'],
            'age_group' => AgeGroup::fromAge($age['age']),
            'country_id' => $topCountry['country_id'],
            'country_probability' => $topCountry['probability'],
        ];
    }
}