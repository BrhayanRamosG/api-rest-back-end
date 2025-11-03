<?php

namespace App\Services;

use App\Exceptions\CustomException;
use App\Models\AuthUser;
use App\Models\Profile;
use App\Models\User;
use App\Repositories\AuthRepository;
use App\Traits\LogsRegistry;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    use LogsRegistry;

    public function __construct(
        private AuthRepository $authUserRepository
    ) {}

    public function login(string $token, string $email)
    {

        $user = JWTAuth::setToken($token)->toUser();

        $userDetail = User::where('email', $email)->first();

        $profile = Profile::where('_id', $userDetail['profile_id'])->first();

        $sections = $profile?->sections ?? [];

        $customClaims = [
            'sections' => $sections,
            'profile' => $profile?->name ?? 'Sin perfil'
        ];

        $this->log('auths', null, $user->toArray());
        return JWTAuth::claims($customClaims)->fromUser($user);
    }

    public function listAll()
    {
        return $this->authUserRepository->getAll();
    }

    public function findById(string $id)
    {
        $authUser = $this->authUserRepository->findById($id);
        if (!$authUser) {
            throw new CustomException("Usuario no encontrado", 404);
        }
        return $authUser;
    }

    public function create(array $data)
    {
        $data['password'] = Hash::make($data['password']);

        $profile = Profile::where('name', $data['profile_name'] ?? 'User')->first();

        // Si no existe, crea perfil por defecto
        if (!$profile) {
            $profile = Profile::create([
                'name' => 'User',
                'sections' => ['products'],
                'code' => 'PROF' . time()
            ]);
        }

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'profile_id' => $profile->_id
        ]);

        $user = AuthUser::create($data);

        $customClaims = [
            'sections' => $profile->sections,
            'profile' => $profile?->name ?? 'Sin perfil'
        ];
        $this->log('auths', null, $user->toArray());
        return JWTAuth::claims($customClaims)->fromUser($user);
    }

    public function update(string $id, array $data)
    {
        $authUser = $this->findById($id);

        $old = $authUser->toArray();

        $updated = $this->authUserRepository->update($authUser, $data);

        $this->log('auths', $old, $updated->toArray());

        return $updated;
    }

    public function patch(string $id, array $data)
    {
        $authUser = $this->findById($id);

        $old = $authUser->toArray();

        $updated = $this->authUserRepository->patch($authUser, $data);

        $this->log('auths', $old, $updated->toArray());

        return $updated;
    }


    public function delete(string $id)
    {
        $authUser = $this->findById($id);

        $old = $authUser->toArray();

        $deleted = $this->authUserRepository->delete($authUser);

        $authUserDeleted = ['id' => $id];

        $this->log('auths', $old, $authUserDeleted);

        return $deleted;
    }
}
