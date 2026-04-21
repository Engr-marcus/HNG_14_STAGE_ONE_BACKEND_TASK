<?php

namespace App\Application\UseCases;

use App\Domain\Repositories\ProfileRepositoryInterface;
use App\Application\Services\ProfileClassifier;
use App\Infrastructure\External\AgifyClient;
use App\Infrastructure\External\NationalizeClient;
use App\Infrastructure\External\GenderizeClient;
use App\Application\DTOs\CreateProfileDTO;
use Ramsey\Uuid\Uuid;

class CreateProfileUseCase
{
    public function __construct(
        private ProfileRepositoryInterface $repo,
        private ProfileClassifier $classifier,
        private GenderizeClient $genderClient,
        private AgifyClient $ageClient,
        private NationalizeClient $nationClient
    ) {}

    public function execute(CreateProfileDTO $dto)
    {
        $existing = $this->repo->findByName($dto->name);

        if ($existing) {
            return [
                'exists' => true,
                'profile' => $existing
            ];
        }

        $gender = $this->genderClient->get($dto->name);
        $age = $this->ageClient->get($dto->name);
        $nation = $this->nationClient->get($dto->name);

        $data = $this->classifier->classify($gender, $age, $nation);

        $profile = new \App\Domain\Entities\Profile(
            id: Uuid::uuid7()->toString(),
            name: $dto->name,
            gender: $data['gender'],
            genderProbability: $data['gender_probability'],
            sampleSize: $data['sample_size'],
            age: $data['age'],
            ageGroup: $data['age_group'],
            countryId: $data['country_id'],
            countryProbability: $data['country_probability']
        );

        return [
            'exists' => false,
            'profile' => $this->repo->save($profile)
        ];
    }
}
