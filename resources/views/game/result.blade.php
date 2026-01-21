@extends('layouts.app')

@section('title', 'Game Result')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-trophy"></i> Game Completed!</h4>
            </div>
            <div class="card-body text-center">
                <!-- Score Display -->
                <div class="display-1 mb-4">
                    🎯
                </div>
                
                <h1 class="display-3 text-primary">{{ $gameResult->score }} Points</h1>
                
                <div class="row mt-5">
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="display-4">{{ $gameResult->correct_answers }}</div>
                                <small>Correct Answers</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="display-4">{{ $gameResult->total_questions }}</div>
                                <small>Total Questions</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="display-4">{{ $gameResult->accuracy }}%</div>
                                <small>Accuracy</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="display-4">{{ $gameResult->time_spent }}s</div>
                                <small>Time Spent</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Performance Message -->
                <div class="mt-5">
                    @if($gameResult->accuracy >= 80)
                    <div class="alert alert-success">
                        <h4><i class="fas fa-star"></i> Excellent Performance!</h4>
                        <p class="mb-0">You're a quiz master! Keep up the good work!</p>
                    </div>
                    @elseif($gameResult->accuracy >= 60)
                    <div class="alert alert-info">
                        <h4><i class="fas fa-thumbs-up"></i> Good Job!</h4>
                        <p class="mb-0">Solid performance! You're getting better!</p>
                    </div>
                    @else
                    <div class="alert alert-warning">
                        <h4><i class="fas fa-lightbulb"></i> Keep Practicing!</h4>
                        <p class="mb-0">Practice makes perfect! Try again to improve your score.</p>
                    </div>
                    @endif
                </div>
                
                <!-- Action Buttons -->
                <div class="mt-4">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg me-2">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                    <a href="{{ route('game.history') }}" class="btn btn-outline-primary btn-lg me-2">
                        <i class="fas fa-history"></i> View History
                    </a>
                    <a href="{{ route('leaderboard') }}" class="btn btn-outline-success btn-lg">
                        <i class="fas fa-trophy"></i> Leaderboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection