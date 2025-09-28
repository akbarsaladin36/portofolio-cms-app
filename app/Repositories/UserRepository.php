<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class UserRepository implements UserRepositoryInterface 
{

    public function FindAll()
    {
        $users = DB::table('users')->get();
        return $users;
    }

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

    public function Update($username, array $data)
    {
        $user = DB::table('users')->where('username', $username)->update($data);
        return $user;
    }

    public function Delete($username)
    {
        $user = DB::table('users')->where('username', $username)->delete();
        return $user;
    }
}