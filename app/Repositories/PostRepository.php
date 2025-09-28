<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class PostRepository implements PostRepositoryInterface
{
    public function FindAll()
    {
        $posts = DB::table('posts')->get();
        return $posts;
    }

    public function FindByUserId($userId)
    {
        $posts = DB::table('posts')->where('user_uuid', $userId)->get();
        return $posts;
    }

    public function FindOne($postCode)
    {
        $post = DB::table('posts')->where('code', $postCode)->first();
        return $post;
    }

    public function Create(array $data)
    {
        $post = DB::table('posts')->insert($data);
        return $post;
    }

    public function Update($postCode, array $data)
    {
        $post = DB::table('posts')->where('code', $postCode)->update($data);
        return $post;
    }

    public function Delete($postCode)
    {
        $post = DB::table('posts')->where('code', $postCode)->delete();
        return $post;
    }
}