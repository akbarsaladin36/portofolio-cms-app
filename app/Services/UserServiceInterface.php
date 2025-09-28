<?php

namespace App\Services;

interface UserServiceInterface {
    public function FindAllService();
    public function FindOneService($username);
    public function CreateService($request, array $data);
    public function UpdateService($username, $request, array $data);
    public function DeleteService($username);
}