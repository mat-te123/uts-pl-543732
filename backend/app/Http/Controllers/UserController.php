<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function login(Request $request)
    {
        Log::info('Percobaa Login Pengguna ', [
            'user_identification' => $request->email,
            'action' => 'login_attempt',
            'reason' => 'Memulai proses otentikasi kredensial'
        ]);

        if (!Auth::attempt($request->only('email', 'password'))){
            Log::warning('Login gagal untuk pengguna: ', [
                'user_identification' => $request->email,
                'action' => 'login_failed',
                'reason' => 'Kredensial tidak valid'
            ]);
            return response()->json([
                'massage' => 'Unauthorize'
            ], Response::HTTP_UNAUTHORIZED);
        };

         $user = Auth::user();

         $token = $user->createToken('auth_token')->plainTextToken;

         Log::info('User logged in: ', [
            'user_identification' => $user->email,
            'action' => 'login_success',
            'reason' => 'Kredensial valid, token akses berhasil dibuat'
        ]);

         return response()->json([
            'message' => 'Login success',
            'access_token' => $token,
            'token_type' => 'Bearer'
        ]);
    }

    public function register(Request $request)
    {
        $user = $request->validate([
            'name' => 'string | required',
            'email' => 'email | string | required | unique:users',
            'password' => 'string | required | min:8'
        ]);

        $user = User::create($user);

        $token = $user->createToken('auth_token')->plainTextToken;

        Log::info('New user registered: ' . $user->email);

        return response()->json([
            'status' => 'success',
            'message' => 'user berhasil didaftarkan',
            'token' => $token,
            'type' => 'Bearer',
            'data' => $user,
        ], Response::HTTP_OK);


    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'logout success'
        ]);
    }

    public function delete(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'user berhasil di hapus'
        ], Response::HTTP_OK);

    }

    
}
