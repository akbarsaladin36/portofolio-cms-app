<?php

namespace App\Services;

use App\Helper\Helper;
use App\Repositories\UserRepositoryInterface;
use Throwable;

class UserService implements UserServiceInterface
{

    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function FindAllService()
    {
        try {
            $users = $this->userRepository->FindAll();
            if($users) {
                return response()->json(['message' => 'Data semua user sudah berhasil ditampilkan!', 'data' => $users], 200);
            } else {
                return response()->json(['message' => 'Data semua user kosong!', 'data' => null], 200);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }

    public function FindOneService($username)
    {
        try {
            $user = $this->userRepository->FindOne($username);
            if($user) {
                return response()->json(['message' => 'Data user sudah berhasil ditampilkan!', 'data' => $user], 200);
            } else {
                return response()->json(['message' => 'Data user tersebut kosong!', 'data' => null], 400);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }

    public function CreateService($request, array $data)
    {
        try {
            $user = $this->userRepository->FindOne($request->username);
            if($user) {
                return response()->json(['message' => 'Data user tersebut sudah didaftarkan di aplikasi!', 'data' => null], 400);
            }
            $uuid = Helper::GenerateUUID();
            $hashPassword = Helper::HashPassword($data['password']);
            $currentUser = Helper::GetAuthUser($request);
            $array = [
                'uuid' => $uuid,
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => $hashPassword,
                'role' => 'user',
                'status' => 'pending',
                'created_at' => date("Y-m-d H:i:s"),
                'created_by_uuid' => $currentUser->uuid,
                'created_by_username' => $currentUser->username
            ];
            $this->userRepository->Create($array);
            return response()->json(['message' => 'Data user baru sudah berhasil ditambahkan!', 'data' => $array], 200);
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }

    public function UpdateService($username, $request, array $data)
    {
        try {
            $user = $this->userRepository->FindOne($username);
            if(!$user) {
                return response()->json(['message' => 'Data user tidak ada atau tidak terdaftar!', 'data' => null], 400);
            }
            $currentUser = Helper::GetAuthUser($request);
            $array = [
                'first_name' => $data['first_name'] ? $data['first_name'] : $user->first_name,
                'last_name' => $data['last_name'] ? $data['last_name'] : $user->last_name,
                'address' => $data['address'] ? $data['address'] : $user->address,
                'phone_number' => $data['phone_number'] ? $data['phone_number'] : $user->phone_number,
                'status' => $data['status'] ? $data['status'] : $user->status,
                'updated_at' => date("Y-m-d H:i:s"),
                'updated_by_uuid' => $currentUser->uuid,
                'updated_by_username' => $currentUser->username
            ];
            $this->userRepository->Update($username, $array);
            return response()->json(['message' => 'Data user ini sudah berhasil diupdate!', 'data' => $array], 200);
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }

    public function DeleteService($username)
    {
        try {
            $user = $this->userRepository->FindOne($username);
            if(!$user) {
                return response()->json(['message' => 'Data user tidak ada atau tidak terdaftar!', 'data' => null], 400);
            }
            $this->userRepository->Delete($username);
            return response()->json(['message' => 'Data user ini sudah berhasil dihapus!', 'data' => null], 200);
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }
}