<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Banner;
use App\Models\Gallery;
use App\Models\QuizResult;
use App\Models\Setting;
use App\Models\Video;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->position('hero')->orderBy('order')->get();
        $latestArticles = Article::published()->latest()->take(4)->get();
        $latestVideos = Video::published()->latest()->take(3)->get();
        $galleries = Gallery::orderByDesc('event_date')->take(6)->get();

        $stats = [
            'total_articles' => Article::published()->count(),
            'total_videos' => Video::published()->count(),
            'total_quiz_participants' => QuizResult::distinct('participant_name')->count('participant_name'),
            'total_quiz_taken' => QuizResult::count(),
        ];

        return view('pages.home', compact('banners', 'latestArticles', 'latestVideos', 'galleries', 'stats'));
    }

    public function about()
    {
        $village = Setting::group('desa')->pluck('value', 'key');

        return view('pages.about', compact('village'));
    }
}
