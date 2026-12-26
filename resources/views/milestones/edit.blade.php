@extends('layouts.app')

@section('title', 'Edit Milestone | ProjectMilestone')

@section('content')

<style>
    body {
        background: #f4f6fb;
        font-family: Arial, sans-serif;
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
        transition: 0.2s;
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
        border-radius: 14px;
        max-width: 1000px;
        box-shadow: 0 3px 15px rgba(0,0,0,.05);
    }

    .form-label {
        font-weight: 600;
        color: #344054;
    }

    .form-control,
    .form-select {
        padding: 11px;
        border-radius: 7px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #3156a3;
        box-shadow: 0 0 0 0.2rem rgba(49,86,163,.12);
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

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">

            <div class="brand">📊 ProjectMilestone</div>

            <small class="text-secondary px-3">MAIN MENU</small>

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

            <small class="text-secondary px-3">QUICK ACTIONS</small>

            <a href="{{ route('projects.create') }}">
                ＋ Add Project
            </a>

            <a href="{{ route('milestones.create') }}">
                ＋ Add Milestone
            </a>

        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 main-content">

            <div class="mb-4">
                <h3 class="fw-bold">Edit Milestone</h3>

                <p class="text-muted">
                    Update milestone details, timeline and progress.
                </p>
            </div>

            <!-- VALIDATION ERRORS -->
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

            <!-- EDIT FORM -->
            <div class="card form-card">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-1">
                        Milestone Information
                    </h5>

                    <p class="text-muted small mb-4">
                        Update the information for this milestone.
                    </p>

                    <form action="{{ route('milestones.update', $milestone) }}"
                          method="POST"
                          onsubmit="return disableSubmit(this)">

                        @csrf
                        @method('PUT')

                        <!-- PROJECT -->
                        <div class="mb-3">

                            <label class="form-label">Project *</label>

                            <select name="project_id" class="form-select" required>

                                <option value="">Choose a project</option>

                                @foreach($projects as $project)

                                    <option value="{{ $project->id }}"
                                        {{ old('project_id', $milestone->project_id) == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>

                                @endforeach

                            </select>

                            @error('project_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <!-- ASSIGN EMPLOYEE -->
                        <div class="mb-3">

                            <label class="form-label">Assign Employee</label>

                            <select name="user_id" class="form-select">

                                <option value="">Unassigned</option>

                                @foreach($users as $user)

                                    <option value="{{ $user->id }}"
                                        {{ old('user_id', $milestone->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>

                                @endforeach

                            </select>

                            @error('user_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <!-- MILESTONE TITLE -->
                        <div class="mb-3">

                            <label class="form-label">Milestone Title *</label>

                            <input type="text"
                                   name="title"
                                   class="form-control"
                                   value="{{ old('title', $milestone->title) }}"
                                   placeholder="Enter milestone title"
                                   required>

                            @error('title')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <!-- DESCRIPTION -->
                        <div class="mb-3">

                            <label class="form-label">Description</label>

                            <textarea name="description"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Describe this milestone...">{{ old('description', $milestone->description) }}</textarea>

                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <!-- DATES -->
                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Start Date *</label>

                                <input type="date"
                                       name="start_date"
                                       class="form-control"
                                       value="{{ old('start_date', $milestone->start_date) }}"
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
                                       value="{{ old('due_date', $milestone->due_date) }}"
                                       required>

                                @error('due_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                        </div>

                        <!-- STATUS AND PROGRESS -->
                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Status *</label>

                                <select name="status" class="form-select" required>

                                    <option value="Pending"
                                        {{ old('status', $milestone->status) == 'Pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="In Progress"
                                        {{ old('status', $milestone->status) == 'In Progress' ? 'selected' : '' }}>
                                        In Progress
                                    </option>

                                    <option value="Completed"
                                        {{ old('status', $milestone->status) == 'Completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>

                                </select>

                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Progress (%) *</label>

                                <input type="number"
                                       name="progress"
                                       class="form-control"
                                       value="{{ old('progress', $milestone->progress) }}"
                                       min="0"
                                       max="100"
                                       required>

                                @error('progress')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                        </div>

                        <hr class="my-4">

                        <!-- BUTTONS -->
                        <button type="submit" class="btn btn-primary px-4">
                            Update Milestone
                        </button>

                        <a href="{{ route('milestones.index') }}"
                           class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>

                    </form>

                </div>

            </div>

            <div class="text-center text-muted small mt-4">
                ProjectMilestone | Project Milestone Management System
            </div>

        </div>

    </div>
</div>

<script>
    const statusField = document.querySelector('select[name="status"]');
    const progressField = document.querySelector('input[name="progress"]');

    // Update progress according to selected status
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

    // Automatically update when status changes
    statusField.addEventListener('change', updateProgress);

    // Automatically update status when progress changes
    progressField.addEventListener('input', function () {

        const progress = Number(progressField.value);

        if (progress >= 100) {
            statusField.value = 'Completed';
            updateProgress();
        }
        else if (progress <= 0) {
            statusField.value = 'Pending';
            updateProgress();
        }
    });

    // Set initial field state
    updateProgress();

    // Prevent double form submission
    function disableSubmit(form) {

        if (form.dataset.submitted === 'true') {
            return false;
        }

        form.dataset.submitted = 'true';

        const button = form.querySelector('button[type="submit"]');

        button.disabled = true;
        button.innerText = 'Updating...';

        return true;
    }
</script>

@endsection