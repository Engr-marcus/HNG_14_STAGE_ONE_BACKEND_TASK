<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Profile;

interface ProfileRepositoryInterface
{
    public function findByName(string $name): ?Profile;

    public function findById(string $id): ?Profile;

    public function getAll(array $filters): array;

    public function save(Profile $profile): Profile;
    
    public function delete(string $id): void;
}