@extends('layouts.app')

@section('title', 'Add Milestone | ProjectMilestone')

@section('content')

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <div class="brand">📊 ProjectMilestone</div>

            <small class="text-secondary px-3">MAIN MENU</small>

            <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
            <a href="{{ route('projects.index') }}">📁 Projects</a>
            <a href="{{ route('milestones.index') }}" class="active">🎯 Milestones</a>

            <hr>

            <small class="text-secondary px-3">QUICK ACTIONS</small>

            <a href="{{ route('projects.create') }}">＋ Add Project</a>
            <a href="{{ route('milestones.create') }}">＋ Add Milestone</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">

            <div class="mb-4">
                <h3 class="fw-bold">Create New Milestone</h3>
                <p class="text-muted">Add a milestone and track project progress.</p>
            </div>

            <!-- Validation Errors -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Milestone Form -->
            <div class="card form-card">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-1">Milestone Information</h5>
                    <p class="text-muted small mb-4">
                        Fields marked with * are required.
                    </p>

                    <form action="{{ route('milestones.store') }}"
                          method="POST"
                          onsubmit="return disableSubmit(this)">

                        @csrf

                        <!-- Project -->
                        <div class="mb-3">
                            <label class="form-label">Select Project *</label>

                            <select name="project_id" class="form-select" required>
                                <option value="">Choose a project</option>

                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}"
                                        {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('project_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Assign Employee -->
                        <div class="mb-3">
                            <label class="form-label">Assign Employee</label>

                            <select name="user_id" class="form-select">
                                <option value="">Unassigned</option>

                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('user_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Title -->
                        <div class="mb-3">
                            <label class="form-label">Milestone Title *</label>

                            <input type="text"
                                   name="title"
                                   class="form-control"
                                   value="{{ old('title') }}"
                                   placeholder="Enter milestone title"
                                   required>

                            @error('title')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label">Description</label>

                            <textarea name="description"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Describe this milestone...">{{ old('description') }}</textarea>

                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Dates -->
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Start Date *</label>

                                <input type="date"
                                       name="start_date"
                                       class="form-control"
                                       value="{{ old('start_date') }}"
                                       required>

                                @error('start_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Due Date *</label>

                                <input type="date"
                                       name="due_date"
                                       class="form-control"
                                       value="{{ old('due_date') }}"
                                       required>

                                @error('due_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <!-- Status and Progress -->
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>

                                <select name="status" class="form-select">

                                    <option value="Pending"
                                        {{ old('status', 'Pending') == 'Pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="In Progress"
                                        {{ old('status') == 'In Progress' ? 'selected' : '' }}>
                                        In Progress
                                    </option>

                                    <option value="Completed"
                                        {{ old('status') == 'Completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>

                                </select>

                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Progress (%)</label>

                                <input type="number"
                                       name="progress"
                                       class="form-control"
                                       value="{{ old('progress', 0) }}"
                                       min="0"
                                       max="100"
                                       required>

                                @error('progress')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <hr class="my-4">

                        <!-- Buttons -->
                        <button type="submit" class="btn btn-primary px-4">
                            Save Milestone
                        </button>

                        <a href="{{ route('milestones.index') }}"
                           class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>

                    </form>

                </div>
            </div>

            <div class="text-center text-muted small mt-4">
                Project Milestone Management System
            </div>

        </div>
    </div>
</div>

<style>
    body {
        background: #f4f6fb;
    }

    .sidebar {
        min-height: 100vh;
        background: #17243a;
        padding: 25px 15px;
    }

    .brand {
        color: white;
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 35px;
        padding: 10px;
    }

    .sidebar a {
        display: block;
        color: #b9c5d8;
        text-decoration: none;
        padding: 13px;
        border-radius: 8px;
        margin: 8px 0;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: #3156a3;
        color: white;
    }

    .main-content {
        padding: 35px;
    }

    .form-card {
        border: none;
        border-radius: 12px;
        max-width: 1000px;
        box-shadow: 0 3px 15px rgba(0,0,0,.05);
    }

    .form-label {
        font-weight: 600;
    }

    .form-control,
    .form-select {
        padding: 11px;
    }

    @media(max-width: 767px) {
        .sidebar {
            min-height: auto;
        }

        .main-content {
            padding: 20px;
        }
    }
</style>

<!-- Prevent Double Form Submission -->
<script>
    // Automatic Status and Progress Tracking
    const statusField = document.querySelector('select[name="status"]');
    const progressField = document.querySelector('input[name="progress"]');

    function updateProgress() {
        const status = statusField.value;

        if (status === 'Pending') {
            progressField.value = 0;
            progressField.readOnly = true;
        }
        else if (status === 'Completed') {
            progressField.value = 100;
            progressField.readOnly = true;
        }
        else if (status === 'In Progress') {
            progressField.readOnly = false;

            if (progressField.value == 0 || progressField.value == 100) {
                progressField.value = 1;
            }
        }
    }

    statusField.addEventListener('change', updateProgress);

    updateProgress();

    // Prevent Double Form Submission
    function disableSubmit(form) {

        if (form.dataset.submitted === 'true') {
            return false;
        }

        form.dataset.submitted = 'true';

        const button = form.querySelector('button[type="submit"]');

        button.disabled = true;
        button.innerText = 'Saving...';

        return true;
    }
</script>

@endsection