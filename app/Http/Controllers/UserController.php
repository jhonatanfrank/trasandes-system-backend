<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index_all()
    {
        $users = User::select('id', 'name')->get();

        return response()->json([
            'success' => true,
            'message' => 'Lista completa de usuarios',
            'data' => $users
        ]);
    }
}
