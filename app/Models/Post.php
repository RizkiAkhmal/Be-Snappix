<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content',
        'image',
        'is_banned'
    ];

    protected $casts = [
        'is_banned' => 'boolean',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Comments
    public function comments()
    {
        return $this->hasMany(Comment::class)->orderBy('created_at', 'desc');
    }

    // Relasi ke Likes
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // Hitung total likes
    public function likesCount()
    {
        return $this->likes()->count();
    }

    // Cek apakah user sudah like post ini
    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }

    // Scope untuk post yang tidak di-ban
    public function scopeNotBanned($query)
    {
        return $query->where('is_banned', false);
    }

    // Scope untuk post yang di-ban
    public function scopeBanned($query)
    {
        return $query->where('is_banned', true);
    }

}
