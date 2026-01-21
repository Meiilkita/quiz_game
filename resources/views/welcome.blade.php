@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="row">
    <div class="col-md-8">
        <!-- Hero Section -->
        <div class="card bg-primary text-white mb-4">
            <div class="card-body text-center py-5">
                <h1 class="display-4">🎮 Quiz Game Challenge @Meii</h1>
                <p class="lead">Uji pengetahuanmu dengan berbagai kategori menarik!                    
                </p>
                
                @auth
                <!-- Game Start Form -->
                <div class="mt-4" id="start-game">
                    <h4 class="text-white">Pilih Kategori:</h4>
                    <form action="{{ route('game.start') }}" method="POST" class="row g-3 justify-content-center">
                        @csrf
                        <div class="col-md-6">
                            <select name="category_id" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }} ({{ $category->questions_count }} soal)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="total_questions" class="form-select">
                                <option value="5">5 Soal</option>
                                <option value="10" selected>10 Soal</option>
                                <option value="15">15 Soal</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-light w-100">
                                <i class="fas fa-play"></i> Mulai Game
                            </button>
                        </div>
                    </form>
                </div>
                @else
                <div class="mt-4">
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg me-2">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </div>
                @endauth
            </div>
        </div>

        <!-- Categories -->
        <h3 class="text-white mb-3">Kategori Tersedia</h3>
        <div class="row">
            @foreach($categories as $category)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle p-2 me-2" style="background-color: {{ $category->color }}">
                                <i class="fas fa-folder text-white"></i>
                            </div>
                            <h5 class="card-title mb-0">{{ $category->name }}</h5>
                        </div>
                        <p class="card-text text-muted">{{ $category->description }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-secondary">
                                {{ $category->questions_count }} Soal
                            </span>
                            @auth
                            <form action="{{ route('game.start') }}" method="POST">
                                @csrf
                                <input type="hidden" name="category_id" value="{{ $category->id }}">
                                <input type="hidden" name="total_questions" value="10">
                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                    Play <i class="fas fa-play"></i>
                                </button>
                            </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="col-md-4">
        <!-- Top Players -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-trophy"></i> Top 5 Players</h5>
            </div>
            <div class="card-body">
                @foreach($topPlayers as $index => $player)
                <div class="d-flex align-items-center mb-3">
                    <div class="me-3">
                        @if($index == 0)
                        <span class="badge bg-warning text-dark">🥇</span>
                        @elseif($index == 1)
                        <span class="badge bg-secondary">🥈</span>
                        @elseif($index == 2)
                        <span class="badge bg-danger">🥉</span>
                        @else
                        <span class="badge bg-light text-dark">#{{ $index + 1 }}</span>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-0">{{ $player->name }}</h6>
                        <small class="text-muted">{{ $player->games_played }} game</small>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-primary">{{ $player->total_score }} pts</span>
                    </div>
                </div>
                @endforeach
                
                <a href="{{ route('leaderboard') }}" class="btn btn-outline-success w-100 mt-2">
                    Lihat Full Leaderboard
                </a>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Statistik</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="display-6">{{ $totalQuestions ?? 0 }}</div>
                        <small class="text-muted">Total Soal</small>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="display-6">{{ $totalUsers ?? 0 }}</div>
                        <small class="text-muted">Total Player</small>
                    </div>
                    <div class="col-6">
                        <div class="display-6">{{ $totalGames ?? 0 }}</div>
                        <small class="text-muted">Game Dimainkan</small>
                    </div>
                    <div class="col-6">
                        <div class="display-6">{{ $totalCategories ?? 0 }}</div>
                        <small class="text-muted">Kategori</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection