<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'user' => $user,
            'dashboard' => [
                'message' => 'Welcome to your dashboard',
                'stats' => [
                    'users' => 100,
                    'posts' => 50,
                    'comments' => 200,
                ],
            ],
        ]);
    }
}