@extends('layouts.admin')

@section('title', 'Kelola User')
@section('page-title', 'Kelola User')

@push('styles')
<style>
    .user-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 1.5rem;
        padding: 1.5rem;
        border-left: 4px solid #28a745;
        transition: all 0.3s ease;
        border: 1px solid #f0f0f0;
    }

    .user-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        border-color: #e0e0e0;
    }

    .user-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #28a745, #20c997);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        margin-right: 1rem;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }

    .stats-badge.posts {
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        color: #1976d2;
        border-color: #bbdefb;
    }

    .stats-badge.comments {
        background: linear-gradient(135deg, #f3e5f5, #e1bee7);
        color: #7b1fa2;
        border-color: #e1bee7;
    }

    .stats-badge.likes {
        background: linear-gradient(135deg, #ffebee, #ffcdd2);
        color: #c62828;
        border-color: #ffcdd2;
    }
</style>
@endpush

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="page-title">Kelola User</h2>
            <p class="page-subtitle">Kelola dan lihat semua pengguna terdaftar</p>
        </div>
        <span class="badge bg-success fs-6">{{ $users->total() }} Total User</span>
    </div>
@endsection

@section('content')
    <div class="content-card">

        <!-- Search -->
        <div class="row mb-4">
            <div class="col-md-8 mb-3 mb-md-0">
                <form method="GET">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search"
                               class="form-control border-start-0 ps-2"
                               placeholder="Cari nama atau email user..."
                               value="{{ request('search') }}">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-search me-1"></i>Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Users List -->
        @forelse($users as $user)
                <div class="user-card">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="user-avatar">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold text-dark">{{ $user->name }}</h6>
                                    <p class="mb-0 text-muted">{{ $user->email }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        Bergabung {{ $user->created_at->format('d M Y') }}
                                        <span class="mx-2">•</span>
                                        {{ $user->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 text-center">
                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                <span class="stats-badge posts">
                                    <i class="fas fa-images me-1"></i>{{ $user->posts_count }} Posts
                                </span>
                                <span class="stats-badge comments">
                                    <i class="fas fa-comments me-1"></i>{{ $user->comments_count }} Komentar
                                </span>
                                <span class="stats-badge likes">
                                    <i class="fas fa-heart me-1"></i>{{ $user->likes_count }} Likes
                                </span>
                            </div>
                        </div>
                        
                        <div class="col-md-2 text-end">
                            <a href="{{ route('admin.users.show', $user->id) }}" 
                               class="btn btn-success btn-modern text-white">
                                <i class="fas fa-eye me-1"></i>Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fas fa-users fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada user ditemukan</h5>
                    <p class="text-muted">User akan muncul di sini setelah registrasi</p>
                </div>
        @endforelse

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $users->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
@endsection
