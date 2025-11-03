<?php

namespace App\Services;

use App\Exceptions\CustomException;
use App\Repositories\ProfileRepository;
use App\Traits\LogsRegistry;

class ProfileService
{
    use LogsRegistry;

    public function __construct(
        private ProfileRepository $repository
    ) {}

    public function listAll()
    {
        return $this->repository->getAll();
    }

    public function findById(string $id)
    {
        $profiles = $this->repository->findById($id);
        if (!$profiles) {
            throw new CustomException("Perfil no encontrado", 404);
        }
        return $profiles;
    }

    public function create(array $data)
    {
        $profiles =  $this->repository->create($data);
        $this->log('profiles', null, $profiles->toArray());
        return $profiles;
    }

    public function update(string $id, array $data)
    {
        $profiles = $this->findById($id);

        $old = $profiles->toArray();

        $updated = $this->repository->update($profiles, $data);

        $this->log('profiles', $old, $updated->toArray());

        return $updated;
    }

    public function patch(string $id, array $data)
    {
        $profiles = $this->findById($id);

        $old = $profiles->toArray();

        $updated = $this->repository->patch($profiles, $data);

        $this->log('profiles', $old, $updated->toArray());

        return $updated;
    }


    public function delete(string $id)
    {
        $profiles = $this->findById($id);

        $old = $profiles->toArray();

        $deleted = $this->repository->delete($profiles);

        $profilesDeleted = ['id' => $id];

        $this->log('profiles', $old, $profilesDeleted);

        return $deleted;
    }
}
