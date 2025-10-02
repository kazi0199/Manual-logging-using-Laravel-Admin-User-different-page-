<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Models\User;

class RegisterController extends Controller
{
    public function register()
    {
        return view('register');
    }

    public function register_store(Request $request)
    {
        $password = Hash::make($request->password);

        $user = new User();

        $user->name = $request->name;

        $user->email = $request->email;

        $user->password = $password;

        $user->save();

        return redirect()->back()->with('message','User Saved Successfully');

    }
}
