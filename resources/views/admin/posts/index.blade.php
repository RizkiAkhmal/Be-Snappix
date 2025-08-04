@extends('layouts.admin')

@section('title', 'Kelola Postingan')
@section('page-title', 'Kelola Postingan')

@push('styles')
<style>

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
        }

        .post-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #007bff, #6f42c1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 0.75rem;
        }

        .btn-modern {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.4rem 1rem;
            border: none;
            transition: all 0.3s ease;
            font-size: 0.8rem;
        }

        .btn-modern:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }

        .badge-active {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border: 1px solid #c3e6cb;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
        }

        .badge-banned {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border: 1px solid #f5c6cb;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
        }

        .stats-badge {
            background: #f8f9fa;
            color: #6c757d;
            padding: 0.25rem 0.5rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 500;
            border: 1px solid #e9ecef;
        }
</style>
@endpush

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="page-title">Kelola Postingan</h2>
            <p class="page-subtitle">Kelola dan moderasi semua postingan pengguna</p>
        </div>
        <span class="badge bg-primary fs-6">{{ $posts->total() }} Total</span>
    </div>
@endsection

@section('content')
    <div class="content-card">

            <!-- Filter & search -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <form method="GET">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" name="search"
                                   class="form-control border-start-0 ps-2"
                                   placeholder="Cari postingan atau username..."
                                   value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-search me-1"></i>Cari
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.posts.index') }}"
                           class="btn flex-fill {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}"
                           style="border-radius: 8px; font-weight: 500; font-size: 0.9rem;">
                            <i class="fas fa-list me-1"></i>Semua
                        </a>
                        <a href="{{ route('admin.posts.index', ['status' => 'active']) }}"
                           class="btn flex-fill {{ request('status') === 'active' ? 'btn-success' : 'btn-outline-secondary' }}"
                           style="border-radius: 8px; font-weight: 500; font-size: 0.9rem;">
                            <i class="fas fa-check-circle me-1"></i>Aktif
                        </a>
                        <a href="{{ route('admin.posts.index', ['status' => 'banned']) }}"
                           class="btn flex-fill {{ request('status') === 'banned' ? 'btn-danger' : 'btn-outline-secondary' }}"
                           style="border-radius: 8px; font-weight: 500; font-size: 0.9rem;">
                            <i class="fas fa-ban me-1"></i>Di-ban
                        </a>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Posts -->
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
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-1">
                                <div class="user-avatar">{{ strtoupper(substr($post->user->name,0,1)) }}</div>
                                <div>
                                    <div class="fw-semibold">{{ $post->user->name }}</div>
                                    <small class="text-muted"><i class="fas fa-clock me-1"></i> {{ $post->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            <p class="mb-0 text-muted">{{ Str::limit($post->content,100) }}</p>
                        </div>
                        <div class="col-md-2 text-center">
                            <span class="{{ $post->is_banned ? 'badge-banned' : 'badge-active' }}">
                                {{ $post->is_banned ? 'Di-ban' : 'Aktif' }}
                            </span>
                            <div class="mt-2 d-flex justify-content-center gap-2">
                                <span class="stats-badge"><i class="fas fa-heart me-1 text-danger"></i>{{ $post->likes_count }}</span>
                                <span class="stats-badge"><i class="fas fa-comment me-1 text-info"></i>{{ $post->comments_count }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.posts.show', $post->id) }}"
                                   class="btn btn-info btn-modern text-white">
                                    <i class="fas fa-eye me-1"></i>Detail
                                </a>

                                @if($post->is_banned)
                                    <form method="POST" action="{{ route('admin.posts.unban', $post->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-modern text-white"
                                                onclick="return confirm('Yakin ingin mengaktifkan postingan ini?')">
                                            <i class="fas fa-check me-1"></i>Unban
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.posts.ban', $post->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-modern text-white"
                                                onclick="return confirm('Yakin ingin mem-ban postingan ini?')">
                                            <i class="fas fa-ban me-1"></i>Ban
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fas fa-images fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada postingan ditemukan</h5>
                </div>
            @endforelse

            <div class="d-flex justify-content-center mt-4">
                {{ $posts->appends(request()->query())->links() }}
            </div>
    </div>
@endsection
