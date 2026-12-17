<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function pengguna()
    {
        $users = User::withCount('daftar')->get();

        return view('admin.pengguna', compact('users'));
    }
}
