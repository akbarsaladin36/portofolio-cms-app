<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProfileServiceInterface;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    protected $profileService;

    public function __construct(ProfileServiceInterface $profileService)
    {
        $this->profileService = $profileService;
    }

    public function GetProfile(Request $request)
    {
        return $this->profileService->FindOneService($request);
    }

    public function UpdateProfile(Request $request)
    {
        return $this->profileService->UpdateService($request);
    }

}
