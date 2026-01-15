<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function show()
    {
        try {
            $aboutHero = Hero::where('page', 'about')->first();

            $introduction = About::where('section', 'introduction')
                ->where('is_active', true)
                ->first();

            $activities = About::where('section', 'activities')
                ->where('is_active', true)
                ->orderBy('order', 'asc')
                ->get();

            $foundation = About::where('section', 'foundation')
                ->where('is_active', true)
                ->first();

            // Debug lebih detail
            \Log::info('About Page Data:', [
                'hero' => $aboutHero ? $aboutHero->toArray() : 'Not found',
                'introduction' => $introduction ? $introduction->toArray() : 'Not found',
                'activities' => $activities->toArray(),
                'foundation' => $foundation ? $foundation->toArray() : 'Not found'
            ]);

            // Debug jumlah data di About model
            \Log::info('Total About records:', ['count' => About::count()]);
            \Log::info('About sections:', About::pluck('section')->toArray());

            return view('about', compact('aboutHero', 'introduction', 'activities', 'foundation'));
        } catch (\Exception $e) {
            \Log::error('Error in about page: ' . $e->getMessage());
            return view('about', [
                'aboutHero' => null,
                'introduction' => null,
                'activities' => collect(),
                'foundation' => null
            ]);
        }
    }

    // Show edit form
    public function edit()
    {
        $introduction = About::where('section', 'introduction')->first();
        $activities = About::where('section', 'activities')->get();
        $foundation = About::where('section', 'foundation')->first();

        return view('auth.about', compact('introduction', 'activities', 'foundation'));
    }

    // Update about page
    public function update(Request $request)
    {
        $validated = $request->validate([
            'introduction.content' => 'required|string',

            'foundation.content' => 'required|string',

            'activities.*.id' => 'nullable|exists:abouts,id',
            'activities.*.title' => 'required|string|max:255',
            'activities.*.description' => 'required|string|max:500',
            'activities.*.icon' => 'nullable|string|max:50',

            'new_activities.*.title' => 'nullable|string|max:255',
            'new_activities.*.description' => 'nullable|string|max:500',
            'new_activities.*.icon' => 'nullable|string|max:50',
        ]);

        // Update introduction
        About::updateOrCreate(
            ['section' => 'introduction'],
            [
                'title' => 'Who We Are',
                'content' => $validated['introduction']['content'],
            ]
        );

        // Update existing activities
        if (isset($validated['activities'])) {
            foreach ($validated['activities'] as $id => $activity) {
                $activityModel = About::find($id);
                if ($activityModel) {
                    $activityModel->update([
                        'title' => $activity['title'],
                        'content' => $activity['description'],
                        'icon' => $activity['icon'] ?? 'default-icon',
                    ]);
                }
            }
        }

        // Add new activities
        if (isset($validated['new_activities'])) {
            foreach ($validated['new_activities'] as $newActivity) {
                if (!empty($newActivity['title'])) {
                    About::create([
                        'section' => 'activities',
                        'title' => $newActivity['title'],
                        'content' => $newActivity['description'],
                        'icon' => $newActivity['icon'] ?? 'default-icon',
                        'order' => About::where('section', 'activities')->max('order') + 1,
                    ]);
                }
            }
        }

        // Update foundation
        About::updateOrCreate(
            ['section' => 'foundation'],
            [
                'title' => 'Collaboration & Foundation',
                'content' => $validated['foundation']['content'],
            ]
        );

        return redirect()->route('admin.about.edit')->with('success', 'About page updated successfully!');
    }

    // Delete activity
    public function destroyActivity($id)
    {
        try {
            // Cek apakah activity ada
            $activity = About::find($id);

            if (!$activity) {
                return redirect()->route('admin.about.edit')
                    ->with('error', 'Activity not found');
            }

            // Pastikan ini adalah activity (section = activities)
            if ($activity->section !== 'activities') {
                return redirect()->route('admin.about.edit')
                    ->with('error', 'Only activity items can be deleted');
            }

            // Simpan title untuk pesan
            $activityTitle = $activity->title;

            // Delete
            $activity->delete();

            \Log::info('Activity deleted:', ['id' => $id, 'title' => $activityTitle]);

            return redirect()->route('about.edit')
                ->with('success', 'Activity "' . $activityTitle . '" deleted successfully!');
        } catch (\Exception $e) {
            \Log::error('Error deleting activity:', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return redirect()->route('about.edit')
                ->with('error', 'Error deleting activity: ' . $e->getMessage());
        }
    }
}
