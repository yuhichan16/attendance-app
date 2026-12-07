<?php

namespace App\Http\Controllers;

use Illuminate\Http\RegisterRequest;

class RegisterController extends Controller
{
    public function index()
    {
        return view('user.register'); //画面表示
    }
}
