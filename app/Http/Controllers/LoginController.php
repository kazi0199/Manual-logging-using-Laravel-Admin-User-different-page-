<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function login_match(Request $request)
    {
        if(Auth::attempt(credentials: ['email' => $request->email, 'password' => $request->password]))
        {
            return view('dashboard');
        }
        else
        {
            return "Not Match";
        }
    }
}
