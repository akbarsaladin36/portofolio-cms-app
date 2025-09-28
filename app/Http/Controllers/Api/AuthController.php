<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuthServiceInterface;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthServiceInterface $authService)
    {
        $this->authService = $authService;
    }

    public function register(Request $request)
    {
        $data = [
            'username' => $request->username,
            'email' => $request->email,
            'password'=> $request->password
        ];

        return $this->authService->Register($request->username, $data);
    }

    public function login(Request $request)
    {
        return $this->authService->Login($request->username, $request);
    }

}
