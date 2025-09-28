<?php

namespace App\Services;

use App\Helper\Helper;
use App\Repositories\CommentRepositoryInterface;
use Throwable;

class CommentService implements CommentServiceInterface
{
    protected $commentRepository;

    public function __construct(CommentRepositoryInterface $commentRepository)
    {
        $this->commentRepository = $commentRepository;
    }

    public function FindAllService()
    {
        try {
            $comments = $this->commentRepository->FindAll();
            if(!$comments->isEmpty()) {
                return response()->json(['message' => 'Data komen keseluruhan berhasil ditampilkan!', 'data' => $comments], 200);
            } else {
                return response()->json(['message' => 'Data komen keseluruhan kosong!', 'data' => null], 200);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }

    public function FindByUserIdService($request)
    {
        try {
            $currentUser = Helper::GetAuthUser($request);
            $comments = $this->commentRepository->FindByUserId($currentUser->uuid);
            if(!$comments->isEmpty()) {
                return response()->json(['message' => 'Data komen keseluruhan berhasil ditampilkan!', 'data' => $comments], 200);
            } else {
                return response()->json(['message' => 'Data komen keseluruhan kosong!', 'data' => null], 200);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }

    public function FindOneService($commentCode)
    {
        try {
            $comment = $this->commentRepository->FindOne($commentCode);
            if($comment) {
                return response()->json(['message' => 'Data komen tersebut berhasil ditampilkan!', 'data' => $comment], 200);
            } else {
                return response()->json(['message' => 'Data komen tersebut tidak ada!', 'data' => null], 400);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }

    public function CreateService($request)
    {
        try {
            $commentCode = Helper::SlugString($request->title);
            $comment = $this->commentRepository->FindOne($commentCode);
            if($comment) {
                return response()->json(['message' => 'Data komen tersebut sudah dibuat di aplikasi!', 'data' => null], 400);
            } else {
                $currentUser = Helper::GetAuthUser($request);
                $data = [
                    'post_code' => $request->postCode,
                    'user_uuid' => $currentUser->uuid,
                    'code' => $commentCode,
                    'title' => $request->title,
                    'description' => $request->description,
                    'status' => 'active',
                    'created_at' => date("Y-m-d H:i:s"),
                    'created_by_uuid' => $currentUser->uuid,
                    'created_by_username' => $currentUser->username
                ];
                $this->commentRepository->Create($data);
                return response()->json(['message' => 'Data komen baru berhasil ditambahkan!', 'data' => $data], 200);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }

    public function UpdateService($commentCode, $request)
    {
        try {
            $comment = $this->commentRepository->FindOne($commentCode);
            if($comment) {
                $newCommentCode = $request->title ? Helper::SlugString($request->title) : Helper::SlugString($comment->title);
                $currentUser = Helper::GetAuthUser($request);
                $data = [
                    'code' => $newCommentCode,
                    'title' => $request->title ? $request->title : $comment->title,
                    'description' => $request->description ? $request->description : $comment->description,
                    'status' => $request->status ? $request->status : $comment->status,
                    'updated_at' => date("Y-m-d H:i:s"),
                    'updated_by_uuid' => $currentUser->uuid,
                    'updated_by_username' => $currentUser->username
                ];
                $this->commentRepository->Update($commentCode, $data);
                return response()->json(['message' => 'Data komen tersebut berhasil diupdate!', 'data' => $data], 200);
            } else {
                return response()->json(['message' => 'Data komen tersebut tidak ada!', 'data' => null], 400);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }

    public function DeleteService($commentCode)
    {
        try {
            $comment = $this->commentRepository->FindOne($commentCode);
            if($comment) {
                $this->commentRepository->Delete($commentCode);
                return response()->json(['message' => 'Data komen tersebut berhasil dihapus!', 'data' => null], 200);
            } else {
                return response()->json(['message' => 'Data komen tersebut tidak ada!', 'data' => null], 400);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }
}