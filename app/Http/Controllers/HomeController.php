<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;

class HomeController extends Controller
{
    /**
     * Display home page.
     */
    public function index()
    {
        // Featured posts
        $featuredPosts = Post::published()
            ->with(['category', 'user'])
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // Latest posts
        $latestPosts = Post::published()
            ->with(['category', 'user'])
            ->orderBy('published_at', 'desc')
            ->take(6)
            ->get();

        // Categories with post count
        $categories = Category::withCount(['posts' => function ($query) {
            $query->where('status', 'published');
        }])->get();

        return view('home', compact('featuredPosts', 'latestPosts', 'categories'));
    }

    /**
     * Display posts by category.
     */
    public function category(Category $category)
    {
        $posts = Post::published()
            ->where('category_id', $category->id)
            ->with(['category', 'user'])
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        return view('category', compact('category', 'posts'));
    }

    /**
     * Display single post.
     */
    public function post(Category $category, Post $post)
    {
        // Cek apakah post published
        if (!$post->isPublished()) {
            abort(404);
        }

        // Increment views
        $post->increment('views');

        // Related posts
        $relatedPosts = Post::published()
            ->where('category_id', $category->id)
            ->where('id', '!=', $post->id)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('post', compact('post', 'relatedPosts'));
    }

    /**
     * Search posts.
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        $posts = Post::published()
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                    ->orWhere('content', 'LIKE', "%{$query}%")
                    ->orWhere('excerpt', 'LIKE', "%{$query}%");
            })
            ->with(['category', 'user'])
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        return view('search', compact('posts', 'query'));
    }
}
