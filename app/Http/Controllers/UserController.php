<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function login(Request $request)
    {
        // return 'hola mundo';
        $input = $request->all();
        if (!Auth::attempt($input)) {
            return response(['data' => 'Error', 'Message' => 'Credenciales incorrectas'], 401);
        };
        $user = Auth::user();
        $token = $user->createToken('token-1')->accessToken;
        return response(['status' => 200, 'tokend' => $token], 200);
    }
    public function detalleUser()
    {
        $user = Auth::guard('api')->user();
        if (Auth::guard('api')->check()) {
            return response(['data' => $user], 200);
        }
        return response(['data' => 'No Autorizado'], 401);
    }
    public function logout()
    {
        if (Auth::guard('api')->check()) {
            $accessToken = Auth::guard('api')->user()->token();
            // dd($accessToken->id);
            DB::table('oauth_refresh_tokens')
                ->where('access_token_id', $accessToken->id)
                ->update(['revoked' => true]);
            $accessToken->revoke();
            return response(['data' => 'success', 'Message' => 'Session cerrada con exito'], 200);
        }
        return response(['data' => 'No Autorizado',], 401);
    }



    public function index(): Response
    {
        if (!Auth::guard('api')->check()) {
            return response(['data' => 'No Autorizado',], 401);
        }
        return response(['message' => 'texto saludo'], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): Response
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): Response
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): Response
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): Response
    {
        //
    }
}
