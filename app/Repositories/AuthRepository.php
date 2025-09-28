<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class AuthRepository implements AuthRepositoryInterface 
{
    
    public function FindOne($username)
    {
        $user = DB::table('users')->where('username', $username)->first();
        return $user;
    }

    public function Create(array $data)
    {
        $user = DB::table('users')->insert($data);
        return $user;
    }
}
