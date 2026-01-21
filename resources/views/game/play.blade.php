@extends('layouts.app')

@section('title', 'Play Game')

@section('styles')
<style>
    .timer-container {
        position: fixed;
        top: 80px;
        right: 20px;
        background: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 1000;
    }
    
    .timer {
        font-size: 2.5rem;
        font-weight: bold;
        color: #dc3545;
        text-align: center;
    }
    
    .question-card {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .option-btn {
        display: block;
        width: 100%;
        padding: 15px;
        margin: 10px 0;
        text-align: left;
        border: 2px solid #dee2e6;
        border-radius: 10px;
        background: white;
        transition: all 0.3s;
        font-size: 1.1rem;
    }
    
    .option-btn:hover {
        background: #f8f9fa;
        border-color: #6c757d;
    }
    
    .option-btn.selected {
        background: #007bff;
        color: white;
        border-color: #0056b3;
    }
    
    .question-counter {
        font-size: 1.2rem;
        color: #6c757d;
        margin-bottom: 20px;
    }
    
    .question-text {
        font-size: 1.3rem;
        line-height: 1.6;
        margin-bottom: 30px;
    }
</style>
<!-- Add hidden time limit -->
<input type="hidden" id="time-limit" value="{{ $question->time_limit }}">

<!-- Feedback Container -->
<div id="feedback-container" style="display: none;"></div>

<!-- Next Button Container -->
<div id="next-btn-container" class="text-center mt-4"></div>

<!-- Remove the old hidden form -->
<!-- HAPUS: <form id="answer-form" method="POST" ... -->

@endsection

@section('content')
<div class="game-container">
    <!-- Timer -->
    <div class="timer-container">
        <div class="text-center mb-2">
            <small class="text-muted">Time Remaining</small>
        </div>
        <div class="timer" id="timer">30</div>
        <div class="text-center mt-2">
            <small>Question {{ $currentIndex + 1 }}</small>
        </div>
    </div>

    <!-- Question Card -->
    <div class="question-card">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">
                            <i class="fas fa-question-circle"></i> Question {{ $currentIndex + 1 }}
                        </h5>
                    </div>
                    <div>
                        <span class="badge bg-light text-dark">
                            Points: {{ $question->points }}
                        </span>
                    </div>
                </div>
                
                @if($question->category)
                <div class="mt-2">
                    <span class="badge" style="background-color: {{ $question->category->color }}">
                        {{ $question->category->name }}
                    </span>
                </div>
                @endif
            </div>
            
            <div class="card-body">
                <!-- Question Text -->
                <div class="question-text">
                    {{ $question->question }}
                </div>
                
                <!-- Options -->
                <div id="options-container">
                    @foreach(['a', 'b', 'c', 'd'] as $option)
                    <button type="button" 
                            class="option-btn" 
                            data-option="{{ $option }}"
                            onclick="selectOption('{{ $option }}')">
                        <div class="d-flex align-items-center">
                            <div class="option-label me-3">{{ strtoupper($option) }}</div>
                            <div class="flex-grow-1">
                                {{ $question->{'option_' . $option} }}
                            </div>
                            <div class="ms-3">
                                <i class="fas fa-check-circle d-none"></i>
                            </div>
                        </div>
                    </button>
                    @endforeach
                </div>
                
                <!-- Selected Option Display -->
                <div class="mt-4" id="selected-option" style="display: none;">
                    <div class="alert alert-info">
                        <strong>Selected:</strong> <span id="selected-text"></span>
                    </div>
                </div>
                
<!-- Navigation Buttons -->
<div class="mt-4 d-flex justify-content-between">
    <div>
        <button class="btn btn-outline-secondary" onclick="skipQuestion()">
            <i class="fas fa-forward"></i> Skip Question
        </button>
    </div>
    
    <div>
        <!-- TAMBAH TOMBOL NEXT DISINI -->
        <button class="btn btn-info me-2" onclick="goToNextQuestion()" id="next-btn">
            <i class="fas fa-arrow-right"></i> Next Question
        </button>
        
        <button class="btn btn-success btn-lg" id="submit-btn" onclick="submitAnswer()" disabled>
            <i class="fas fa-paper-plane"></i> Submit Answer
        </button>
    </div>
</div>
            
            <div class="card-footer text-muted">
                <small>Time limit: {{ $question->time_limit }} seconds</small>
            </div>
        </div>
        
        <!-- Progress Bar -->
        <div class="mt-3">
            <div class="progress" style="height: 8px;">
                <div class="progress-bar bg-success" id="progress-bar" style="width: 0%"></div>
            </div>
            <div class="text-center mt-2">
                <small id="progress-text">Time: 0s / {{ $question->time_limit }}s</small>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Form for Submission -->
<form id="answer-form" method="POST" action="{{ route('game.answer') }}" style="display: none;">
    @csrf
    <input type="hidden" name="answer" id="selected-answer">
    <input type="hidden" name="time_spent" id="time-spent" value="0">
</form>
@endsection

@section('scripts')
<script>
    // Game Variables
    let timeLimit = {{ $question->time_limit }};
let timeRemaining = timeLimit;
let selectedOption = null;
let timeSpent = 0;
let timerInterval;

// Start Timer
function startTimer() {
    timerInterval = setInterval(function() {
        timeRemaining--;
        timeSpent++;
        
        document.getElementById('timer').textContent = timeRemaining;
        
        let progressPercent = ((timeSpent / timeLimit) * 100);
        document.getElementById('progress-bar').style.width = progressPercent + '%';
        document.getElementById('progress-text').textContent = 
            `Time: ${timeSpent}s / ${timeLimit}s`;
        
        if (timeRemaining <= 10) {
            document.getElementById('timer').style.color = '#dc3545';
        } else if (timeRemaining <= 20) {
            document.getElementById('timer').style.color = '#ffc107';
        }
        
        if (timeRemaining <= 0) {
            clearInterval(timerInterval);
            if (selectedOption) {
                submitAnswer();
            } else {
                skipQuestion();
            }
        }
    }, 1000);
}

// Select an option
function selectOption(option) {
    document.querySelectorAll('.option-btn').forEach(btn => {
        btn.classList.remove('selected');
        btn.querySelector('.fa-check-circle').classList.add('d-none');
    });
    
    const selectedBtn = document.querySelector(`[data-option="${option}"]`);
    selectedBtn.classList.add('selected');
    selectedBtn.querySelector('.fa-check-circle').classList.remove('d-none');
    
    selectedOption = option;
    
    document.getElementById('selected-option').style.display = 'block';
    document.getElementById('selected-text').textContent = 
        `${option.toUpperCase()}. ${selectedBtn.querySelector('.flex-grow-1').textContent}`;
    
    document.getElementById('submit-btn').disabled = false;
}

// Submit answer via AJAX (TANPA RELOAD PAGE)
function submitAnswer() {
    if (!selectedOption) return;
    
    clearInterval(timerInterval);
    
    // Show loading
    document.getElementById('submit-btn').innerHTML = 
        '<i class="fas fa-spinner fa-spin"></i> Processing...';
    document.getElementById('submit-btn').disabled = true;
    
    // AJAX request
    fetch('{{ route("game.answer") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            answer: selectedOption,
            time_spent: timeSpent
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show feedback
            showFeedback(data.correct, data.correct_answer, data.score);
            
            // Wait 2 seconds then load next question
            setTimeout(() => {
                loadNextQuestion();
            }, 2000);
        } else {
            alert('Error: ' + (data.message || 'Unknown error'));
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Network error. Please try again.');
        location.reload();
    });
}

