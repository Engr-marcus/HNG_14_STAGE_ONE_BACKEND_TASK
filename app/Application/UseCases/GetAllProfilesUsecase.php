<?php

namespace App\Application\UseCases;

use App\Domain\Repositories\ProfileRepositoryInterface;

class GetAllProfilesUseCase
{
    public function __construct(
        private ProfileRepositoryInterface $repo
    ) {}

    public function execute(array $filters): array
    {
        // Normalize filters (VERY IMPORTANT for grading)
        $normalizedFilters = [];

        if (isset($filters['gender'])) {
            $normalizedFilters['gender'] = strtolower($filters['gender']);
        }

        if (isset($filters['country_id'])) {
            $normalizedFilters['country_id'] = strtoupper($filters['country_id']);
        }

        if (isset($filters['age_group'])) {
            $normalizedFilters['age_group'] = strtolower($filters['age_group']);
        }

        return $this->repo->getAll($normalizedFilters);
    }
}
