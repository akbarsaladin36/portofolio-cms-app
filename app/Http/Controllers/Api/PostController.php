<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PostServiceInterface;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostServiceInterface $postService)
    {
        $this->postService = $postService;
    }

    public function GetPosts()
    {
        return $this->postService->FindAllService();
    }

    public function GetPostsByUserId(string $userId)
    {
        return $this->postService->FindByUserIdService($userId);
    }

    public function GetPost(string $postCode)
    {
        return $this->postService->FindOneService($postCode);
    }

    public function CreatePost(Request $request)
    {
        return $this->postService->CreateService($request);
    }

    public function UpdatePost(string $postCode, Request $request)
    {
        return $this->postService->UpdateService($postCode, $request);
    }

    public function DeletePost(string $postCode)
    {
        return $this->postService->DeleteService($postCode);
    }
}
