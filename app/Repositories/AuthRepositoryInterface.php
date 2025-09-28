<?php

namespace App\Repositories;

interface AuthRepositoryInterface 
{
    public function FindOne($email);
    public function Create(array $data);
}