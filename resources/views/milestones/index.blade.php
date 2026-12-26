@extends('layouts.app')

@section('title', 'Milestones | Project Milestone Management')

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
        transition: 0.2s;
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

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">

            <div class="brand">
                📊 ProjectMilestone
            </div>

            <small class="text-uppercase text-secondary px-3">Main Menu</small>

            <a href="{{ route('dashboard') }}">
                🏠 Dashboard
            </a>

            <a href="{{ route('projects.index') }}">
                📁 Projects
            </a>

            <a href="{{ route('milestones.index') }}" class="active">
                🎯 Milestones
            </a>

            <hr class="border-secondary">

            <small class="text-uppercase text-secondary px-3">Quick Actions</small>

            <a href="{{ route('projects.create') }}">
                ➕ Add Project
            </a>

            <a href="{{ route('milestones.create') }}">
                ➕ Add Milestone
            </a>

        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

                <div>
                    <h3 class="fw-bold mb-1">Milestones</h3>
                    <p class="text-muted mb-0">
                        Manage your project milestones.
                    </p>
                </div>

                <div class="mt-3 mt-md-0">
                    <a href="{{ route('projects.create') }}" class="btn btn-outline-primary me-2">
                        + Project
                    </a>

                    <a href="{{ route('milestones.create') }}" class="btn btn-primary">
                        + Milestone
                    </a>
                </div>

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
                                <div class="text-muted">Total Milestones</div>
                                <div class="stat-number">{{ $milestones->count() }}</div>
                            </div>
                            <div class="stat-icon bg-primary-subtle text-primary">🎯</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted">Completed</div>
                                <div class="stat-number text-success">
                                    {{ $milestones->where('status', 'Completed')->count() }}
                                </div>
                            </div>
                            <div class="stat-icon bg-success-subtle text-success">✓</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted">In Progress</div>
                                <div class="stat-number text-primary">
                                    {{ $milestones->where('status', 'In Progress')->count() }}
                                </div>
                            </div>
                            <div class="stat-icon bg-primary-subtle text-primary">⟳</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted">Pending</div>
                                <div class="stat-number text-warning">
                                    {{ $milestones->where('status', 'Pending')->count() }}
                                </div>
                            </div>
                            <div class="stat-icon bg-warning-subtle text-warning">◷</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Milestone Management -->
            <div class="card content-card">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

                        <div>
                            <h5 class="fw-bold mb-1">Project Milestones</h5>
                            <p class="text-muted small mb-0">
                                Track and manage your project milestones.
                            </p>
                        </div>

                    </div>

                    <!-- Search and Filter -->
                    <form action="{{ route('milestones.index') }}" method="GET"
                          class="row g-2 mb-4">

                        <div class="col-md-5">
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Search milestones..."
                                   value="{{ request('search') }}">
                        </div>

                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">All Statuses</option>

                                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>
                                    In Progress
                                </option>

                                <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>
                                    Completed
                                </option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">
                                Search / Filter
                            </button>

                            <a href="{{ route('milestones.index') }}"
                               class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>

                    </form>

                    <!-- Milestone Table -->
                    <div class="table-responsive">

                        <table class="table table-hover">

                            <thead>
                                <tr>
                                    <th>PROJECT</th>
                                    <th>MILESTONE</th>
                                    <th>ASSIGNED EMPLOYEE</th>
                                    <th>DUE DATE</th>
                                    <th>RISK</th>
                                    <th>STATUS</th>
                                    <th>PROGRESS</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($milestones as $milestone)

                                    <tr>

                                        <!-- Project -->
                                        <td class="fw-semibold">
                                            {{ $milestone->project->name ?? 'N/A' }}
                                        </td>

                                        <!-- Milestone -->
                                        <td>
                                            {{ $milestone->title }}
                                        </td>

                                        <!-- Assigned Employee -->
                                        <td>
                                            @if($milestone->user)
                                                <span class="badge bg-info-subtle text-dark">
                                                    👤 {{ $milestone->user->name }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    Unassigned
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Due Date -->
                                        <td>
                                            {{ $milestone->due_date }}
                                        </td>

                                        <!-- Risk -->
                                        <td>

                                            @if($milestone->status == 'Completed')

                                                <span class="badge bg-success">Completed</span>

                                            @elseif($milestone->due_date < now()->toDateString())

                                                <span class="badge bg-danger">Overdue</span>

                                            @elseif($milestone->due_date <= now()->addDays(3)->toDateString())

                                                <span class="badge bg-warning text-dark">At Risk</span>

                                            @else

                                                <span class="badge bg-success">On Track</span>

                                            @endif

                                        </td>

                                        <!-- Status -->
                                        <td>

                                            @if($milestone->status == 'Completed')

                                                <span class="badge bg-success">Completed</span>

                                            @elseif($milestone->status == 'In Progress')

                                                <span class="badge bg-primary">In Progress</span>

                                            @else

                                                <span class="badge bg-secondary">Pending</span>

                                            @endif

                                        </td>

                                        <!-- Progress -->
                                        <td style="min-width: 140px;">

                                            <div class="d-flex align-items-center gap-2">

                                                <div class="progress flex-grow-1">

                                                    <div class="progress-bar
                                                        @if($milestone->progress == 100)
                                                            bg-success
                                                        @elseif($milestone->progress >= 50)
                                                            bg-info
                                                        @elseif($milestone->progress > 0)
                                                            bg-warning
                                                        @else
                                                            bg-secondary
                                                        @endif"
                                                        role="progressbar"
                                                        style="width: {{ $milestone->progress }}%;"
                                                        aria-valuenow="{{ $milestone->progress }}"
                                                        aria-valuemin="0"
                                                        aria-valuemax="100">
                                                    </div>

                                                </div>

                                                <small class="fw-semibold">
                                                    {{ $milestone->progress }}%
                                                </small>

                                            </div>

                                        </td>

                                        <!-- Actions -->
                                        <td style="min-width: 130px;">

                                            <a href="{{ route('milestones.edit', $milestone) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                Edit
                                            </a>

                                            <form action="{{ route('milestones.destroy', $milestone) }}"
                                                  method="POST"
                                                  class="d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Are you sure you want to delete this milestone?')">
                                                    Delete
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center py-5">

                                            <h6 class="text-muted">
                                                No milestones found.
                                            </h6>

                                            <a href="{{ route('milestones.create') }}"
                                               class="btn btn-primary btn-sm mt-2">
                                                Add Your First Milestone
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