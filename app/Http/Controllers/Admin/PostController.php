<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Post::with(['category', 'user'])->latest();

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $posts = $query->paginate(10);
        $categories = Category::all();

        return view('admin.posts.index', compact('posts', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB
            'status' => 'required|in:draft,published',
        ]);

        $post = new Post();
        $post->user_id = auth()->id();
        $post->category_id = $request->category_id;
        $post->title = $request->title;
        $post->slug = $request->slug;
        $post->excerpt = $request->excerpt;
        $post->content = $request->content;
        $post->status = $request->status;

        if ($request->status == 'published') {
            $post->published_at = now();
        }

        // SIMPAN GAMBAR KE PUBLIC/UPLOADS/POSTS/
        if ($request->hasFile('image')) {
            $image = $request->file('image');

            // Buat nama file yang aman
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $image->getClientOriginalExtension();
            $filename = time() . '_' . Str::slug($originalName) . '.' . $extension;

            // Path tujuan
            $destinationPath = public_path('uploads/posts/');

            // Buat folder jika belum ada
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            // Pindahkan file
            $image->move($destinationPath, $filename);

            // Simpan HANYA NAMA FILE ke database
            $post->image = $filename;
        }

        $post->save();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Artikel berhasil ditambahkan!')
            ->with('image_info', 'Gambar disimpan di: uploads/posts/' . ($post->image ?? ''));
    }
    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return redirect()->route('admin.posts.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // Validasi
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,' . $post->id,
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        $post->category_id = $request->category_id;
        $post->title = $request->title;
        $post->slug = $request->slug;
        $post->excerpt = $request->excerpt;
        $post->content = $request->content;

        // Update published_at jika status berubah ke published
        if ($request->status == 'published' && $post->status != 'published') {
            $post->published_at = now();
        } elseif ($request->status == 'draft') {
            $post->published_at = null;
        }

        $post->status = $request->status;

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($post->image) {
                Storage::delete('public/posts/' . $post->image);
            }

            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($post->title) . '.' . $image->getClientOriginalExtension();

            // Store in storage/app/public/posts
            $image->storeAs('public/posts', $filename);
            $post->image = $filename;
        }

        // Handle image removal
        if ($request->has('remove_image') && $post->image) {
            Storage::delete('public/posts/' . $post->image);
            $post->image = null;
        }

        $post->save();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Artikel berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // Delete image if exists
        if ($post->image) {
            Storage::delete('public/posts/' . $post->image);
        }

        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }
}
