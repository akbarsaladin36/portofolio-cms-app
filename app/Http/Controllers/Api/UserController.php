<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UserServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserServiceInterface $userService)
    {
        $this->userService = $userService;
    }

    public function GetUsers()
    {
        return $this->userService->FindAllService();
    }

    public function GetUser(string $username)
    {
        return $this->userService->FindOneService($username);
    }

    public function CreateUser(Request $request)
    {
        $data = [
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password
        ];
        return $this->userService->CreateService($request, $data);
    }

    public function UpdateUser(Request $request, string $username)
    {
        $data = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'address' => $request->address,
            'phone_number' => $request->phone_number,
            'status' => $request->status
        ];
        return $this->userService->UpdateService($username, $request, $data);
    }

    public function DeleteUser(string $username)
    {
        return $this->userService->DeleteService($username);
    }
}
