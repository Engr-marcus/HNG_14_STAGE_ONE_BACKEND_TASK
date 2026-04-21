<?php

namespace App\Domain\Entities;

   class Profile
{
    public function __construct(
        public string $id,
        public string $name,
        public string $gender,
        public float $genderProbability,
        public int $sampleSize,
        public int $age,
        public string $ageGroup,
        public string $countryId,
        public float $countryProbability
    ) {}
}
