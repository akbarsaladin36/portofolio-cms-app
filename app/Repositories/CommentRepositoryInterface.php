<?php

namespace App\Repositories;

interface CommentRepositoryInterface
{
    public function FindAll();
    public function FindByUserId($userId);
    public function FindOne($commentCode);
    public function Create(array $data);
    public function Update($commentCode, array $data);
    public function Delete($commentCode);
}