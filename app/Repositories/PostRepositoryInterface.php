<?php

namespace App\Repositories;

interface PostRepositoryInterface
{
    public function FindAll();
    public function FindOne($postCode);
    public function FindByUserId($userId);
    public function Create(array $data);
    public function Update($postCode, array $data);
    public function Delete($postCode);
}