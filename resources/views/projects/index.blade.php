@extends('layouts.app')

@section('title', 'Projects | ProjectMilestone')

@section('content')

<style>
    body {
        background: #f4f6fb;
        font-family: Arial, sans-serif;
    }

    .sidebar {
        min-height: 100vh;
        background: #17243a;
        color: white;
        padding: 25px 15px;
    }

    .brand {
        font-size: 19px;
        font-weight: 700;
        padding: 10px;
        margin-bottom: 35px;
    }

    .sidebar a {
        display: block;
        color: #b9c5d8;
        text-decoration: none;
        padding: 13px 15px;
        border-radius: 8px;
        margin-bottom: 8px;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: #3156a3;
        color: white;
    }

    .main-content {
        padding: 30px;
    }

    .stat-card {
        border: none;
        border-radius: 12px;
        padding: 22px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        height: 100%;
    }

    .stat-number {
        font-size: 30px;
        font-weight: 700;
        margin-top: 12px;
    }

    .stat-icon {
        font-size: 25px;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }

    .content-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.04);
    }

    .table th {
        background: #f1f4f9;
        color: #526078;
        font-size: 13px;
        padding: 15px;
        white-space: nowrap;
    }

    .table td {
        padding: 16px 15px;
        vertical-align: middle;
    }

    .progress {
        height: 9px;
        border-radius: 10px;
        min-width: 90px;
    }

    .progress-bar {
        border-radius: 10px;
    }

    @media (max-width: 767px) {
        .sidebar {
            min-height: auto;
        }

        .main-content {
            padding: 18px;
        }
    }
</style>

@php
    $totalProjects = $projects->count();
    $activeProjects = $projects->where('status', 'Active')->count();
    $completedProjects = $projects->where('status', 'Completed')->count();
    $onHoldProjects = $projects->where('status', 'On Hold')->count();
