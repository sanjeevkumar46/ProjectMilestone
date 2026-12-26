<?php

namespace App\Http\Controllers;

use App\Models\Milestone;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class MilestoneController extends Controller
{
    // Display all milestones with search and filters
    public function index(Request $request)
    {
        $query = Milestone::with(['project', 'user'])->latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $milestones = $query->get();

        return view('milestones.index', compact('milestones'));
    }

    // Show create milestone form
    public function create()
    {
        $projects = Project::all();

       $users = User::where('role', 'employee')->orderBy('name')->get();
        return view('milestones.create', compact('projects', 'users'));
    }

    // Store new milestone
    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:Pending,In Progress,Completed',
            'progress' => 'required|integer|min:0|max:100',
        ]);

        // Automatic progress tracking
        if ($data['status'] === 'Completed') {
            $data['progress'] = 100;
        } elseif ($data['status'] === 'Pending') {
            $data['progress'] = 0;
        } elseif ($data['progress'] == 100) {
            $data['status'] = 'Completed';
        } elseif ($data['progress'] == 0) {
            $data['status'] = 'Pending';
        }

        Milestone::create($data);

        return redirect()->route('milestones.index')
            ->with('success', 'Milestone created successfully!');
    }

    // Show edit milestone form
    public function edit(Milestone $milestone)
    {
        $projects = Project::all();

        $users = User::where('role', 'employee')
            ->orderBy('name')
            ->get();

        return view('milestones.edit', compact(
            'milestone',
            'projects',
            'users'
        ));
    }

    // Display single milestone
    public function show(Milestone $milestone)
    {
        $milestone->load(['project', 'user']);

        return view('milestones.show', compact('milestone'));
    }

    // Update milestone
    public function update(Request $request, Milestone $milestone)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:Pending,In Progress,Completed',
            'progress' => 'required|integer|min:0|max:100',
        ]);

        // Automatic progress tracking
        if ($data['status'] === 'Completed') {
            $data['progress'] = 100;
        } elseif ($data['status'] === 'Pending') {
            $data['progress'] = 0;
        } elseif ($data['progress'] == 100) {
            $data['status'] = 'Completed';
        } elseif ($data['progress'] == 0) {
            $data['status'] = 'Pending';
        }

        $milestone->update($data);

        return redirect()->route('milestones.index')
            ->with('success', 'Milestone updated successfully!');
    }

    // Delete milestone
    public function destroy(Milestone $milestone)
    {
        $milestone->delete();

        return redirect()->route('milestones.index')
            ->with('success', 'Milestone deleted successfully!');
    }
}