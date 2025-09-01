<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Validator;
use Lcobucci\JWT\Exception;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;


class AuthController extends Controller
{

    public function login(LoginRequest $request): JsonResponse
    {
        //Request is validated
        //Create token
        try {
            $data = $request->safe()->only('email', 'password');
            if (!Auth::guard('web')->attempt($data)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Login credentials are invalid.',
                ], 400);
            }
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not create token.',
            ], 500);
        }

        //Token created, return with success response and jwt token
        return response()->json([
            'success' => true,
            'user' => auth()->user()->makeHidden('password')
        ]);

    }
    public function logout()
    {
        try {
            Auth::guard('web')->logout();
            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully.'
            ]);
        } catch (\Exception $e) {
            //Attempt brute force logout
            Cookie::forget('XSRF-TOKEN');
            Cookie::forget('laravel_session');
            exit();
        }
    }

    public function check(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'User is logged in.'
        ]);
    }

    public function user(): JsonResponse
    {
        return response()->json(Auth::user());
    }


}
