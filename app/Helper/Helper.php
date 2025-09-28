<?php

namespace App\Helper;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Helper 
{
    public static function GenerateUUID()
    {
        return str_replace('-', '', Str::uuid());
    }

    public static function HashPassword($password = '')
    {
        return Hash::make($password);
    }

    public static function CheckPassword($user_password, $input_password)
    {
        return Hash::check($input_password, $user_password);
    }

    public static function GetAuthUser(Request $request)
    {
        return (object) $request->attributes->get('auth');
    }

    public static function SlugString(string $string)
    {
        return Str::slug($string);
    }
}