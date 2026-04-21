<?php

namespace App\Application\UseCases;

use App\Domain\Entities\Profile;
use App\Domain\Repositories\ProfileRepositoryInterface;

class DeleteProfileUsecase
{
    private ProfileRepositoryInterface $profileRepository;

    public function __construct(ProfileRepositoryInterface $profileRepository)
    {
        $this->profileRepository = $profileRepository;
    }

    public function execute(int $id): void
    {
        $profile = $this->profileRepository->findById($id);

        if (!$profile) {
            throw new \Exception('Profile not found');
        }

        $this->profileRepository->delete($id);
    }
}