@endphp

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">

            <div class="brand">📊 ProjectMilestone</div>

            <small class="text-uppercase text-secondary px-3">Main Menu</small>

            <a href="{{ route('dashboard') }}">🏠 Dashboard</a>

            <a href="{{ route('projects.index') }}" class="active">
                📁 Projects
            </a>

            <a href="{{ route('milestones.index') }}">
                🎯 Milestones
            </a>

            <hr class="border-secondary">

            <small class="text-uppercase text-secondary px-3">Quick Actions</small>

            <a href="{{ route('projects.create') }}">➕ Add Project</a>

            <a href="{{ route('milestones.create') }}">➕ Add Milestone</a>

        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

                <div>
                    <h3 class="fw-bold mb-1">Project Management</h3>
                    <p class="text-muted mb-0">
                        Organize, monitor and manage your projects.
                    </p>
                </div>

                <a href="{{ route('projects.create') }}" class="btn btn-primary mt-3 mt-md-0">
                    + Add New Project
                </a>

            </div>

            <!-- Success Message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Error Message -->
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

            <!-- Statistics -->
            <div class="row g-3 mb-4">

                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted">Total Projects</div>
                                <div class="stat-number">{{ $totalProjects }}</div>
                            </div>
                            <div class="stat-icon bg-primary-subtle text-primary">📁</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted">Active Projects</div>
                                <div class="stat-number text-primary">{{ $activeProjects }}</div>
                            </div>
                            <div class="stat-icon bg-primary-subtle text-primary">⟳</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted">Completed</div>
                                <div class="stat-number text-success">{{ $completedProjects }}</div>
                            </div>
                            <div class="stat-icon bg-success-subtle text-success">✓</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted">On Hold</div>
                                <div class="stat-number text-warning">{{ $onHoldProjects }}</div>
                            </div>
                            <div class="stat-icon bg-warning-subtle text-warning">◷</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Project List -->
            <div class="card content-card">

                <div class="card-body p-4">

                    <div class="mb-4">
                        <h5 class="fw-bold mb-1">All Projects</h5>
                        <p class="text-muted small mb-0">
                            View and track the progress of your projects.
                        </p>
                    </div>

                    <!-- Search and Filter -->
                    <form action="{{ route('projects.index') }}" method="GET"
                          class="row g-2 mb-4">

                        <div class="col-md-5">
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Search project name..."
                                   value="{{ request('search') }}">
                        </div>

                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">All Statuses</option>

                                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>
                                    Completed
                                </option>

                                <option value="On Hold" {{ request('status') == 'On Hold' ? 'selected' : '' }}>
                                    On Hold
                                </option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">
                                Search / Filter
                            </button>

                            <a href="{{ route('projects.index') }}"
                               class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>

                    </form>

                    <!-- Projects Table -->
                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>PROJECT NAME</th>
                                    <th>START DATE</th>
                                    <th>END DATE</th>
                                    <th>STATUS</th>
                                    <th>PROGRESS</th>
                                    <th>DEADLINE RISK</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($projects as $project)

                                    @php
                                        $total = $project->milestones->count();

                                        $progress = $project->progress;
                                        $today = \Carbon\Carbon::today();

                                        if ($project->status == 'Completed') {
                                            $risk = 'Completed';
                                            $riskClass = 'bg-success';
                                        } elseif ($project->end_date && \Carbon\Carbon::parse($project->end_date)->lt($today)) {
                                            $risk = 'Overdue';
                                            $riskClass = 'bg-danger';
                                        } elseif ($project->end_date && \Carbon\Carbon::parse($project->end_date)->diffInDays($today) <= 3 && \Carbon\Carbon::parse($project->end_date)->gte($today)) {
                                            $risk = 'At Risk';
                                            $riskClass = 'bg-warning text-dark';
                                        } else {
                                            $risk = 'On Track';
                                            $riskClass = 'bg-success';
                                        }
                                    @endphp

                                    <tr>

                                        <td class="fw-semibold">
                                            {{ $project->name }}
                                        </td>

                                        <td>{{ $project->start_date }}</td>

                                        <td>{{ $project->end_date ?? 'N/A' }}</td>

                                        <!-- Project Status -->
                                        <td>
                                            @if($project->status == 'Active')
                                                <span class="badge bg-primary">Active</span>
                                            @elseif($project->status == 'Completed')
                                                <span class="badge bg-success">Completed</span>
                                            @else
                                                <span class="badge bg-warning text-dark">{{ $project->status }}</span>
                                            @endif
                                        </td>

                                        <!-- Progress -->
                                        <td style="min-width: 140px;">

                                            <div class="d-flex align-items-center gap-2">

                                                <div class="progress flex-grow-1">

                                                    <div class="progress-bar
                                                        @if($progress == 100)
                                                            bg-success
                                                        @elseif($progress >= 50)
                                                            bg-info
                                                        @elseif($progress > 0)
                                                            bg-warning
                                                        @else
                                                            bg-secondary
                                                        @endif"
                                                        role="progressbar"
                                                        style="width: {{ $progress }}%;">
                                                    </div>

                                                </div>

                                                <small class="fw-semibold">{{ $progress }}%</small>

                                            </div>

                                        </td>

                                        <!-- Deadline Risk -->
                                        <td>
                                            <span class="badge {{ $riskClass }}">
                                                {{ $risk }}
                                            </span>
                                        </td>

                                        <!-- Actions -->
                                        <td style="min-width: 170px;">

                                            <a href="{{ route('projects.show', $project) }}"
                                               class="btn btn-sm btn-outline-info">
                                                View
                                            </a>

                                            <a href="{{ route('projects.edit', $project) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                Edit
                                            </a>

                                            <form action="{{ route('projects.destroy', $project) }}"
                                                  method="POST"
                                                  class="d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Are you sure you want to delete this project?')">
                                                    Delete
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center py-5">

                                            <h6 class="text-muted">No projects found.</h6>

                                            <a href="{{ route('projects.create') }}"
                                               class="btn btn-primary btn-sm mt-2">
                                                Add Your First Project
                                            </a>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <div class="text-center text-muted small mt-4">
                Project Milestone Management System
            </div>

        </div>

    </div>
</div>

@endsection