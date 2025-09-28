<?php

namespace App\Repositories;

interface ProfileRepositoryInterface
{
    public function FindOne($username);
    public function Update($username, array $data);
}