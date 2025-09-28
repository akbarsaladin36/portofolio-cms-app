<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $primaryKey = 'comment_id';

    public $timestamps = false;

    protected $fillable = [
        'post_code',
        'title',
        'description',
        'tags',
        'status'
    ];
}
