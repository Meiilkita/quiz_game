@extends('layouts.app')

@section('title', 'Quiz Game - All Questions')

@section('styles')
<style>
    .question-card {
        margin-bottom: 30px;
        border: 2px solid #dee2e6;
        border-radius: 10px;
        padding: 20px;
        display: none;
    }
    
    .question-card.active {
        display: block;
        border-color: #007bff;
    }
    
    .question-nav {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 1000;
    }
    
    .question-list {
        position: fixed;
        left: 20px;
        top: 100px;
        background: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 1000;
        max-height: 400px;
        overflow-y: auto;
    }
    
    .question-number {
        display: inline-block;
        width: 35px;
        height: 35px;
        line-height: 35px;
        text-align: center;
        border-radius: 50%;
        margin: 5px;
        cursor: pointer;
        border: 2px solid #dee2e6;
    }
    
    .question-number.active {
        background: #007bff;
        color: white;
        border-color: #0056b3;
    }
    
    .question-number.answered {
        background: #28a745;
        color: white;
        border-color: #1e7e34;
    }
    
    .option-label {
        display: inline-block;
        width: 30px;
        height: 30px;
        line-height: 30px;
        text-align: center;
        border-radius: 50%;
        margin-right: 10px;
        font-weight: bold;
        background: #e9ecef;
    }
    
    .option-item {
        padding: 12px;
        margin: 8px 0;
        border: 2px solid #dee2e6;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .option-item:hover {
        background: #f8f9fa;
        border-color: #6c757d;
    }
    
    .option-item.selected {
        background: #007bff;
        color: white;
        border-color: #0056b3;
    }
    
    .timer {
        position: fixed;
        top: 80px;
        right: 20px;
        background: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 1000;
        font-size: 1.5rem;
        font-weight: bold;
        color: #dc3545;
    }
</style>
@endsection

@section('content')
<!-- Timer -->
<div class="timer" id="timer">
    Total Time: <span id="total-time">0</span>s
</div>

<!-- Question List Sidebar -->
<div class="question-list">
    <h6>Questions</h6>
    <div id="question-numbers">
        @foreach($questions as $index => $question)
        <div class="question-number {{ $index == 0 ? 'active' : '' }}" 
             onclick="showQuestion({{ $index }})">
            {{ $index + 1 }}
        </div>
        @endforeach
    </div>
    <div class="mt-3">
        <small class="text-muted">Click number to navigate</small>
    </div>
</div>

<!-- Questions Container -->
<div class="container" style="max-width: 800px; margin: 0 auto; padding-bottom: 100px;">
    @foreach($questions as $index => $question)
    <div class="question-card {{ $index == 0 ? 'active' : '' }}" id="question-{{ $index }}">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                Question {{ $index + 1 }} of {{ count($questions) }}
                <span class="float-end">Points: {{ $question['points'] }}</span>
            </h5>
        </div>
        
        <div class="card-body">
            <!-- Question Text -->
            <div class="question-text mb-4">
                <h4>{{ $question['question'] }}</h4>
            </div>
            
            <!-- Options -->
            <div class="options-container">
                @foreach(['a', 'b', 'c', 'd'] as $option)
                <div class="option-item" onclick="selectOption({{ $index }}, '{{ $option }}')"
                     id="option-{{ $index }}-{{ $option }}">
                    <div class="d-flex align-items-center">
                        <div class="option-label">{{ strtoupper($option) }}</div>
                        <div class="flex-grow-1">
                            {{ $question['option_' . $option] }}
                        </div>
                        <div class="ms-3">
                            <i class="fas fa-check d-none"></i>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Notes -->
            <div class="mt-4">
                <textarea class="form-control" rows="2" 
                          placeholder="Notes (optional)" 
                          id="notes-{{ $index }}"></textarea>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Navigation Footer -->
<div class="question-nav">
    <div class="d-flex justify-content-between">
        <button class="btn btn-outline-secondary" onclick="prevQuestion()" id="prev-btn" disabled>
            <i class="fas fa-arrow-left"></i> Previous
        </button>
        
        <div class="mx-3">
            <button class="btn btn-info" onclick="markForReview()">
                <i class="fas fa-flag"></i> Mark for Review
            </button>
        </div>
        
        <button class="btn btn-primary" onclick="nextQuestion()" id="next-btn">
            Next <i class="fas fa-arrow-right"></i>
        </button>
    </div>
    
    <div class="text-center mt-3">
        <button class="btn btn-success btn-lg" onclick="submitAllAnswers()">
            <i class="fas fa-paper-plane"></i> Submit All Answers
        </button>
    </div>
    
    <div class="mt-2 text-center">
        <small class="text-muted" id="progress-text">
            Question 1 of {{ count($questions) }}
        </small>
    </div>
</div>

<!-- Hidden Form -->
<form id="answer-form" method="POST" action="{{ route('game.submitAll') }}" style="display: none;">
    @csrf
    <input type="hidden" name="answers" id="all-answers">
    <input type="hidden" name="total_time" id="total-time-input" value="0">
