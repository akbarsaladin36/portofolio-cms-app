<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix("auth")->group(function () {
    Route::post("register", [AuthController::class, "register"])->name(
        "auth.register",
    );
    Route::post("login", [AuthController::class, "login"])->name("auth.login");
});

Route::middleware("admin")->group(function () {
    Route::prefix("admin")->group(function () {
        Route::prefix("users")->group(function () {
            Route::get("/", [UserController::class, "GetUsers"])->name(
                "admin.users.list",
            );
            Route::get("/detail-user/{username}", [
                UserController::class,
                "GetUser",
            ])->name("admin.users.detail");
            Route::post("/", [UserController::class, "CreateUser"])->name(
                "admin.users.create",
            );
            Route::patch("detail-user/{username}", [
                UserController::class,
                "UpdateUser",
            ])->name("admin.users.update");
            Route::delete("detail-user/{username}", [
                UserController::class,
                "DeleteUser",
            ])->name("admin.users.delete");
        });
        Route::prefix("posts")->group(function () {
            Route::get("/", [PostController::class, "GetPosts"])->name(
                "admin.posts.list",
            );
            Route::get("/detail-post/{postCode}", [
                PostController::class,
                "GetPost",
            ])->name("admin.posts.detail");
            Route::post("/", [PostController::class, "CreatePost"])->name(
                "admin.posts.create",
            );
            Route::patch("/detail-post/{postCode}", [
                PostController::class,
                "UpdatePost",
            ])->name("admin.posts.update");
            Route::delete("/detail-post/{postCode}", [
                PostController::class,
                "DeletePost",
            ])->name("admin.posts.delete");
        });
        Route::prefix("comments")->group(function () {
            Route::get("/", [CommentController::class, "GetComments"])->name(
                "admin.comments.list",
            );
            Route::get("/detail-comment/{commentCode}", [
                CommentController::class,
                "GetComment",
            ])->name("admin.comments.detail");
            Route::post("/", [CommentController::class, "CreateComment"])->name(
                "admin.comments.create",
            );
            Route::patch("/detail-comment/{commentCode}", [
                CommentController::class,
                "UpdateComment",
            ])->name("admin.comments.update");
            Route::delete("/detail-comment/{commentCode}", [
                CommentController::class,
                "DeleteComment",
            ])->name("admin.comments.delete");
        });
        Route::prefix("profile")->group(function () {
            Route::get("/", [ProfileController::class, "GetProfile"])->name(
                "admin.profile.detail",
            );
            Route::patch("/", [
                ProfileController::class,
                "UpdateProfile",
            ])->name("admin.profile.update");
        });
    });
});

Route::middleware("user")->group(function () {
    Route::prefix("user")->group(function () {
        Route::prefix("profile")->group(function () {
            Route::get("/", [ProfileController::class, "GetProfile"])->name(
                "user.profile.detail",
            );
            Route::patch("/", [
                ProfileController::class,
                "UpdateProfile",
            ])->name("user.profile.update");
        });
        Route::prefix("posts")->group(function () {
            Route::get("/my-posts", [
                PostController::class,
                "GetPostsByUserId",
            ])->name("user.posts.list");
            Route::get("/detail-post/{postCode}", [
                PostController::class,
                "GetPost",
            ])->name("user.posts.detail");
            Route::post("/", [PostController::class, "CreatePost"])->name(
                "user.posts.create",
            );
            Route::patch("/detail-post/{postCode}", [
                PostController::class,
                "UpdatePost",
            ])->name("user.posts.update");
            Route::delete("/detail-post/{postCode}", [
                PostController::class,
                "DeletePost",
            ])->name("user.posts.delete");
        });
    });
});
