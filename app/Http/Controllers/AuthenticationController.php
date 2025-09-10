<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthenticationController extends Controller
{
   public function LoginForm()
    {
        return view('pages.login');
    }
    
    public function RegistrationForm()
    {
        return view('pages.cadastro');
    }
    
    public function adminLogin()
    {
        return view('pages.admin.login');
    }
}