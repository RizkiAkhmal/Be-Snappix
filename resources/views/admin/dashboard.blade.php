@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .dashboard-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        padding: 2rem;
        margin-bottom: 2rem;
        border: 1px solid #f0f0f0;
        transition: all 0.3s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

        .welcome-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid #e9ecef;
        }

        .stats-card {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 1.5rem;
            text-align: center;
            transition: all 0.2s ease;
            border: 1px solid #e9ecef;
        }

        .stats-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: white;
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .stats-label {
            color: #6c757d;
            font-weight: 500;
        }
</style>
@endpush

@section('content')
    <!-- Welcome Card -->
    <div class="dashboard-card">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-3" style="color: #2c3e50; font-weight: 600;">
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h2>
                    <p class="text-muted mb-0">
                        Anda berhasil masuk ke dashboard admin Be-Snappix.
                        Kelola aplikasi photography Anda dari sini.
                    </p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-user-shield fa-5x text-primary opacity-25"></i>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="stats-card">
                    <div class="stats-icon" style="background: #f8f9fa; color: #6c757d; border: 1px solid #e9ecef;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stats-number" style="color: #2c3e50;">0</div>
                    <div class="stats-label" style="color: #6c757d;">Total Users</div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="stats-card">
                    <div class="stats-icon" style="background: #f8f9fa; color: #6c757d; border: 1px solid #e9ecef;">
                        <i class="fas fa-images"></i>
                    </div>
                    <div class="stats-number" style="color: #2c3e50;">0</div>
                    <div class="stats-label" style="color: #6c757d;">Total Photos</div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="stats-card">
                    <div class="stats-icon" style="background: #f8f9fa; color: #6c757d; border: 1px solid #e9ecef;">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stats-number" style="color: #2c3e50;">0</div>
                    <div class="stats-label" style="color: #6c757d;">Bookings</div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="stats-card">
                    <div class="stats-icon" style="background: #f8f9fa; color: #6c757d; border: 1px solid #e9ecef;">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stats-number" style="color: #2c3e50;">Rp 0</div>
                    <div class="stats-label" style="color: #6c757d;">Revenue</div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="welcome-card">
                    <h4 class="mb-3">
                        <i class="fas fa-bolt me-2 text-warning"></i>
                        Quick Actions
                    </h4>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-images me-2"></i>
                                Kelola Postingan
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-success w-100">
                                <i class="fas fa-users me-2"></i>
                                Kelola User
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-outline-info w-100">
                                <i class="fas fa-calendar-plus me-2"></i>
                                New Booking
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-outline-warning w-100">
                                <i class="fas fa-cog me-2"></i>
                                Settings
                            </a>
                        </div>
                    </div>
                </div>
            </div>
    </div>
@endsection
