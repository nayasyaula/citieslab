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
            'eventsCount' => Event::where('publish_date', '>=', $today)->count(),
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
        
        // Chart data - PERBAIKAN DI SINI
        $stats['weeklyData'] = $this->getWeeklyChartData();
        $stats['monthlyData'] = $this->getMonthlyChartData();
        $stats['quarterlyData'] = $this->getQuarterlyChartData();
        $stats['yearlyData'] = $this->getYearlyChartData();
        
        // Debug data untuk chart
        $stats['chartData'] = [
            'week' => [
                'labels' => $stats['weeklyData']['labels'],
                'publications' => $stats['weeklyData']['publications'],
                'news' => $stats['weeklyData']['news']
            ],
            'month' => [
                'labels' => $stats['monthlyData']['labels'],
                'publications' => $stats['monthlyData']['publications'],
                'news' => $stats['monthlyData']['news']
            ],
            'quarter' => [
                'labels' => $stats['quarterlyData']['labels'],
                'publications' => $stats['quarterlyData']['publications'],
                'news' => $stats['quarterlyData']['news']
            ],
            'year' => [
                'labels' => $stats['yearlyData']['labels'],
                'publications' => $stats['yearlyData']['publications'],
                'news' => $stats['yearlyData']['news']
            ]
        ];
        
        // Recent publications
        $recentPublications = Publication::latest()->take(5)->get();
        
        // Activity log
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
        $days = [];
        
        for ($i = 0; $i < 7; $i++) {
            $day = $startOfWeek->copy()->addDays($i);
            $days[$day->format('D')] = [
                'publications' => Publication::whereDate('created_at', $day)->count(),
                'news' => News::whereDate('created_at', $day)->count(),
                'events' => Event::whereDate('created_at', $day)->count(),
                'videos' => Video::whereDate('created_at', $day)->count(),
            ];
        }
        
        return [
            'labels' => array_keys($days),
            'publications' => array_values(array_column($days, 'publications')), // PERUBAHAN: array_values()
            'news' => array_values(array_column($days, 'news')),
            'events' => array_values(array_column($days, 'events')),
            'videos' => array_values(array_column($days, 'videos')),
        ];
    }

    private function getMonthlyChartData()
    {
        $startOfMonth = now()->startOfMonth();
        $weeks = [];
        
        for ($i = 0; $i < 4; $i++) {
            $weekStart = $startOfMonth->copy()->addWeeks($i);
            $weekEnd = $weekStart->copy()->addDays(6);
            
            $weeks["Week " . ($i + 1)] = [
                'publications' => Publication::whereBetween('created_at', [$weekStart, $weekEnd])->count(),
                'news' => News::whereBetween('created_at', [$weekStart, $weekEnd])->count(),
                'events' => Event::whereBetween('created_at', [$weekStart, $weekEnd])->count(),
                'videos' => Video::whereBetween('created_at', [$weekStart, $weekEnd])->count(),
            ];
        }
        
        return [
            'labels' => array_keys($weeks),
            'publications' => array_values(array_column($weeks, 'publications')), // PERUBAHAN: array_values()
            'news' => array_values(array_column($weeks, 'news')),
            'events' => array_values(array_column($weeks, 'events')),
            'videos' => array_values(array_column($weeks, 'videos')),
        ];
    }
    private function getQuarterlyChartData()
    {
        $quarters = [
            'Jan-Mar' => [
                'start' => now()->startOfYear(),
                'end' => now()->startOfYear()->addMonths(2)->endOfMonth(),
            ],
            'Apr-Jun' => [
                'start' => now()->startOfYear()->addMonths(3),
                'end' => now()->startOfYear()->addMonths(5)->endOfMonth(),
            ],
            'Jul-Sep' => [
                'start' => now()->startOfYear()->addMonths(6),
                'end' => now()->startOfYear()->addMonths(8)->endOfMonth(),
            ],
            'Oct-Dec' => [
                'start' => now()->startOfYear()->addMonths(9),
                'end' => now()->startOfYear()->addMonths(11)->endOfMonth(),
            ],
        ];
        
        $data = [];
        foreach ($quarters as $label => $dates) {
            $data[$label] = [
                'publications' => Publication::whereBetween('created_at', [$dates['start'], $dates['end']])->count(),
                'news' => News::whereBetween('created_at', [$dates['start'], $dates['end']])->count(),
                'events' => Event::whereBetween('created_at', [$dates['start'], $dates['end']])->count(),
                'videos' => Video::whereBetween('created_at', [$dates['start'], $dates['end']])->count(),
            ];
        }
        
        return [
            'labels' => array_keys($data),
            'publications' => array_column($data, 'publications'),
            'news' => array_column($data, 'news'),
            'events' => array_column($data, 'events'),
            'videos' => array_column($data, 'videos'),
        ];
    }

    private function getYearlyChartData()
    {
        $months = [];
        $currentYear = now()->year;
        
        for ($i = 1; $i <= 12; $i++) {
            $monthStart = now()->setYear($currentYear)->setMonth($i)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();
            $monthName = $monthStart->format('M');
            
            $months[$monthName] = [
                'publications' => Publication::whereBetween('created_at', [$monthStart, $monthEnd])->count(),
                'news' => News::whereBetween('created_at', [$monthStart, $monthEnd])->count(),
                'events' => Event::whereBetween('created_at', [$monthStart, $monthEnd])->count(),
                'videos' => Video::whereBetween('created_at', [$monthStart, $monthEnd])->count(),
            ];
        }
        
        return [
            'labels' => array_keys($months),
            'publications' => array_column($months, 'publications'),
            'news' => array_column($months, 'news'),
            'events' => array_column($months, 'events'),
            'videos' => array_column($months, 'videos'),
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
                'title' => 'New publication created',
                'description' => $publication->title,
                'time' => $publication->created_at->diffForHumans(),
            ];
        }
        
        // Get recent news
        $recentNews = News::latest()->take(2)->get();
        foreach ($recentNews as $news) {
            $activities[] = [
                'type' => 'news',
                'title' => 'News article published',
                'description' => $news->title,
                'time' => $news->created_at->diffForHumans(),
            ];
        }
        
        // Get upcoming events
        $upcomingEvents = Event::where('publish_date', '>=', now())->latest()->take(2)->get();
        foreach ($upcomingEvents as $event) {
            $activities[] = [
                'type' => 'event',
                'title' => 'Upcoming event',
                'description' => $event->title,
                'time' => $event->date->diffForHumans(),
            ];
        }
        
        // Sort by time (most recent first)
        usort($activities, function($a, $b) {
            return strtotime($b['time']) <=> strtotime($a['time']);
        });
        
        // Return only 5 most recent activities
        return array_slice($activities, 0, 5);
    }
}