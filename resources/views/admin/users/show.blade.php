@extends('layouts.admin')

@section('title', 'Detail User: ' . $user->name)
@section('page-title', 'Detail User: ' . $user->name)

@push('styles')
<style>
    .user-profile-card {
        background: linear-gradient(135deg, #28a745, #20c997);
        border-radius: 15px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
    }

    .user-avatar-large {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 2rem;
        margin-right: 1.5rem;
        border: 3px solid rgba(255, 255, 255, 0.3);
    }

    .post-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 1.5rem;
        padding: 1.5rem;
        border-left: 4px solid #007bff;
        transition: all 0.3s ease;
        border: 1px solid #f0f0f0;
    }

    .post-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        border-color: #e0e0e0;
    }

    .post-card.banned {
        border-left-color: #dc3545;
        background: #fff8f8;
    }

    .post-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #dee2e6;
    }

    .stats-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #f0f0f0;
    }

    .stats-number {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
</style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Kelola User</a></li>
    <li class="breadcrumb-item active">{{ $user->name }}</li>
@endsection

@section('content')
    <!-- Back Button -->
    <div class="mb-3">
        <a href="{{ route('admin.users.index') }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali ke Daftar User
        </a>
    </div>

        <!-- User Profile -->
        <div class="user-profile-card">
            <div class="d-flex align-items-center">
                <div class="user-avatar-large">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="flex-grow-1">
                    <h2 class="mb-2 fw-bold">{{ $user->name }}</h2>
                    <p class="mb-2 opacity-75">
                        <i class="fas fa-envelope me-2"></i>{{ $user->email }}
                    </p>
                    <p class="mb-0 opacity-75">
                        <i class="fas fa-calendar me-2"></i>
                        Bergabung {{ $user->created_at->format('d M Y') }}
                        <span class="mx-2">•</span>
                        {{ $user->created_at->diffForHumans() }}
                    </p>
                </div>
            </div>
        </div>

        <!-- User Stats -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stats-card">
                    <div class="stats-number text-primary">{{ $user->posts_count }}</div>
                    <div class="text-muted">
                        <i class="fas fa-images me-1"></i>Total Postingan
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stats-card">
                    <div class="stats-number text-info">{{ $user->comments_count }}</div>
                    <div class="text-muted">
                        <i class="fas fa-comments me-1"></i>Total Komentar
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stats-card">
                    <div class="stats-number text-danger">{{ $user->likes_count }}</div>
                    <div class="text-muted">
                        <i class="fas fa-heart me-1"></i>Total Likes
                    </div>
                </div>
            </div>
        </div>

        <!-- User Posts -->
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">
                    <i class="fas fa-images me-2 text-primary"></i>
                    Postingan {{ $user->name }}
                </h4>
                <span class="badge bg-primary">{{ $posts->total() }} Postingan</span>
            </div>

            @forelse($posts as $post)
                <div class="post-card {{ $post->is_banned ? 'banned' : '' }}">
                    <div class="row align-items-center">
                        <div class="col-md-1">
                            @if($post->image)
                                <img src="{{ asset('storage/'.$post->image) }}" class="post-image">
                            @else
                                <div class="post-image bg-light d-flex align-items-center justify-content-center">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-7">
                            <div class="d-flex align-items-center mb-2">
                                <div class="user-avatar">{{ strtoupper(substr($post->user->name,0,1)) }}</div>
                                <div>
                                    <div class="fw-semibold">{{ $post->user->name }}</div>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>{{ $post->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                            <p class="mb-0 text-muted">{{ Str::limit($post->content,100) }}</p>
                        </div>
                        <div class="col-md-2 text-center">
                            <span class="{{ $post->is_banned ? 'badge-banned' : 'badge-active' }}">
                                {{ $post->is_banned ? 'Di-ban' : 'Aktif' }}
                            </span>
                            <div class="mt-2 d-flex justify-content-center gap-2">
                                <span class="stats-badge">
                                    <i class="fas fa-heart me-1 text-danger"></i>{{ $post->likes_count }}
                                </span>
                                <span class="stats-badge">
                                    <i class="fas fa-comment me-1 text-info"></i>{{ $post->comments_count }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2 text-end">
                            <a href="{{ route('admin.posts.show', $post->id) }}" 
                               class="btn btn-primary btn-modern text-white">
                                <i class="fas fa-eye me-1"></i>Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fas fa-images fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">{{ $user->name }} belum membuat postingan</h5>
                    <p class="text-muted">Postingan akan muncul di sini setelah user membuat konten</p>
                </div>
            @endforelse

            <!-- Pagination -->
            @if($posts->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
@endsection
