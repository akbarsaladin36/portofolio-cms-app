<?php

namespace App\Services;

interface CommentServiceInterface
{
    public function FindAllService();
    public function FindByUserIdService($request);
    public function FindOneService($commentCode);
    public function CreateService($request);
    public function UpdateService($commentCode, $request);
    public function DeleteService($commentCode);
}