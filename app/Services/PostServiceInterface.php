<?php

namespace App\Services;

interface PostServiceInterface
{
    public function FindAllService();
    public function FindByUserIdService($userId);
    public function FindOneService($postCode);
    public function CreateService($request);
    public function UpdateService($postCode, $request);
    public function DeleteService($postCode);
}