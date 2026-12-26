<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Milestone;

class DashboardController extends Controller
{
    public function index()
    {
        // Project statistics
        $totalProjects = Project::count();

        // Milestone statistics
        $totalMilestones = Milestone::count();

        $completedMilestones = Milestone::where('status', 'Completed')->count();

        $inProgressMilestones = Milestone::where('status', 'In Progress')->count();

        $pendingMilestones = Milestone::where('status', 'Pending')->count();

        // Overall progress
        $overallProgress = round(Milestone::avg('progress') ?? 0);

        // Upcoming milestones
        $upcomingMilestones = Milestone::with('project')
            ->where('status', '!=', 'Completed')
            ->whereDate('due_date', '>=', now()->toDateString())
            ->orderBy('due_date')
            ->take(5)
            ->get();

            // Overdue milestones
        $overdueMilestones = Milestone::with('project')
            ->where('status', '!=', 'Completed')
            ->whereDate('due_date', '<', now()->toDateString())
            ->orderBy('due_date')
            ->get();

        $overdueCount = $overdueMilestones->count();

        return view('dashboard', compact(
            'totalProjects',
            'totalMilestones',
            'completedMilestones',
            'inProgressMilestones',
            'pendingMilestones',
            'overallProgress',
            'upcomingMilestones',
            'overdueMilestones',
            'overdueCount'
        ));
    }
}