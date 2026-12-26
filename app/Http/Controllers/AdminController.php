<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\Milestone;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();

        $totalAdmins = User::where('role', 'admin')->count();

        $totalEmployees = User::where('role', 'user')->count();

        $totalProjects = Project::count();

        $totalMilestones = Milestone::count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalEmployees',
            'totalProjects',
            'totalMilestones'
        ));
    }
}