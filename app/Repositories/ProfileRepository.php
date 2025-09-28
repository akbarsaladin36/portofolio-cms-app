<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class ProfileRepository implements ProfileRepositoryInterface
{
    public function FindOne($username)
    {
        $user = DB::table('users')->where('username',$username)->first();
        return $user;
    }

    public function Update($username, array $data)
    {
        $user = DB::table('users')->where('username',$username)->update($data);
        return $user;
    }
}