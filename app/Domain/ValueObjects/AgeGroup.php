<?php

namespace App\Domain\ValueObjects;

class AgeGroup
{
    public static function fromAge(int $age): string
    {
        return match (true) {
            $age <= 12 => 'child',
            $age <= 19 => 'teenager',
            $age <= 59 => 'adult',
            default => 'senior',
        };
    }
}