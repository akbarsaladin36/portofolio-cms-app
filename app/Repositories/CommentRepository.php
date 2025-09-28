<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class CommentRepository implements CommentRepositoryInterface
{
    public function FindAll()
    {
        $comments = DB::table('comments')->get();
        return $comments;
    }

    public function FindByUserId($userId)
    {
        $comments = DB::table('comments')->where('user_uuid', $userId)->get();
        return $comments;
    }

    public function FindOne($commentCode)
    {
        $comment = DB::table('comments')->where('code', $commentCode)->first();
        return $comment;
    }

    public function Create(array $data)
    {
        $comment = DB::table('comments')->insert($data);
        return $comment;
    }

    public function Update($commentCode, array $data)
    {
        $comment = DB::table('comments')->where('code', $commentCode)->update($data);
        return $comment;
    }

    public function Delete($commentCode)
    {
        $comment = DB::table('comments')->where('code', $commentCode)->delete();
        return $comment;
    }
}