// Show feedback after answer
function showFeedback(isCorrect, correctAnswer, score) {
    // Highlight correct/wrong answer
    document.querySelectorAll('.option-btn').forEach(btn => {
        const option = btn.getAttribute('data-option');
        if (option === correctAnswer) {
            btn.classList.add('correct');
        }
        if (option === selectedOption && !isCorrect) {
            btn.classList.add('incorrect');
        }
    });
    
    // Show feedback message
    const feedbackHTML = `
        <div class="alert alert-${isCorrect ? 'success' : 'danger'} mt-3">
            <h5><i class="fas fa-${isCorrect ? 'check-circle' : 'times-circle'}"></i> 
                ${isCorrect ? 'Correct!' : 'Incorrect!'}
            </h5>
            <p class="mb-0">
                ${isCorrect ? 
                    'Great job! You earned ' + score + ' points.' : 
                    'The correct answer is ' + correctAnswer.toUpperCase() + '.'
                }
            </p>
            <div class="mt-2">
                <strong>Score this question:</strong> ${score} points
            </div>
        </div>
    `;
    
    document.getElementById('feedback-container').innerHTML = feedbackHTML;
    document.getElementById('feedback-container').style.display = 'block';
    
    // Hide submit button
    document.getElementById('submit-btn').style.display = 'none';
    
    // Show Next button
    document.getElementById('next-btn-container').innerHTML = `
        <button class="btn btn-primary btn-lg" onclick="loadNextQuestion()">
            <i class="fas fa-arrow-right"></i> Next Question
        </button>
    `;
}

// Load next question via AJAX
function loadNextQuestion() {
    // Show loading
    document.querySelector('.game-container').innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;"></div>
            <h4 class="mt-3">Loading next question...</h4>
        </div>
    `;
    
    // Fetch next question
    fetch('{{ route("game.play") }}')
    .then(response => response.text())
    .then(html => {
        // Replace entire content
        document.querySelector('.game-container').innerHTML = 
            new DOMParser().parseFromString(html, 'text/html')
            .querySelector('.game-container').innerHTML;
        
        // Reinitialize game
        initializeGame();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error loading next question. Redirecting...');
        window.location.href = '{{ route("game.play") }}';
    });
}

// Skip question
function skipQuestion() {
    clearInterval(timerInterval);
    
    if (!selectedOption) {
        selectedOption = 'a'; // Default
    }
    
    fetch('{{ route("game.answer") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            answer: selectedOption,
            time_spent: timeSpent,
            skipped: true
        })
    })
    .then(() => {
        loadNextQuestion();
    });
}

// Initialize game
function initializeGame() {
    // Re-bind event listeners
    document.querySelectorAll('.option-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            selectOption(this.getAttribute('data-option'));
        });
    });
    
    // Reset variables
    timeLimit = parseInt(document.querySelector('#time-limit').value || {{ $question->time_limit }});
    timeRemaining = timeLimit;
    selectedOption = null;
    timeSpent = 0;
    
    // Start timer
    startTimer();
}

// Keyboard shortcuts
document.addEventListener('keydown', function(event) {
    switch(event.key) {
        case '1': case 'a': selectOption('a'); break;
        case '2': case 'b': selectOption('b'); break;
        case '3': case 'c': selectOption('c'); break;
        case '4': case 'd': selectOption('d'); break;
        case 'Enter': if (selectedOption) submitAnswer(); break;
        case 's': case ' ': skipQuestion(); break;
        case 'n': loadNextQuestion(); break;
    }
});

// Start when page loads
window.onload = function() {
    initializeGame();
};
</script>


@endsection