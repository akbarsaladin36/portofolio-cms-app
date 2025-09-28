<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use Tymon\JWTAuth\Facades\JWTAuth;

class AdminAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            if (!$request->hasHeader('Authorization')) {
                return response()->json(['error' => 'Token tidak terautorisasi!'], 401);
            }

            $user = JWTAuth::parseToken()->getPayload();

            if(!$user) {
                return response()->json(['error' => 'Token tidak berhasil diparsing!'], 401);
            }

            $expired_at = Carbon::parse($user['expired_at']);

            if($expired_at->isPast()) {
                return response()->json(['error' => 'Token sudah expired!'], 401);
            }

            if($user['role'] != 'admin') {
                return response()->json(['error' => 'API ini hanya bisa diakses oleh admin!'], 401);
            }

            $data = [
                'uuid' => $user['uuid'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role'],
                'status' => $user['status'],
                'expiredAt' => $user['expired_at']
            ];

            $request->attributes->add(['auth' => $data]);

            return $next($request);
        } catch(Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'data' => null], 500);
        }
    }
}
