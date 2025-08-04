<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Postingan - Be-Snappix Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fafafa;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #2c3e50;
        }

        .navbar {
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-bottom: 1px solid #e9ecef;
        }

        .navbar-brand {
            color: #2c3e50 !important;
            font-weight: 600;
        }

        .nav-link {
            color: #6c757d !important;
        }

        .content-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid #e9ecef;
        }
        
        .post-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border: 1px solid #e9ecef;
        }

        .comment-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .comment-card.banned-comment {
            background: #fff5f5;
            border-left: 4px solid #dc3545;
            opacity: 0.8;
        }

        .comment-card:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .like-card {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 0.5rem 1rem;
            margin-bottom: 0.5rem;
            border: 1px solid #e9ecef;
        }
        
        .badge-banned {
            background: #fff5f5;
            color: #dc3545;
            border: 2px solid #dc3545;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
        }

        .badge-active {
            background: #f0f9ff;
            color: #007bff;
            border: 2px solid #007bff;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
        }

        .user-avatar-large {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.5rem;
            margin-right: 1rem;
        }

        .btn-ban {
            background: #dc3545;
            border: 1px solid #dc3545;
            color: white;
            font-weight: 500;
            padding: 0.75rem 2rem;
            border-radius: 6px;
        }

        .btn-ban:hover {
            background: #c82333;
            border-color: #c82333;
            color: white;
        }

        .btn-unban {
            background: #28a745;
            border: 1px solid #28a745;
            color: white;
            font-weight: 500;
            padding: 0.75rem 2rem;
            border-radius: 6px;
        }

        .btn-unban:hover {
            background: #218838;
            border-color: #218838;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-camera me-2"></i>
                Be-Snappix Admin
            </a>
            
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-2"></i>
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.posts.index') }}">
                                <i class="fas fa-images me-2"></i>
                                Kelola Postingan
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <!-- Back Button -->
        <div class="mb-3">
            <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali ke Daftar Postingan
            </a>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Post Detail -->
        <div class="content-card">
            <div class="row">
                <div class="col-md-8">
                    <!-- Post Header -->
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="d-flex align-items-center">
                            <div class="user-avatar-large">
                                {{ strtoupper(substr($post->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 style="color: #2c3e50; font-weight: 600; margin-bottom: 0.25rem;">
                                    {{ $post->user->name }}
                                </h3>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $post->created_at->format('d M Y, H:i') }}
                                    <span class="mx-2">•</span>
                                    {{ $post->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        <div>
                            <span class="badge {{ $post->is_banned ? 'badge-banned' : 'badge-active' }}">
                                {{ $post->is_banned ? 'Di-ban' : 'Aktif' }}
                            </span>
                        </div>
                    </div>

                    <!-- Post Image -->
                    @if($post->image)
                        <div class="mb-4 text-center">
                            <div class="position-relative d-inline-block">
                                <img src="{{ asset('storage/' . $post->image) }}"
                                     alt="Post Image"
                                     class="img-fluid rounded-3 shadow-lg"
                                     style="max-height: 500px; width: auto;">
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge {{ $post->is_banned ? 'bg-danger' : 'bg-success' }} fs-6 px-3 py-2">
                                        {{ $post->is_banned ? 'Di-ban' : 'Aktif' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="mb-4 text-center">
                            <div class="bg-light rounded-3 p-5 border border-2 border-dashed">
                                <i class="fas fa-image fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">Tidak ada gambar</h5>
                                <p class="text-muted mb-0">Postingan ini hanya berisi teks</p>
                            </div>
                        </div>
                    @endif

                    <!-- Post Content -->
                    <div class="mb-4">
                        <div class="bg-light rounded-3 p-4 border">
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-quote-left me-2"></i>Konten Postingan
                            </h6>
                            <p class="mb-0 fs-5 text-dark">{{ $post->content }}</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="text-center mb-4">
                        @if($post->is_banned)
                            <form method="POST" action="{{ route('admin.posts.unban', $post->id) }}" class="d-inline">
                                @csrf
                                <button type="submit"
                                        class="btn btn-success px-4 py-2 rounded-3 shadow-sm"
                                        style="font-weight: 500;"
                                        onclick="return confirm('Yakin ingin mengaktifkan postingan ini?')">
                                    <i class="fas fa-check me-2"></i>
                                    Aktifkan Postingan
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.posts.ban', $post->id) }}" class="d-inline">
                                @csrf
                                <button type="submit"
                                        class="btn btn-danger px-4 py-2 rounded-3 shadow-sm"
                                        style="font-weight: 500;"
                                        onclick="return confirm('Yakin ingin mem-ban postingan ini?')">
                                    <i class="fas fa-ban me-2"></i>
                                    Ban Postingan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Likes Section -->
                    <div class="mb-4">
                        <h5>
                            <i class="fas fa-heart text-danger me-2"></i>
                            Likes ({{ $post->likes_count }})
                        </h5>
                        @if($post->likes->count() > 0)
                            <div style="max-height: 300px; overflow-y: auto;">
                                @foreach($post->likes as $like)
                                    <div class="like-card">
                                        <small>
                                            <i class="fas fa-user me-1"></i>
                                            <strong>{{ $like->user->name }}</strong>
                                            <br>
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $like->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">Belum ada yang menyukai postingan ini.</p>
                        @endif
                    </div>

                    <!-- Comments Section -->
                    <div>
                        <h5>
                            <i class="fas fa-comment text-primary me-2"></i>
                            Komentar ({{ $post->comments_count }})
                        </h5>
                        @if($post->comments->count() > 0)
                            <div style="max-height: 500px; overflow-y: auto;">
                                @foreach($post->comments as $comment)
                                    <div class="comment-card {{ $comment->is_banned ? 'banned-comment' : '' }}">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="d-flex align-items-center">
                                                <strong class="{{ $comment->is_banned ? 'text-muted' : '' }}">
                                                    {{ $comment->user->name }}
                                                </strong>
                                                @if($comment->is_banned)
                                                    <span class="badge bg-danger ms-2" style="font-size: 0.7rem;">Di-ban</span>
                                                @endif
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <small class="text-muted">
                                                    {{ $comment->created_at->diffForHumans() }}
                                                </small>

                                                <!-- Action Buttons -->
                                                <div class="btn-group" role="group">
                                                    @if($comment->is_banned)
                                                        <form method="POST" action="{{ route('admin.comments.unban', $comment->id) }}" class="d-inline">
                                                            @csrf
                                                            <button type="submit"
                                                                    class="btn btn-success btn-sm"
                                                                    style="font-size: 0.7rem; padding: 0.2rem 0.5rem;"
                                                                    onclick="return confirm('Yakin ingin mengaktifkan komentar ini?')"
                                                                    title="Aktifkan komentar">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form method="POST" action="{{ route('admin.comments.ban', $comment->id) }}" class="d-inline">
                                                            @csrf
                                                            <button type="submit"
                                                                    class="btn btn-warning btn-sm"
                                                                    style="font-size: 0.7rem; padding: 0.2rem 0.5rem;"
                                                                    onclick="return confirm('Yakin ingin mem-ban komentar ini?')"
                                                                    title="Ban komentar">
                                                                <i class="fas fa-ban"></i>
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <form method="POST" action="{{ route('admin.comments.destroy', $comment->id) }}" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="btn btn-danger btn-sm"
                                                                style="font-size: 0.7rem; padding: 0.2rem 0.5rem;"
                                                                onclick="return confirm('Yakin ingin menghapus komentar ini?')"
                                                                title="Hapus komentar">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="mb-0 {{ $comment->is_banned ? 'text-muted text-decoration-line-through' : '' }}">
                                            {{ $comment->content }}
                                        </p>
                                        @if($comment->is_banned)
                                            <small class="text-danger">
                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                Komentar ini telah di-ban oleh admin
                                            </small>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">Belum ada komentar pada postingan ini.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
