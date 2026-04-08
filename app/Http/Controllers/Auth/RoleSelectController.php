<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoleSelectController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            return redirect()->route(auth()->user()->role . '.dashboard');
        }
        return view('auth.role-select');
    }
}
