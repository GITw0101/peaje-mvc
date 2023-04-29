<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function Login(Request $request)
    {
        if (Auth::check()) {
            return response(['status' => false, 'message' => 'Cession en uso'], 402);
        }
        $credenciales = $request->only('CodUser', 'password');
        if (Auth::attempt($credenciales)) {
            return response(['status' => true, 'message' => 'sesión creada'], 200);
        }
        return response(['status' => false, 'message' => 'NoPassword'], 401);
    }
    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
