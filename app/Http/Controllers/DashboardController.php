<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\News;
use App\Models\Event;
use App\Models\Video;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now();
        $lastWeek = now()->subWeek();
        
        // Basic counts
        $stats = [
            'publicationsCount' => Publication::count(),
            'newsCount' => News::count(),
            'eventsCount' => Event::count(), // Ubah ini, count semua event
            'upcomingEventsCount' => Event::where('publish_date', '>=', $today)->count(), // Event yang akan datang
            'videosCount' => Video::count(),
            'galleryCount' => Gallery::count(),
        ];
        
        // Weekly changes
        $stats['publicationsWeeklyChange'] = $this->calculateWeeklyChange(Publication::class);
        $stats['newsWeeklyChange'] = $this->calculateWeeklyChange(News::class);
        $stats['eventsWeeklyChange'] = $this->calculateWeeklyChange(Event::class);
        $stats['videosWeeklyChange'] = $this->calculateWeeklyChange(Video::class);
        
        // Content growth data
        $stats['contentGrowth'] = [
            $stats['publicationsCount'],
            $stats['newsCount'],
            $stats['eventsCount'],
            $stats['videosCount']
        ];
        
        // Chart data - DIPERBAIKI
        $stats['weeklyData'] = $this->getWeeklyChartData();
        $stats['monthlyData'] = $this->getMonthlyChartData();
        $stats['quarterlyData'] = $this->getQuarterlyChartData();
        $stats['yearlyData'] = $this->getYearlyChartData();
        
        // Debug data untuk chart - DIPERBAIKI
        $stats['chartData'] = [
            'week' => [
                'labels' => $stats['weeklyData']['labels'],
                'publications' => $stats['weeklyData']['publications'],
                'news' => $stats['weeklyData']['news'],
                'events' => $stats['weeklyData']['events'],
                'videos' => $stats['weeklyData']['videos']
            ],
            'month' => [
                'labels' => $stats['monthlyData']['labels'],
                'publications' => $stats['monthlyData']['publications'],
                'news' => $stats['monthlyData']['news'],
                'events' => $stats['monthlyData']['events'],
                'videos' => $stats['monthlyData']['videos']
            ],
            'quarter' => [
                'labels' => $stats['quarterlyData']['labels'],
                'publications' => $stats['quarterlyData']['publications'],
                'news' => $stats['quarterlyData']['news'],
                'events' => $stats['quarterlyData']['events'],
                'videos' => $stats['quarterlyData']['videos']
            ],
            'year' => [
                'labels' => $stats['yearlyData']['labels'],
                'publications' => $stats['yearlyData']['publications'],
                'news' => $stats['yearlyData']['news'],
                'events' => $stats['yearlyData']['events'],
                'videos' => $stats['yearlyData']['videos']
            ]
        ];
        
        // Recent publications
        $recentPublications = Publication::latest()->take(5)->get();
        
        // Activity log - DIPERBAIKI
        $activityLog = $this->getActivityLog();
        
        return view('auth.dashboard', compact('stats', 'recentPublications', 'activityLog'));
    }

    public function getStats()
    {
        $today = now();
        $lastWeek = now()->subWeek();
        
        return response()->json([
            'publications' => [
                'total' => Publication::count(),
                'weekly' => Publication::whereBetween('created_at', [$lastWeek, $today])->count()
            ],
            'news' => [
                'total' => News::count(),
                'weekly' => News::whereBetween('created_at', [$lastWeek, $today])->count()
            ],
            'events' => [
                'total' => Event::count(),
                'weekly' => Event::whereBetween('created_at', [$lastWeek, $today])->count()
            ],
            'videos' => [
                'total' => Video::count(),
                'weekly' => Video::whereBetween('created_at', [$lastWeek, $today])->count()
            ]
        ]);
    }

    private function calculateWeeklyChange($model)
    {
        $today = now();
        $lastWeek = now()->subWeek();
        $twoWeeksAgo = now()->subWeeks(2);
        
        $currentWeekCount = $model::whereBetween('created_at', [$lastWeek, $today])->count();
        $previousWeekCount = $model::whereBetween('created_at', [$twoWeeksAgo, $lastWeek])->count();
        
        if ($previousWeekCount === 0) {
            return $currentWeekCount > 0 ? 100 : 0;
        }
        
        return round((($currentWeekCount - $previousWeekCount) / $previousWeekCount) * 100, 1);
    }

    private function getWeeklyChartData()
    {
        $startOfWeek = now()->startOfWeek();
        $labels = [];
        $publications = [];
        $news = [];
        $events = [];
        $videos = [];
        
        for ($i = 0; $i < 7; $i++) {
            $day = $startOfWeek->copy()->addDays($i);
            $labels[] = $day->format('D');
            $publications[] = Publication::whereDate('created_at', $day)->count();
            $news[] = News::whereDate('created_at', $day)->count();
            $events[] = Event::whereDate('created_at', $day)->count();
            $videos[] = Video::whereDate('created_at', $day)->count();
        }
        
        return [
            'labels' => $labels,
            'publications' => $publications,
            'news' => $news,
            'events' => $events,
            'videos' => $videos,
        ];
    }

    private function getMonthlyChartData()
    {
        $startOfMonth = now()->startOfMonth();
        $labels = [];
        $publications = [];
        $news = [];
        $events = [];
        $videos = [];
        
        for ($i = 0; $i < 4; $i++) {
            $weekStart = $startOfMonth->copy()->addWeeks($i);
            $weekEnd = $weekStart->copy()->addDays(6);
            
            $labels[] = 'Week ' . ($i + 1);
            $publications[] = Publication::whereBetween('created_at', [$weekStart, $weekEnd])->count();
            $news[] = News::whereBetween('created_at', [$weekStart, $weekEnd])->count();
            $events[] = Event::whereBetween('created_at', [$weekStart, $weekEnd])->count();
            $videos[] = Video::whereBetween('created_at', [$weekStart, $weekEnd])->count();
        }
        
        return [
            'labels' => $labels,
            'publications' => $publications,
            'news' => $news,
            'events' => $events,
            'videos' => $videos,
        ];
    }

    private function getQuarterlyChartData()
    {
        $quarters = [
            ['label' => 'Jan-Mar', 'start' => 1, 'end' => 3],
            ['label' => 'Apr-Jun', 'start' => 4, 'end' => 6],
            ['label' => 'Jul-Sep', 'start' => 7, 'end' => 9],
            ['label' => 'Oct-Dec', 'start' => 10, 'end' => 12],
        ];
        
        $currentYear = now()->year;
        $labels = [];
        $publications = [];
        $news = [];
        $events = [];
        $videos = [];
        
        foreach ($quarters as $quarter) {
            $startMonth = now()->setYear($currentYear)->setMonth($quarter['start'])->startOfMonth();
            $endMonth = now()->setYear($currentYear)->setMonth($quarter['end'])->endOfMonth();
            
            $labels[] = $quarter['label'];
            $publications[] = Publication::whereBetween('created_at', [$startMonth, $endMonth])->count();
            $news[] = News::whereBetween('created_at', [$startMonth, $endMonth])->count();
            $events[] = Event::whereBetween('created_at', [$startMonth, $endMonth])->count();
            $videos[] = Video::whereBetween('created_at', [$startMonth, $endMonth])->count();
        }
        
        return [
            'labels' => $labels,
            'publications' => $publications,
            'news' => $news,
            'events' => $events,
            'videos' => $videos,
        ];
    }

    private function getYearlyChartData()
    {
        $labels = [];
        $publications = [];
        $news = [];
        $events = [];
        $videos = [];
        
        $currentYear = now()->year;
        
        for ($i = 1; $i <= 12; $i++) {
            $monthStart = now()->setYear($currentYear)->setMonth($i)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();
            
            $labels[] = $monthStart->format('M');
            $publications[] = Publication::whereBetween('created_at', [$monthStart, $monthEnd])->count();
            $news[] = News::whereBetween('created_at', [$monthStart, $monthEnd])->count();
            $events[] = Event::whereBetween('created_at', [$monthStart, $monthEnd])->count();
            $videos[] = Video::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        }
        
        return [
            'labels' => $labels,
            'publications' => $publications,
            'news' => $news,
            'events' => $events,
            'videos' => $videos,
        ];
    }

    private function getActivityLog()
    {
        $activities = [];
        
        // Get recent publications
        $recentPublications = Publication::latest()->take(3)->get();
        foreach ($recentPublications as $publication) {
            $activities[] = [
                'type' => 'publication',
                'icon' => 'fas fa-file-alt',
                'title' => 'New publication created',
                'description' => $publication->title,
                'time' => $publication->created_at->diffForHumans(),
                'timestamp' => $publication->created_at
            ];
        }
        
        // Get recent news
        $recentNews = News::latest()->take(2)->get();
        foreach ($recentNews as $news) {
            $activities[] = [
                'type' => 'news',
                'icon' => 'fas fa-newspaper',
                'title' => 'News article published',
                'description' => $news->title,
                'time' => $news->created_at->diffForHumans(),
                'timestamp' => $news->created_at
            ];
        }
        
        // Get upcoming events - DIPERBAIKI: handle null date
        $upcomingEvents = Event::whereNotNull('publish_date')
            ->where('publish_date', '>=', now())
            ->latest('publish_date')
            ->take(2)
            ->get();
            
        foreach ($upcomingEvents as $event) {
            $activities[] = [
                'type' => 'event',
                'icon' => 'fas fa-calendar-alt',
                'title' => 'Upcoming event',
                'description' => $event->title,
                'time' => $event->date ? $event->date->diffForHumans() : 'Date not set',
                'timestamp' => $event->date
            ];
        }
        
        // Sort by timestamp (most recent first)
        usort($activities, function($a, $b) {
            if (!$a['timestamp'] && !$b['timestamp']) return 0;
            if (!$a['timestamp']) return 1;
            if (!$b['timestamp']) return -1;
            return $b['timestamp'] <=> $a['timestamp'];
        });
        
        // Return only 5 most recent activities
        return array_slice($activities, 0, 5);
    }
}