<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;


class UserController extends Controller
{
    public function index()
    {
        // Ambil data user dari yang baru
        $users = User::latest()->get(); 
        return view('users.index', ['users' => $users]);
    }
}
