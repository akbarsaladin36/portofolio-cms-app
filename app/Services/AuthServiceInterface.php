<?php

namespace App\Services;

interface AuthServiceInterface 
{
    public function Register($username, array $data);
    public function Login($username, $request);
}