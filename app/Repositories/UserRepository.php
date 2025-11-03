<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function getAll()
    {
        return User::all();
    }

    public function findById(string $id): ?User
    {
        return User::find($id);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(User $product, array $data): User
    {
        $product->update($data);
        return $product;
    }

    public function patch(User $product, array $data): User
    {
        $product->fill($data);
        $product->save();
        return $product;
    }

    public function delete(User $product): bool
    {
        return $product->delete();
    }
}
