<?php

namespace App\Services;

use App\Helper\Helper;
use App\Repositories\ProfileRepositoryInterface;
use Throwable;

class ProfileService implements ProfileServiceInterface
{
    protected $profileRepository;

    public function __construct(ProfileRepositoryInterface $profileRepository)
    {
        $this->profileRepository = $profileRepository;
    }

    public function FindOneService($request)
    {
        try {
            $currentUser = Helper::GetAuthUser($request);
            $user = $this->profileRepository->FindOne($currentUser->username);
            if($user) {
                return response()->json(['message' => 'Data profile tersebut berhasil ditampilkan', 'data' => $user],200);
            } else {
                return response()->json(['message' => 'Data profile tersebut tidak ada!', 'data' => null],400);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null],500);
        }
    }

    public function UpdateService($request)
    {
        try {
            $currentUser = Helper::GetAuthUser($request);
            $user = $this->profileRepository->FindOne($currentUser->username);
            if($user) {
                $data = [
                    'first_name' => $request->first_name ? $request->first_name : $user->first_name,
                    'last_name' => $request->last_name ? $request->last_name : $user->last_name,
                    'address' => $request->address ? $request->address : $user->address,
                    'phone_number' => $request->phone_number ? $request->phone_number : $user->phone_number,
                    'status' => $request->status ? $request->status : $user->status,
                    'updated_at' => date("Y-m-d H:i:s"),
                    'updated_by_uuid' => $currentUser->uuid,
                    'updated_by_username' => $currentUser->username
                ];
                $this->profileRepository->Update($currentUser->username, $data);
                return response()->json(['message' => 'Data profile tersebut berhasil diupdate!', 'data' => $data],200);
            } else {
                return response()->json(['message' => 'Data profile tersebut tidak ada!', 'data' => null],400);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null],500);
        }
    }
}