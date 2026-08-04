<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login(Request $req)
    {
        $user = DB::table('users')
            ->where('email', $req->email)
            ->first();


        if (!$user || !Hash::check($req->password, $user->password)) {
            return "Username or password is not matched";
        }


        $req->session()->put('user', $user);

        return redirect('/');
    }


    public function logout(Request $request)
    {
        $request->session()->forget('user');

        return redirect('/login');
    }
}