</form>
@endsection

@section('scripts')
<script>
    // Game State
    let currentQuestion = {{ $currentIndex }};
    let totalQuestions = {{ count($questions) }};
    let answers = {};
    let totalTime = 0;
    let questionStartTime = Date.now();
    
    // Timer
    let timerInterval = setInterval(() => {
        totalTime++;
        document.getElementById('total-time').textContent = totalTime;
    }, 1000);
    
    // Show specific question
    function showQuestion(index) {
        // Hide current question
        document.getElementById(`question-${currentQuestion}`).classList.remove('active');
        document.querySelectorAll('.question-number')[currentQuestion].classList.remove('active');
        
        // Show selected question
        currentQuestion = index;
        document.getElementById(`question-${currentQuestion}`).classList.add('active');
        document.querySelectorAll('.question-number')[currentQuestion].classList.add('active');
        
        // Update navigation buttons
        document.getElementById('prev-btn').disabled = (currentQuestion === 0);
        document.getElementById('next-btn').disabled = (currentQuestion === totalQuestions - 1);
        
        // Update progress text
        document.getElementById('progress-text').textContent = 
            `Question ${currentQuestion + 1} of ${totalQuestions}`;
        
        // Record time spent on previous question
        questionStartTime = Date.now();
    }
    
    // Select option
    function selectOption(questionIndex, option) {
        // Deselect all options for this question
        ['a', 'b', 'c', 'd'].forEach(opt => {
            const elem = document.getElementById(`option-${questionIndex}-${opt}`);
            elem.classList.remove('selected');
            elem.querySelector('.fa-check').classList.add('d-none');
        });
        
        // Select this option
        const selectedElem = document.getElementById(`option-${questionIndex}-${option}`);
        selectedElem.classList.add('selected');
        selectedElem.querySelector('.fa-check').classList.remove('d-none');
        
        // Save answer
        answers[questionIndex] = {
            answer: option,
            notes: document.getElementById(`notes-${questionIndex}`).value,
            time_spent: Math.floor((Date.now() - questionStartTime) / 1000)
        };
        
        // Update question number color
        document.querySelectorAll('.question-number')[questionIndex].classList.add('answered');
        
        // Auto-save to localStorage
        localStorage.setItem('quiz_answers', JSON.stringify(answers));
    }
    
    // Navigation
    function nextQuestion() {
        if (currentQuestion < totalQuestions - 1) {
            showQuestion(currentQuestion + 1);
        }
    }
    
    function prevQuestion() {
        if (currentQuestion > 0) {
            showQuestion(currentQuestion - 1);
        }
    }
    
    // Mark for review
    function markForReview() {
        const qNumber = document.querySelectorAll('.question-number')[currentQuestion];
        qNumber.classList.toggle('review');
        qNumber.style.background = qNumber.classList.contains('review') ? '#ffc107' : '';
    }
    
    // Submit all answers
    function submitAllAnswers() {
        if (confirm(`Submit all ${totalQuestions} questions?`)) {
            clearInterval(timerInterval);
            
            // Prepare data
            const submission = {
                answers: answers,
                total_time: totalTime,
                total_questions: totalQuestions
            };
            
            document.getElementById('all-answers').value = JSON.stringify(answers);
            document.getElementById('total-time-input').value = totalTime;
            
            // Show loading
            document.querySelector('.question-nav').innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary"></div>
                    <p class="mt-2">Submitting answers...</p>
                </div>
            `;
            
            // Submit form
            setTimeout(() => {
                document.getElementById('answer-form').submit();
            }, 1000);
        }
    }
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        switch(e.key) {
            case 'ArrowRight':
                nextQuestion();
                break;
            case 'ArrowLeft':
                prevQuestion();
                break;
            case '1': case 'a': selectOption(currentQuestion, 'a'); break;
            case '2': case 'b': selectOption(currentQuestion, 'b'); break;
            case '3': case 'c': selectOption(currentQuestion, 'c'); break;
            case '4': case 'd': selectOption(currentQuestion, 'd'); break;
            case 'Enter':
                if (currentQuestion === totalQuestions - 1) {
                    submitAllAnswers();
                } else {
                    nextQuestion();
                }
                break;
        }
    });
    
    // Load saved answers from localStorage
    window.onload = function() {
        const saved = localStorage.getItem('quiz_answers');
        if (saved) {
            answers = JSON.parse(saved);
            
            // Restore selections
            Object.keys(answers).forEach(qIndex => {
                const answer = answers[qIndex];
                if (answer.answer) {
                    const elem = document.getElementById(`option-${qIndex}-${answer.answer}`);
                    if (elem) {
                        elem.classList.add('selected');
                        elem.querySelector('.fa-check').classList.remove('d-none');
                        document.querySelectorAll('.question-number')[qIndex].classList.add('answered');
                    }
                }
                
                // Restore notes
                const notesElem = document.getElementById(`notes-${qIndex}`);
                if (notesElem && answer.notes) {
                    notesElem.value = answer.notes;
                }
            });
        }
    };
</script>
@endsection