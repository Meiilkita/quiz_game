@extends('layouts.app')

@section('title', 'Game History')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0"><i class="fas fa-history"></i> My Game History</h4>
            </div>
            <div class="card-body">
                @if($games->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Score</th>
                                <th>Questions</th>
                                <th>Correct</th>
                                <th>Accuracy</th>
                                <th>Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($games as $game)
                            <tr>
                                <td>{{ $game->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-primary fs-6">{{ $game->score }}</span>
                                </td>
                                <td>{{ $game->total_questions }}</td>
                                <td>{{ $game->correct_answers }}</td>
                                <td>
                                    <span class="badge bg-{{ $game->accuracy >= 70 ? 'success' : ($game->accuracy >= 50 ? 'warning' : 'danger') }}">
                                        {{ $game->accuracy }}%
                                    </span>
                                </td>
                                <td>{{ $game->time_spent }}s</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" 
                                            data-bs-target="#detailsModal{{ $game->id }}">
                                        <i class="fas fa-eye"></i> Details
                                    </button>
                                    
                                    <!-- Modal -->
                                    <div class="modal fade" id="detailsModal{{ $game->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Game Details</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Date:</strong> {{ $game->created_at->format('d/m/Y H:i') }}</p>
                                                    <p><strong>Score:</strong> {{ $game->score }}</p>
                                                    <p><strong>Accuracy:</strong> {{ $game->accuracy }}%</p>
                                                    <p><strong>Time Spent:</strong> {{ $game->time_spent }} seconds</p>
                                                    <p><strong>Average Time per Question:</strong> {{ $game->average_time }}s</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($games->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $games->links() }}
                </div>
                @endif
                
                @else
                <div class="text-center py-5">
                    <i class="fas fa-gamepad fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No Games Played Yet</h4>
                    <p class="text-muted">Start your first game to see your history here!</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="fas fa-play"></i> Play Now
                    </a>
                </div>
                @endif
                
                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection