<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Banner;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\Game;
use App\Models\QuizCategory;
use App\Models\QuizResult;
use App\Models\User;
use App\Models\Video;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'articles' => Article::count(),
            'videos' => Video::count(),
            'quiz_categories' => QuizCategory::count(),
            'quiz_results' => QuizResult::count(),
            'galleries' => Gallery::count(),
            'games' => Game::count(),
            'banners' => Banner::count(),
            'unread_contacts' => Contact::unread()->count(),
            // Peserta unik: quiz bisa diisi tanpa login (participant_name),
            // jadi dihitung dari kombinasi user terdaftar + nama peserta tamu.
            'total_participants' => QuizResult::whereNotNull('user_id')->distinct('user_id')->count('user_id')
                + QuizResult::whereNull('user_id')->distinct('participant_name')->count('participant_name'),
        ];

        $quizChart = QuizResult::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('created_at', '>=', now()->subDays(14))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $scoreDistribution = [
            'Master Eco Warrior' => QuizResult::where('badge', 'Master Eco Warrior')->count(),
            'Eco Hero' => QuizResult::where('badge', 'Eco Hero')->count(),
            'Eco Explorer' => QuizResult::where('badge', 'Eco Explorer')->count(),
            'Eco Pemula' => QuizResult::where('badge', 'Eco Pemula')->count(),
        ];

        $topArticles = Article::published()->orderByDesc('views')->take(5)->get();
        $topVideos = Video::published()->orderByDesc('views')->take(5)->get();
        $latestContacts = Contact::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'quizChart', 'scoreDistribution', 'topArticles', 'topVideos', 'latestContacts'
        ));
    }
}
