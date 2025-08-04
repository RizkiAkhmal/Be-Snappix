<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment;

class ComentController extends Controller
{
    public function index(Request $request)
    {
        $query = Comment::with(['user', 'post.user'])
            ->latest();

        // Search berdasarkan content komentar atau username
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('content', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $comments = $query->paginate(15);

        return view('admin.comments.index', compact('comments'));
    }

public function ban($id)
{
    $comment = Comment::findOrFail($id);
    $comment->update(['is_banned' => true]);
    return back()->with('success', 'Komentar berhasil di-ban.');
}

public function unban($id)
{
    $comment = Comment::findOrFail($id);
    $comment->update(['is_banned' => false]);
    return back()->with('success', 'Komentar berhasil diaktifkan kembali.');
}

public function destroy($id)
{
    $comment = Comment::findOrFail($id);
    $comment->delete();
    return back()->with('success', 'Komentar berhasil dihapus.');
}

}
