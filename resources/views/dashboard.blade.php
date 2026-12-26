@extends('layouts.app')

@section('title', 'Dashboard | ProjectMilestone')

@section('content')

<style>
    body {
        background: #f4f6fb;
        font-family: Arial, sans-serif;
        color: #243047;
    }

    /* SIDEBAR */
    .sidebar {
        min-height: 100vh;
        background: #17243a;
        color: white;
        padding: 25px 15px;
    }

    .brand {
        font-size: 21px;
        font-weight: 700;
        padding: 10px;
        margin-bottom: 35px;
    }

    .sidebar small {
        letter-spacing: 1px;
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

    /* MAIN CONTENT */
    .main-content {
        padding: 30px;
    }

    .page-title {
        font-size: 27px;
        font-weight: 700;
        color: #1d2939;
    }

    /* STATISTICS CARDS */
    .stat-card {
        background: white;
        border: none;
        border-radius: 14px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        transition: 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px rgba(0,0,0,0.08);
    }

    .stat-label {
        color: #667085;
        font-size: 14px;
        font-weight: 500;
    }

    .stat-number {
        font-size: 29px;
        font-weight: 700;
        margin-top: 10px;
        color: #1d2939;
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 22px;
        flex-shrink: 0;
    }

    /* CONTENT CARDS */
    .content-card {
        background: white;
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #1d2939;
    }

    .section-subtitle {
        font-size: 13px;
        color: #667085;
    }

    /* PROGRESS */
    .progress {
        height: 11px;
        background: #e9edf3;
        border-radius: 20px;
    }

    .progress-bar {
        border-radius: 20px;
    }

    /* TABLE */
    .table {
        margin-bottom: 0;
    }

    .table th {
        background: #f1f4f9;
        color: #526078;
        font-size: 12px;
        font-weight: 700;
        padding: 15px;
        white-space: nowrap;
        border-bottom: none;
    }

    .table td {
        padding: 16px 15px;
        vertical-align: middle;
        font-size: 14px;
        color: #344054;
    }

    .table tbody tr:hover {
        background: #f9fafc;
    }

    .deadline-date {
        font-weight: 600;
    }

    .footer-text {
        color: #98a2b3;
        font-size: 12px;
    }

    /* RESPONSIVE */
    @media(max-width: 767px) {

        .sidebar {
            min-height: auto;
        }

        .main-content {
            padding: 18px;
        }

        .page-title {
            font-size: 23px;
        }
    }
</style>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">

            <div class="brand">
                📊 ProjectMilestone
            </div>

            <small class="text-uppercase text-secondary px-3">
                MAIN MENU
            </small>

            <a href="{{ route('dashboard') }}" class="active">
                🏠 Dashboard
            </a>

            <a href="{{ route('projects.index') }}">
                📁 Projects
            </a>

            <a href="{{ route('milestones.index') }}">
                🎯 Milestones
            </a>

            <hr class="border-secondary">

            <small class="text-uppercase text-secondary px-3">
                QUICK ACTIONS
            </small>

            <a href="{{ route('projects.create') }}">
                ➕ Add Project
            </a>

            <a href="{{ route('milestones.create') }}">
                ➕ Add Milestone
            </a>

            <a href="{{ route('reports.projects.pdf') }}"
               class="btn btn-danger">
               📄 Export PDF
            </a>

        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 main-content">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

                <div>
                    <h2 class="page-title mb-1">
                        Dashboard Overview
                    </h2>

                    <p class="text-muted mb-0">
                        Monitor your projects and track progress.
                    </p>
                </div>

                <div class="mt-3">

                    <a href="{{ route('projects.create') }}"
                       class="btn btn-outline-primary me-2">
                        + Add Project
                    </a>

                    <a href="{{ route('milestones.create') }}"
                       class="btn btn-primary">
                        + Add Milestone
                    </a>

                </div>

            </div>

            <!-- STATISTICS -->
            <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4">

                <!-- TOTAL PROJECTS -->
                <div class="col">
                    <div class="card stat-card">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <div class="stat-label">Total Projects</div>
                                <div class="stat-number">{{ $totalProjects }}</div>
                            </div>

                            <div class="stat-icon bg-primary-subtle text-primary">
                                📁
                            </div>

                        </div>

                        <small class="text-muted mt-3">
                            All registered projects
                        </small>

                    </div>
                </div>

                <!-- TOTAL MILESTONES -->
                <div class="col">
                    <div class="card stat-card">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <div class="stat-label">Total Milestones</div>
                                <div class="stat-number">{{ $totalMilestones }}</div>
                            </div>

                            <div class="stat-icon bg-info-subtle text-info">
                                🎯
                            </div>

                        </div>

                        <small class="text-muted mt-3">
                            Total project activities
                        </small>

                    </div>
                </div>

                <!-- COMPLETED -->
                <div class="col">
                    <div class="card stat-card">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <div class="stat-label">Completed</div>
                                <div class="stat-number text-success">
                                    {{ $completedMilestones }}
                                </div>
                            </div>

                            <div class="stat-icon bg-success-subtle text-success">
                                ✓
                            </div>

                        </div>

                        <small class="text-muted mt-3">
                            Successfully completed
                        </small>

                    </div>
                </div>

                <!-- IN PROGRESS -->
                <div class="col">
                    <div class="card stat-card">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <div class="stat-label">In Progress</div>
                                <div class="stat-number text-primary">
                                    {{ $inProgressMilestones }}
                                </div>
                            </div>

                            <div class="stat-icon bg-primary-subtle text-primary">
                                ⟳
                            </div>

                        </div>

                        <small class="text-muted mt-3">
                            Currently active
                        </small>

                    </div>
                </div>

                <!-- PENDING -->
                <div class="col">
                    <div class="card stat-card">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <div class="stat-label">Pending</div>
                                <div class="stat-number text-warning">
                                    {{ $pendingMilestones }}
                                </div>
                            </div>

                            <div class="stat-icon bg-warning-subtle text-warning">
                                ◷
                            </div>

                        </div>

                        <small class="text-muted mt-3">
                            Waiting to start
                        </small>

                    </div>
                </div>

            </div>

            <!-- OVERALL PROGRESS -->
            <div class="card content-card mb-4">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>
                            <h5 class="section-title mb-1">
                                Overall Project Progress
                            </h5>

                            <p class="section-subtitle mb-0">
                                Average completion across all milestones.
                            </p>
                        </div>

                        <h4 class="fw-bold text-success mb-0">
                            {{ $overallProgress }}%
                        </h4>

                    </div>

                    <div class="progress">

                        <div class="progress-bar bg-success"
                             role="progressbar"
                             style="width: {{ $overallProgress }}%;"
                             aria-valuenow="{{ $overallProgress }}"
                             aria-valuemin="0"
                             aria-valuemax="100">
                        </div>

                    </div>

                </div>

            </div>

            <!-- OVERDUE MILESTONES -->
<div class="card content-card mb-4">

    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h5 class="section-title mb-1">
                    ⚠️ Overdue Milestones
                </h5>

                <p class="section-subtitle mb-0">
                    Milestones that have passed their due date.
                </p>
            </div>

            <span class="badge bg-danger fs-6">
                {{ $overdueCount }} Overdue
            </span>

        </div>

        @if($overdueCount > 0)

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>PROJECT</th>
                            <th>MILESTONE</th>
                            <th>DUE DATE</th>
                            <th>STATUS</th>
                            <th>PROGRESS</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($overdueMilestones as $milestone)

                            <tr>

                                <td class="fw-semibold">
                                    {{ $milestone->project->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $milestone->title }}
                                </td>

                                <td class="text-danger fw-semibold">
                                    {{ \Carbon\Carbon::parse($milestone->due_date)->format('d M Y') }}
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        Overdue
                                    </span>
                                </td>

                                <td>
                                    {{ $milestone->progress }}%
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="alert alert-success mb-0">
                ✓ Great! There are no overdue milestones.
            </div>

        @endif

    </div>

</div>

            <!-- UPCOMING DEADLINES -->
            <div class="card content-card">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

                        <div>
                            <h5 class="section-title mb-1">
                                Upcoming Deadlines
                            </h5>

                            <p class="section-subtitle mb-0">
                                Keep track of your upcoming project activities.
                            </p>
                        </div>

                        <a href="{{ route('milestones.index') }}"
                           class="btn btn-sm btn-outline-primary mt-2">
                            View All →
                        </a>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-hover">

                            <thead>
                                <tr>
                                    <th>PROJECT</th>
                                    <th>MILESTONE</th>
                                    <th>DUE DATE</th>
                                    <th>STATUS</th>
                                    <th>PROGRESS</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($upcomingMilestones as $milestone)

                                    <tr>

                                        <td class="fw-semibold">
                                            {{ $milestone->project->name ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $milestone->title }}
                                        </td>

                                        <td class="deadline-date">
                                            {{ \Carbon\Carbon::parse($milestone->due_date)->format('d M Y') }}
                                        </td>

                                        <td>

                                            @if($milestone->status == 'Completed')

                                                <span class="badge bg-success">
                                                    Completed
                                                </span>

                                            @elseif($milestone->status == 'In Progress')

                                                <span class="badge bg-primary">
                                                    In Progress
                                                </span>

                                            @else

                                                <span class="badge bg-secondary">
                                                    Pending
                                                </span>

                                            @endif

                                        </td>

                                        <td style="min-width: 120px;">

                                            <div class="d-flex align-items-center gap-2">

                                                <div class="progress flex-grow-1">

                                                    <div class="progress-bar bg-primary"
                                                         style="width: {{ $milestone->progress }}%;">
                                                    </div>

                                                </div>

                                                <small class="fw-semibold">
                                                    {{ $milestone->progress }}%
                                                </small>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center py-5">

                                            <div class="mb-2" style="font-size: 30px;">
                                                📅
                                            </div>

                                            <h6 class="text-muted">
                                                No upcoming deadlines
                                            </h6>

                                            <small class="text-muted">
                                                Your upcoming milestones will appear here.
                                            </small>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <!-- FOOTER -->
            <div class="text-center mt-4 footer-text">
                ProjectMilestone | Project Milestone Management System
            </div>

        </div>

    </div>
</div>

@endsection