<?php

namespace App\Application\UseCases;

use App\Domain\Repositories\ProfileRepositoryInterface;

class GetProfileUseCase
{
    public function __construct(
        private ProfileRepositoryInterface $repo
    ) {}

    public function execute(string $id)
    {
        return $this->repo->findById($id);
    }
}
