<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Tampilkan semua postingan
    public function index(Request $request)
    {
        $query = Post::with(['user', 'likes', 'comments'])
            ->withCount(['likes', 'comments'])
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan status
        if ($request->has('status')) {
            if ($request->status === 'banned') {
                $query->where('is_banned', true);
            } elseif ($request->status === 'active') {
                $query->where('is_banned', false);
            }
        }

        // Search berdasarkan content atau username
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('content', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $posts = $query->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }

    // Tampilkan detail postingan
    public function show($id)
    {
        $post = Post::with(['user', 'likes.user', 'comments.user'])
            ->withCount(['likes', 'comments'])
            ->findOrFail($id);

        return view('admin.posts.show', compact('post'));
    }

    // Ban postingan
    public function ban($id)
    {
        $post = Post::findOrFail($id);
        $post->update(['is_banned' => true]);

        return redirect()->back()->with('success', 'Postingan berhasil di-ban!');
    }

    // Unban postingan
    public function unban($id)
    {
        $post = Post::findOrFail($id);
        $post->update(['is_banned' => false]);

        return redirect()->back()->with('success', 'Postingan berhasil di-unban!');
    }
}
