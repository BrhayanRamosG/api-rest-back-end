<?php

namespace App\Repositories;

use App\Models\AuthUser;

class AuthRepository
{
    public function getAll()
    {
        return AuthUser::all();
    }

    public function findById(string $id): ?AuthUser
    {
        return AuthUser::find($id);
    }

    public function create(array $data): AuthUser
    {
        return AuthUser::create($data);
    }

    public function update(AuthUser $authUser, array $data): AuthUser
    {
        $authUser->update($data);
        return $authUser;
    }

    public function patch(AuthUser $authUser, array $data): AuthUser
    {
        $authUser->fill($data);
        $authUser->save();
        return $authUser;
    }

    public function delete(AuthUser $authUser): bool
    {
        return $authUser->delete();
    }
}
