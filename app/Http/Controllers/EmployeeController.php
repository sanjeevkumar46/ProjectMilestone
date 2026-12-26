<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Milestone;

class EmployeeController extends Controller
{
    public function index()
    {
        $milestones = Milestone::with('project')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $totalMilestones = $milestones->count();

        $completedMilestones = $milestones->where('status', 'Completed')->count();

        $pendingMilestones = $milestones->where('status', 'Pending')->count();

        return view('employee.dashboard', compact(
            'milestones',
            'totalMilestones',
            'completedMilestones',
            'pendingMilestones'
        ));
    }
    // Update assigned milestone progress
public function updateProgress(Request $request, Milestone $milestone)
{
    // Ensure employee can update only their own milestone
    if ((int) $milestone->user_id !== (int) Auth::id()) {
        abort(403, 'Unauthorized action.');
    }

    $data = $request->validate([
        'progress' => 'required|integer|min:0|max:100',
    ]);

    $progress = (int) $data['progress'];

    // Automatically update status
    if ($progress == 100) {
        $status = 'Completed';
    } elseif ($progress == 0) {
        $status = 'Pending';
    } else {
        $status = 'In Progress';
    }

    $milestone->update([
        'progress' => $progress,
        'status' => $status,
    ]);

    return back()->with('success', 'Milestone progress updated successfully!');
}
}