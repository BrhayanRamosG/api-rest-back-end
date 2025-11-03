<?php

namespace App\Http\Controllers;

use App\Exceptions\Traits\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\AuthUserRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(
        private AuthService $authService
    ) {}

    public function register(AuthUserRequest $request)
    {
        $data = $request->validated();

        $token = $this->authService->create($data);

        return $this->successResponse($token, 'Usuario creado correctamente.', 201);
    }

    public function login(Request $request)
    {
        $email = $request['email'];

        $credentials = $request->only('email', 'password');

        if (!$token = JWTAuth::attempt($credentials)) {
            return $this->errorResponse('Credenciales inválidas', 401);
        }

        $token = $this->authService->login($token, $email);

        return $this->successResponse($token, 'Autenticación exitosa.');
    }

    public function recover(string $email)
    {
        Mail::raw('Ingresa para restablecer tu contraseña', function ($m) use ($email) {
            $m->to($email)->subject('Recuperación de contraseña');
        });
        return $this->successResponse(null, 'Correo de recuperación enviado correctamente.');
    }
}
