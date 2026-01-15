<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\News;
use App\Models\User;
use App\Models\Video;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $stats = [
            'publicationsCount' => Publication::count(),
            'newsCount' => News::count(),
            'eventsCount' => Event::count(),
            'videosCount' => Video::count(),
            'galleryCount' => Gallery::count(),
            'usersCount' => User::count(),
            'activitiesCount' => About::where('section', 'activities')->count(),
        ];

        // Recent publications (last 5)
        $recentPublications = Publication::latest()
            ->take(5)
            ->get(['id', 'title', 'image_url', 'created_at']);

        // Recent events (upcoming)
        $recentEvents = Event::where('publish_date', '>=', now())
            ->orderBy('publish_date', 'asc')
            ->take(5)
            ->get(['id', 'title', 'publish_date']);

        // Recent news
        $recentNews = News::latest()
            ->take(5)
            ->get(['id', 'title', 'created_at']);

        // Recent activities (from About model)
        $recentActivities = About::where('section', 'activities')
            ->latest()
            ->take(5)
            ->get(['id', 'title', 'content', 'updated_at']);

        // Recent users (last 7 days)
        $recentUsers = User::where('created_at', '>=', now()->subDays(7))
            ->latest()
            ->take(5)
            ->get(['id', 'name', 'email', 'created_at']);

        // Activity log (combined recent changes)
        $activityLog = collect();
        
        // Add publication activities
        foreach ($recentPublications as $pub) {
            $activityLog->push([
                'type' => 'publication',
                'icon' => 'book',
                'title' => "New publication added: \"{$pub->title}\"",
                'time' => $pub->created_at->diffForHumans(),
                'created_at' => $pub->created_at
            ]);
        }
        
        // Add news activities
        foreach ($recentNews as $news) {
            $activityLog->push([
                'type' => 'news',
                'icon' => 'newspaper',
                'title' => "News published: \"{$news->title}\"",
                'time' => $news->created_at->diffForHumans(),
                'created_at' => $news->created_at
            ]);
        }
        
        // Add user activities
        foreach ($recentUsers as $user) {
            $activityLog->push([
                'type' => 'user',
                'icon' => 'user',
                'title' => "New user registered: {$user->name} ({$user->email})",
                'time' => $user->created_at->diffForHumans(),
                'created_at' => $user->created_at
            ]);
        }

        // Sort activities by date (newest first) and limit to 5
        $activityLog = $activityLog->sortByDesc('created_at')->take(5);

        return view('auth.dashboard', compact(
            'stats',
            'recentPublications',
            'recentEvents',
            'recentNews',
            'recentActivities',
            'recentUsers',
            'activityLog'
        ));
    }

    // Optional: API endpoint for real-time stats
    public function getStats()
    {
        $today = now()->format('Y-m-d');
        $yesterday = now()->subDay()->format('Y-m-d');

        return response()->json([
            'publications' => [
                'total' => Publication::count(),
                'today' => Publication::whereDate('created_at', $today)->count(),
                'yesterday' => Publication::whereDate('created_at', $yesterday)->count(),
            ],
            'news' => [
                'total' => News::count(),
                'today' => News::whereDate('created_at', $today)->count(),
                'yesterday' => News::whereDate('created_at', $yesterday)->count(),
            ],
            'events' => [
                'total' => Event::count(),
                'upcoming' => Event::where('date', '>=', now())->count(),
                'past' => Event::where('date', '<', now())->count(),
            ],
            'videos' => [
                'total' => Video::count(),
                'recent' => Video::whereDate('created_at', '>=', now()->subDays(7))->count(),
            ],
            'users' => [
                'total' => User::count(),
                'recent' => User::whereDate('created_at', '>=', now()->subDays(30))->count(),
            ],
            'trends' => $this->getTrends()
        ]);
    }

    private function getTrends()
    {
        // Calculate percentage changes
        $todayPublications = Publication::whereDate('created_at', now())->count();
        $yesterdayPublications = Publication::whereDate('created_at', now()->subDay())->count();
        
        $todayNews = News::whereDate('created_at', now())->count();
        $yesterdayNews = News::whereDate('created_at', now()->subDay())->count();
        
        return [
            'publications' => $yesterdayPublications > 0 
                ? round((($todayPublications - $yesterdayPublications) / $yesterdayPublications) * 100, 1)
                : 0,
            'news' => $yesterdayNews > 0 
                ? round((($todayNews - $yesterdayNews) / $yesterdayNews) * 100, 1)
                : 0,
        ];
    }
}