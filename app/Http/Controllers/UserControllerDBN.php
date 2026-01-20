<?php

namespace App\Http\Controllers;

use App\Models\UserDBN;

class UserControllerDBN extends Controller
{
    public function index()
    {
        $users = UserDBN::withCount('posts')->get();

        return view('usersDBN.indexDBN', compact('users'));
    }
}
