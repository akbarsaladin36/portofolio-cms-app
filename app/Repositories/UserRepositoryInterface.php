<?php

namespace App\Repositories;

interface UserRepositoryInterface 
{
    public function FindAll();
    public function FindOne($username);
    public function Create(array $data);
    public function Update($username, array $data);
    public function Delete($username);
}