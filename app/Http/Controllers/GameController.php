<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GameResult;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    public function start(Request $request)
    {
        $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'total_questions' => 'required|integer|min:5|max:20'
        ]);

        $categoryId = $request->category_id;
        $totalQuestions = $request->total_questions;

        // Ambil soal acak
        $questions = Question::when($categoryId, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->inRandomOrder()
            ->limit($totalQuestions)
            ->get();

        if ($questions->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada soal tersedia untuk kategori ini.');
        }

        // Simpan session game
        session([
            'game_questions' => $questions->pluck('id')->toArray(),
            'game_started' => now(),
            'game_category' => $categoryId,
            'current_question' => 0,
            'answers' => [],
            'score' => 0
        ]);

        return redirect()->route('game.play');
    }

    public function play()
    {
        if (!session()->has('game_questions')) {
            return redirect()->route('home')->with('error', 'Sesi game tidak ditemukan.');
        }

        $questionIds = session('game_questions');
        $currentIndex = session('current_question', 0);

        if ($currentIndex >= count($questionIds)) {
            return $this->finish();
        }

        $question = Question::with('category')->find($questionIds[$currentIndex]);

        return view('game.play', compact('question', 'currentIndex'));
    }

    public function answer(Request $request)
    {
        $request->validate([
            'answer' => 'required|in:a,b,c,d',
            'time_spent' => 'required|integer'
        ]);
    
        $questionId = session('game_questions')[session('current_question')];
        $question = Question::find($questionId);
        $answer = $request->answer;
        $timeSpent = $request->time_spent;
    
        // Hitung score
        $isCorrect = $question->isCorrect($answer);
        $baseScore = $question->points;
        $timeBonus = max(0, $question->time_limit - $timeSpent);
        $score = $isCorrect ? $baseScore + $timeBonus : 0;
    
        // Update session
        $answers = session('answers', []);
        $answers[] = [
            'question_id' => $questionId,
            'answer' => $answer,
            'correct_answer' => $question->correct_answer,
            'is_correct' => $isCorrect,
            'time_spent' => $timeSpent,
            'score' => $score
        ];
    
        session([
            'answers' => $answers,
            'score' => session('score', 0) + $score,
            'current_question' => session('current_question', 0) + 1
        ]);
    
        // Return JSON response (TANPA REDIRECT)
        return response()->json([
            'success' => true,
            'correct' => $isCorrect,
            'correct_answer' => $question->correct_answer,
            'score' => $score,
            'total_score' => session('score', 0),
            'current_question' => session('current_question', 0),
            'total_questions' => count(session('game_questions', [])),
            'next_url' => route('game.play') // For fallback
        ]);
    }
    public function next()
    {
        if (!session()->has('game_questions')) {
            return redirect()->route('home');
        }
    
        // Update current question index
        $currentIndex = session('current_question', 0);
        session(['current_question' => $currentIndex + 1]);
        
        // Skip current question (no answer)
        $answers = session('answers', []);
        $answers[] = [
            'question_id' => session('game_questions')[$currentIndex],
            'answer' => null, // null berarti skipped
            'is_correct' => false,
            'time_spent' => 0,
            'score' => 0
        ];
        session(['answers' => $answers]);
        
        // Check if game finished
        if (session('current_question') >= count(session('game_questions'))) {
            return $this->finish();
        }
        
        return redirect()->route('game.play');
    }
    private function finish()
    {
        $answers = session('answers', []);
        $totalScore = session('score', 0);
        $totalQuestions = count(session('game_questions', []));
        $correctAnswers = count(array_filter($answers, fn($a) => $a['is_correct']));
        $totalTime = array_sum(array_column($answers, 'time_spent'));

        // Save game result
        $gameResult = GameResult::create([
            'user_id' => Auth::id(),
            'score' => $totalScore,
            'total_questions' => $totalQuestions,
            'correct_answers' => $correctAnswers,
            'time_spent' => $totalTime,
            'answers' => $answers
        ]);

        // Update user stats
        $user = Auth::user();
        $user->total_score += $totalScore;
        $user->games_played += 1;
        $user->save();

        // Clear session
        session()->forget([
            'game_questions',
            'game_started',
            'game_category',
            'current_question',
            'answers',
            'score'
        ]);

        return view('game.result', compact('gameResult', 'totalScore', 'totalQuestions', 'correctAnswers'));
    }

    public function history()
    {
        $games = Auth::user()->gameResults()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('game.history', compact('games'));
    }
    public function playAll()
{
    if (!session()->has('game_questions')) {
        return redirect()->route('home');
    }

    $questions = session('game_questions');
    $currentIndex = session('current_question', 0);
    
    return view('game.play-all', compact('questions', 'currentIndex'));
}
public function submitAll(Request $request)
{
    $request->validate([
        'answers' => 'required|json',
        'total_time' => 'required|integer'
    ]);
    
    $answers = json_decode($request->answers, true);
    $totalTime = $request->total_time;
    
    // Calculate score
    $score = 0;
    $correctAnswers = 0;
    $questions = session('game_questions');
    
    foreach ($answers as $index => $answerData) {
        $question = $questions[$index];
        $isCorrect = ($answerData['answer'] === $question['correct_answer']);
        
        if ($isCorrect) {
            $score += $question['points'];
            $correctAnswers++;
        }
    }
    
    // Save game result
    $gameResult = GameResult::create([
        'user_id' => Auth::id(),
        'score' => $score,
        'total_questions' => count($questions),
        'correct_answers' => $correctAnswers,
        'time_spent' => $totalTime,
        'answers' => $answers
    ]);
    
    // Update user
    $user = Auth::user();
    $user->total_score += $score;
    $user->games_played += 1;
    $user->save();
    
    // Clear session
    session()->forget([
        'game_questions',
        'game_started',
        'current_question',
        'answers',
        'score'
    ]);
    
    // Clear localStorage
    return view('game.result', [
        'gameResult' => $gameResult,
        'totalScore' => $score,
        'totalQuestions' => count($questions),
        'correctAnswers' => $correctAnswers
    ]);
}
public function getQuestion()
{
    if (!session()->has('game_questions')) {
        return response()->json(['error' => 'No game session'], 400);
    }

    $questionIds = session('game_questions');
    $currentIndex = session('current_question', 0);

    if ($currentIndex >= count($questionIds)) {
        return response()->json(['finished' => true]);
    }

    $question = Question::with('category')->find($questionIds[$currentIndex]);

    return response()->json([
        'question' => $question,
        'current_index' => $currentIndex,
        'total_questions' => count($questionIds)
    ]);
}
}