<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Repositories\ProfileRepositoryInterface;
use App\Domain\Entities\Profile;
use App\Infrastructure\Persistence\Models\ProfileModel;

class EloquentProfileRepository implements ProfileRepositoryInterface
{
    public function findByName(string $name): ?Profile
    {
        $model = ProfileModel::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();
        return $model ? $this->map($model) : null;
    }

    public function findById(string $id): ?Profile
    {
        $model = ProfileModel::find($id);
        return $model ? $this->map($model) : null;
    }

    public function getAll(array $filters): array
    {
        $query = ProfileModel::query();

        if (isset($filters['gender'])) {
            $query->whereRaw('LOWER(gender)=?', [strtolower($filters['gender'])]);
        }

        if (isset($filters['country_id'])) {
            $query->where('country_id', $filters['country_id']);
        }

        if (isset($filters['age_group'])) {
            $query->whereRaw('LOWER(age_group)=?', [strtolower($filters['age_group'])]);
        }

        return $query->get()->map(fn($m) => $this->map($m))->toArray();
    }

    public function save(Profile $profile): Profile
    {
        ProfileModel::create([
            'id' => $profile->id,
            'name' => $profile->name,
            'gender' => $profile->gender,
            'gender_probability' => $profile->genderProbability,
            'sample_size' => $profile->sampleSize,
            'age' => $profile->age,
            'age_group' => $profile->ageGroup,
            'country_id' => $profile->countryId,
            'country_probability' => $profile->countryProbability,
        ]);

        return $profile;
    }

    public function delete(string $id): void
    {
        ProfileModel::destroy($id);
    }

    private function map($m): Profile
    {
        return new Profile(
            $m->id,
            $m->name,
            $m->gender,
            $m->gender_probability,
            $m->sample_size,
            $m->age,
            $m->age_group,
            $m->country_id,
            $m->country_probability,
            $m->created_at
        );
    }
}
