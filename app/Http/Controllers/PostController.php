<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostTag; // Import Post model

class PostController extends Controller
{
    /**
     * Display a listing of posts.
     */
    public function index()
    {
        // Eager load category to avoid N+1 problem
        $posts = PostTag::with('category')->get();

        return view('posts.index', compact('posts'));
    }

    // You can add other CRUD methods here as needed
}
