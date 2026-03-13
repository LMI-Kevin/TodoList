<?php

namespace App\Http\Controllers\Todos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Authentication extends Controller
{
    public function index() {
        return view('login');
    }

    public function login(Request $request) {
        $credentials = $request->only('email', 'password');

        if(Auth::attempt($credentials)) {
            $user = Auth::user();

            if($user->department_id == 1) {
                return redirect()->route('admin_dashboard');
            } else {
                return "user";
            }
            // return redirect()->route('dashboard');
        }

        return redirect()->route('login');
    }

    public function logout() {
        Auth::logout();

        return redirect()->route('login');
    }
}
