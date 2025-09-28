<?php

namespace App\Services;

use App\Models\User;
use App\Helper\Helper;
use Tymon\JWTAuth\JWT;
use Illuminate\Support\Facades\Hash;
use App\Repositories\AuthRepositoryInterface;
use Throwable;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService implements AuthServiceInterface 
{
    protected $authRepository;

    public function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    public function Register($username, array $data)
    {
        try {
            $user = $this->authRepository->FindOne($username);
            if($user) {
                return response()->json(['message' => 'User ini sudah terdaftar di aplikasi ini!', 'data' => null], 400);
            }
            $uuid = Helper::GenerateUUID();
            $array = [
                'uuid' => $uuid,
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'status' => 'pending',
                'role' => 'user',
                'created_at' => date('Y-m-d H:i:s'),
                'created_by_uuid' => $uuid,
                'created_by_username' => $data['username']
            ];
            $this->authRepository->Create($array);
            return response()->json(['message' => 'Data user baru telah berhasil ditambahkan!', 'data' => $array], 200);
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }

    public function Login($username, $request)
    {
        try {
            $user = $this->authRepository->FindOne($username);
            if(!$user) {
                return response()->json(['message' => 'User ini belum terdaftar di aplikasi ini!', 'data' => null], 400);
            }
            if(!Helper::CheckPassword($user->password, $request->password)) {
                return response()->json(['message' => 'Password ini tidak sesuai! Silakan coba lagi!', 'data' => null], 400);
            }
            $credentials = $request->only('username','password');
            $token = JWTAuth::attempt($credentials);
            if(!$token) {
                return response()->json(['message' => 'Token tidak berhasil digenerate!', 'data' => null], 400);
            }
            $array = [
                'uuid' => $user->uuid,
                'username' => $user->username,
                'email' => $user->email,
                'status' => $user->status,
                'role' => $user->role,
                'token' => $token
            ];
            return response()->json(['message' => 'User sudah berhasil login!', 'data' => $array], 200);
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }
}