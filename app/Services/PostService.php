<?php

namespace App\Services;

use App\Helper\Helper;
use App\Repositories\PostRepositoryInterface;
use Throwable;

class PostService implements PostServiceInterface
{
    protected $postRepository;

    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function FindAllService()
    {
        try {
            $posts = $this->postRepository->FindAll();
            if(!$posts->isEmpty()) {
                return response()->json(['message' => 'Data semua post berhasil ditampilkan!', 'data' => $posts],200);
            } else {
                return response()->json(['message' => 'Data semua post tidak ada!', 'data' => null],400);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null],500);
        }
    }

    public function FindByUserIdService($userId)
    {
        try {
            $posts = $this->postRepository->FindByUserId($userId);
            if(!$posts->isEmpty()) {
                return response()->json(['message' => 'Data semua post berdasarkan user tersebut berhasil ditampilkan!', 'data' => $posts],200);
            } else {
                return response()->json(['message' => 'Data semua post berdasarkan user tersebut tidak ada!', 'data' => null],400);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null],500);
        }
    }

    public function FindOneService($postCode)
    {
        try {
            $post = $this->postRepository->FindOne($postCode);
            if($post) {
                return response()->json(['message' => 'Data post tersebut berhasil ditampilkan!', 'data' => $post],200);
            } else {
                return response()->json(['message' => 'Data post tersebut tidak ada!', 'data' => null],400);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null],500);
        }
    }

    public function CreateService($request)
    {
        try {
            $post = $this->postRepository->FindOne($request->code);
            if($post) {
                return response()->json(['message' => 'Data post tersebut sudah dibuat di aplikasi!', 'data' => null],400);
            } else {
                $currentUser = Helper::GetAuthUser($request);
                $postCode = Helper::SlugString($request->title);
                $data = [
                    'user_uuid' => $currentUser->uuid,
                    'code' => $postCode,
                    'title' => $request->title,
                    'description' => $request->description,
                    'tags' => $request->tags,
                    'status' => 'pending',
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by_uuid' => $currentUser->uuid,
                    'created_by_username' => $currentUser->username
                ];
                $this->postRepository->Create($data);
                return response()->json(['message' => 'Data post baru telah berhasil ditambahkan!', 'data' => $data],200);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null],500);
        }
    }

    public function UpdateService($postCode, $request)
    {
        try {
            $post = $this->postRepository->FindOne($postCode);
            if($post) {
                $currentUser = Helper::GetAuthUser($request);
                $newPostCode = $request->title ? Helper::SlugString($request->title) : Helper::SlugString($post->title);
                $data = [
                    'code' => $newPostCode,
                    'title' => $request->title ? $request->title : $post->title,
                    'description' => $request->description ? $request->description : $post->description,
                    'tags' => $request->tags ? $request->tags : $post->tags,
                    'status' => $request->status ? $request->status : $post->status,
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by_uuid' => $currentUser->uuid,
                    'updated_by_username' => $currentUser->username
                ];
                $this->postRepository->Update($postCode, $data);
                return response()->json(['message' => 'Data post tersebut berhasil diupdate!', 'data' => $data],200);
            } else {
                return response()->json(['message' => 'Data post tersebut tidak ada!', 'data' => null],400);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null],500);
        }
    }

    public function DeleteService($postCode)
    {
        try {
            $post = $this->postRepository->FindOne($postCode);
            if($post) {
                $this->postRepository->Delete($postCode);
                return response()->json(['message' => 'Data post tersebut berhasil dihapus!', 'data' => null],200);
            } else {
                return response()->json(['message' => 'Data post tersebut tidak ada!', 'data' => null],400);
            }
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null],500);
        }
    }
}