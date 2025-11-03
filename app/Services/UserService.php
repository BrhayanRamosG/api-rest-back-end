<?php

namespace App\Services;

use App\Exceptions\CustomException;
use App\Repositories\UserRepository;
use App\Traits\LogsRegistry;

class UserService
{
    use LogsRegistry;

    public function __construct(
        private UserRepository $repository
    ) {}

    public function listAll()
    {
        return $this->repository->getAll();
    }

    public function findById(string $id)
    {
        $user = $this->repository->findById($id);
        if (!$user) {
            throw new CustomException("Usuario no encontrado", 404);
        }
        return $user;
    }

    public function create(array $data)
    {
        $user =  $this->repository->create($data);
        $this->log('users', null, $user->toArray());
        return $user;
    }

    public function update(string $id, array $data)
    {
        $user = $this->findById($id);

        $old = $user->toArray();

        $updated = $this->repository->update($user, $data);

        $this->log('users', $old, $updated->toArray());

        return $updated;
    }

    public function patch(string $id, array $data)
    {
        $user = $this->findById($id);

        $old = $user->toArray();

        $updated = $this->repository->patch($user, $data);

        $this->log('users', $old, $updated->toArray());

        return $updated;
    }


    public function delete(string $id)
    {
        $user = $this->findById($id);

        $old = $user->toArray();

        $deleted = $this->repository->delete($user);

        $userDeleted = ['id' => $id];

        $this->log('users', $old, $userDeleted);

        return $deleted;
    }
}
