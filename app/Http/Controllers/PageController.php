<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function content()
    {
        return view('content');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function admin()
    {
        return view('layouts.admin');
    }

    public function product(string $id)
    {
        return view('product', ['id' => $id]);
    }
}
