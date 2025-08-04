<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Tampilkan semua user
    public function index(Request $request)
    {
        $query = User::withCount(['posts', 'comments', 'likes'])
            ->orderBy('created_at', 'desc');

        // Search berdasarkan nama atau email
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    // Tampilkan detail user dan postingannya
    public function show($id)
    {
        $user = User::with(['posts.comments', 'posts.likes'])
            ->withCount(['posts', 'comments', 'likes'])
            ->findOrFail($id);

        $posts = $user->posts()
            ->withCount(['likes', 'comments'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.users.show', compact('user', 'posts'));
    }
}
