<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::with('user')->orderBy('date', 'asc')->orderBy('start_time', 'asc')->get();
        return view('activities.index', compact('activities'));
    }

    public function create()
    {
        return view('activities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        Auth::user()->activities()->create($validated);

        return redirect()->route('activities.index')->with('success', 'Kegiatan berhasil diajukan ke Kepala!');
    }

    public function edit(Activity $activity)
    {
        // Hanya staff yang buat atau admin (jika ada) yang bisa edit
        if ($activity->user_id !== Auth::id() && !Auth::user()->isStaff()) {
            abort(403);
        }
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        if ($activity->user_id !== Auth::id() && !Auth::user()->isStaff()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'status' => 'required|in:pending,ongoing,completed,canceled',
        ]);

        $activity->update($validated);

        return redirect()->route('activities.index')->with('success', 'Kegiatan berhasil diperbarui!');
    }

    public function destroy(Activity $activity)
    {
        if ($activity->user_id !== Auth::id() && !Auth::user()->isStaff()) {
            abort(403);
        }
        $activity->delete();
        return redirect()->route('activities.index')->with('success', 'Kegiatan berhasil dihapus!');
    }

    // Method baru untuk Kepala Konfirmasi
    public function confirm(Request $request, Activity $activity)
    {
        if (!Auth::user()->isKepala()) {
            abort(403);
        }

        $request->validate([
            'kepala_status' => 'required|in:accepted,rejected,pending',
        ]);

        $activity->update([
            'kepala_status' => $request->kepala_status
        ]);

        return back()->with('success', 'Konfirmasi kehadiran berhasil disimpan!');
    }
}
