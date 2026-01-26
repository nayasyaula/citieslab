<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AboutController extends Controller
{
    // Show public about page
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

            return view('about', compact('aboutHero', 'introduction', 'activities', 'foundation'));
        } catch (\Exception $e) {
            Log::error('Error in about page: ' . $e->getMessage());
            return view('about', [
                'aboutHero' => null,
                'introduction' => null,
                'activities' => collect(),
                'foundation' => null
            ]);
        }
    }

    public function edit()
    {
        $introduction = About::where('section', 'introduction')->first();
        $activities = About::where('section', 'activities')
            ->orderBy('order', 'asc')
            ->get();
        $foundation = About::where('section', 'foundation')->first();

        // Set default values jika tidak ada
        if (!$introduction) {
            $introduction = (object) [
                'title' => 'Who We Are',
                'content' => ''
            ];
        }

        if (!$foundation) {
            $foundation = (object) [
                'title' => 'Collaboration & Foundation',
                'content' => ''
            ];
        }

        // Calculate next order number for new activities
        $nextOrder = $activities->count() + 1;

        return view('auth.about', compact('introduction', 'activities', 'foundation', 'nextOrder'));
    }

    // Update Introduction Only
    public function updateIntroduction(Request $request)
    {
        try {
            \Log::info('=== UPDATE INTRODUCTION REQUEST ===');
            \Log::info('Request Data:', $request->all());

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string',
            ]);

            \Log::info('Validated Data:', $validated);

            // Update or create introduction
            $introduction = About::updateOrCreate(
                ['section' => 'introduction'],
                [
                    'title' => $validated['title'],
                    'content' => $validated['content'],
                    'is_active' => true
                ]
            );

            \Log::info('Introduction saved:', $introduction->toArray());

            // Jika request AJAX, return JSON
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Introduction saved successfully!',
                    'data' => $introduction
                ]);
            }

            return redirect()->route('admin.about.edit')
                ->with('success', 'Introduction saved successfully!')
                ->with('introduction', $introduction);
        } catch (\Exception $e) {
            \Log::error('Error updating introduction: ' . $e->getMessage());
            \Log::error('Error trace:', ['trace' => $e->getTraceAsString()]);

            $errorMessage = 'Failed to save introduction: ' . $e->getMessage();

            // Jika request AJAX, return JSON error
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }

            return back()->with('error', $errorMessage);
        }
    }

    // Update Foundation Only
    public function updateFoundation(Request $request)
    {
        try {
            \Log::info('=== UPDATE FOUNDATION REQUEST ===');
            \Log::info('Request Data:', $request->all());

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string',
            ]);

            \Log::info('Validated Data:', $validated);

            // Update or create foundation
            $foundation = About::updateOrCreate(
                ['section' => 'foundation'],
                [
                    'title' => $validated['title'],
                    'content' => $validated['content'],
                    'is_active' => true
                ]
            );

            \Log::info('Foundation saved:', $foundation->toArray());

            // Jika request AJAX, return JSON
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Foundation saved successfully!',
                    'data' => $foundation
                ]);
            }

            return redirect()->route('admin.about.edit')
                ->with('success', 'Foundation saved successfully!')
                ->with('foundation', $foundation);
        } catch (\Exception $e) {
            \Log::error('Error updating foundation: ' . $e->getMessage());
            \Log::error('Error trace:', ['trace' => $e->getTraceAsString()]);

            $errorMessage = 'Failed to save foundation: ' . $e->getMessage();

            // Jika request AJAX, return JSON error
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }

            return back()->with('error', $errorMessage);
        }
    }

    // Get activity for edit form
    public function editActivity($id)
    {
        try {
            $activity = About::findOrFail($id);

            return response()->json([
                'success' => true,
                'activity' => $activity
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting activity for edit: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Activity not found'
            ], 404);
        }
    }

    public function updateActivity(Request $request, $id)
    {
        try {
            $activity = About::findOrFail($id);

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string|max:1000',
                'icon' => 'nullable|string|max:50',
                'order' => 'required|integer|min:1',
                'is_active' => 'required|boolean'
            ]);

            // Keep the original order when editing
            $validated['order'] = $activity->order;

            $activity->update([
                'title' => $validated['title'],
                'content' => $validated['content'],
                'icon' => $validated['icon'] ?? 'shield-check',
                'is_active' => $validated['is_active']
                // Order tetap tidak diubah
            ]);

            Log::info('Activity updated:', ['id' => $activity->id, 'title' => $activity->title]);

            return response()->json([
                'success' => true,
                'message' => 'Activity updated successfully!',
                'activity' => $activity
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating activity: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update activity: ' . $e->getMessage()
            ], 500);
        }
    }

    // Delete activity
    public function destroyActivity($id)
    {
        try {
            $activity = About::findOrFail($id);

            // Pastikan ini adalah activity
            if ($activity->section !== 'activities') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only activity items can be deleted'
                ], 400);
            }

            $activityTitle = $activity->title;
            $activity->delete();

            Log::info('Activity deleted:', ['id' => $id, 'title' => $activityTitle]);

            return response()->json([
                'success' => true,
                'message' => 'Activity deleted successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting activity: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete activity: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get single activity (for AJAX)
public function getActivity($id)
{
    return $this->editActivity($id);
}

    public function storeActivity(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string|max:1000',
                'icon' => 'nullable|string|max:50',
                'order' => 'required|integer|min:1',
                'is_active' => 'required|boolean'
            ]);

            // Jika order sudah ada, shift activities yang lain
            $existingOrder = About::where('section', 'activities')
                ->where('order', $validated['order'])
                ->exists();

            if ($existingOrder) {
                // Increment order untuk semua activities yang order >= order baru
                About::where('section', 'activities')
                    ->where('order', '>=', $validated['order'])
                    ->increment('order');
            }

            $activity = About::create([
                'section' => 'activities',
                'title' => $validated['title'],
                'content' => $validated['content'],
                'icon' => $validated['icon'] ?? 'shield-check',
                'order' => $validated['order'],
                'is_active' => $validated['is_active']
            ]);

            Log::info('Activity created:', ['id' => $activity->id, 'title' => $activity->title]);

            return response()->json([
                'success' => true,
                'message' => 'Activity added successfully!',
                'activity' => $activity
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error storing activity: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to add activity: ' . $e->getMessage()
            ], 500);
        }
    }
}
