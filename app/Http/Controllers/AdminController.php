<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('pages.admin.dashboard');
    }
    
    public function clientesIndex()
    {
        return view('pages.admin.clientes.index');
    }
    
    public function clientesShow($id)
    {
        return view('pages.admin.clientes.show', compact('id'));
    }
}