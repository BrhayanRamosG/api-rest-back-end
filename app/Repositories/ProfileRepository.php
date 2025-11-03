<?php

namespace App\Repositories;

use App\Models\Profile;

class ProfileRepository
{
    public function getAll()
    {
        return Profile::all();
    }

    public function findById(string $id): ?Profile
    {
        return Profile::find($id);
    }

    public function create(array $data): Profile
    {
        return Profile::create($data);
    }

    public function update(Profile $product, array $data): Profile
    {
        $product->update($data);
        return $product;
    }

    public function patch(Profile $product, array $data): Profile
    {
        $product->fill($data);
        $product->save();
        return $product;
    }

    public function delete(Profile $product): bool
    {
        return $product->delete();
    }
}
