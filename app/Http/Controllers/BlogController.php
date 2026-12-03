<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::with('author')->where('status', 'published')->latest('published_at');

        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        $posts = $query->paginate(9)->withQueryString();
        $categories = BlogPost::where('status', 'published')->distinct()->pluck('category');

        return view('blog.index', compact('posts', 'categories'));
    }

    public function show(BlogPost $post)
    {
        abort_unless($post->status === 'published', 404);
        $post->load('author');

        $related = BlogPost::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('blog.show', compact('post', 'related'));
    }
}
