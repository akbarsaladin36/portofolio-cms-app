<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CommentServiceInterface;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    protected $commentService;

    public function __construct(CommentServiceInterface $commentService)
    {
        $this->commentService = $commentService;
    }

    public function GetComments()
    {
        return $this->commentService->FindAllService();
    }

    public function GetCommentsByUserId(Request $request)
    {
        return $this->commentService->FindByUserIdService($request);
    }

    public function GetComment(string $commentCode)
    {
        return $this->commentService->FindOneService($commentCode);
    }

    public function CreateComment(Request $request)
    {
        return $this->commentService->CreateService($request);
    }

    public function UpdateComment(string $commentCode, Request $request)
    {
        return $this->commentService->UpdateService($commentCode, $request);
    }

    public function DeleteComment(string $commentCode)
    {
        return $this->commentService->DeleteService($commentCode);
    }
}
