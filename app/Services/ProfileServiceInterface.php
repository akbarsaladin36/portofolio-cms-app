<?php

namespace App\Services;

interface ProfileServiceInterface {
    public function FindOneService($request);
    public function UpdateService($request);
}