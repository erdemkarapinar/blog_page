<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->take(10)->get();
        $notifications = collect();
         if (Auth::check()) {
            
            $notifications = Auth::user()->unreadNotifications()->take(10)->get();
        }
        return view('home.index', compact('posts', 'notifications'));
    }
}
