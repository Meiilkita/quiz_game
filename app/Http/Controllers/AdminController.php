<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (auth()->user()->email !== 'admin@quiz.com') {
                return redirect()->route('home')->with('error', 'Akses ditolak!');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $stats = [
            'total_questions' => Question::count(),
            'total_categories' => Category::count(),
            'total_users' => \App\Models\User::count(),
            'total_games' => \App\Models\GameResult::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    // Categories CRUD
    public function categories()
    {
        $categories = Category::withCount('questions')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'color' => 'required|string'
        ]);

        Category::create($request->all());

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'color' => 'required|string'
        ]);

        $category->update($request->all());

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dihapus.');
    }

    // Questions CRUD
    public function questions()
    {
        $questions = Question::with('category')->latest()->paginate(10);
        $categories = Category::all();
        
        return view('admin.questions', compact('questions', 'categories'));
    }

    public function storeQuestion(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|in:a,b,c,d',
            'points' => 'required|integer|min:1',
            'time_limit' => 'required|integer|min:5'
        ]);

        Question::create($request->all());

        return redirect()->route('admin.questions')->with('success', 'Soal berhasil ditambahkan.');
    }

    public function updateQuestion(Request $request, Question $question)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|in:a,b,c,d',
            'points' => 'required|integer|min:1',
            'time_limit' => 'required|integer|min:5'
        ]);

        $question->update($request->all());

        return redirect()->route('admin.questions')->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroyQuestion(Question $question)
    {
        $question->delete();
        return redirect()->route('admin.questions')->with('success', 'Soal berhasil dihapus.');
    }
}