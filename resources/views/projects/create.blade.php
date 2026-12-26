@extends('layouts.app')

@section('title', 'Add Project | ProjectMilestone')

@section('content')

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <div class="brand">📊 ProjectMilestone</div>

            <small class="text-secondary px-3">MAIN MENU</small>

            <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
            <a href="{{ route('projects.index') }}" class="active">📁 Projects</a>
            <a href="{{ route('milestones.index') }}">🎯 Milestones</a>

            <hr>

            <small class="text-secondary px-3">QUICK ACTIONS</small>

            <a href="{{ route('projects.create') }}">＋ Add Project</a>
            <a href="{{ route('milestones.create') }}">＋ Add Milestone</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">

            <div class="mb-4">
                <h3 class="fw-bold">Create New Project</h3>
                <p class="text-muted">Add project details and define its timeline.</p>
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

            <!-- Project Form -->
            <div class="card form-card">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-1">Project Information</h5>
                    <p class="text-muted small mb-4">
                        Fields marked with * are required.
                    </p>

                    <form action="{{ route('projects.store') }}"
                          method="POST"
                          onsubmit="return disableSubmit(this)">

                        @csrf

                        <!-- Project Name -->
                        <div class="mb-3">
                            <label class="form-label">Project Name *</label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name') }}"
                                   placeholder="Enter project name"
                                   required>

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label">Project Description</label>

                            <textarea name="description"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Describe your project...">{{ old('description') }}</textarea>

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
                                <label class="form-label">End Date</label>

                                <input type="date"
                                       name="end_date"
                                       class="form-control"
                                       value="{{ old('end_date') }}">

                                @error('end_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label class="form-label">Project Status</label>

                            <select name="status" class="form-select">
                                <option value="Active"
                                    {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="Completed"
                                    {{ old('status') == 'Completed' ? 'selected' : '' }}>
                                    Completed
                                </option>

                                <option value="On Hold"
                                    {{ old('status') == 'On Hold' ? 'selected' : '' }}>
                                    On Hold
                                </option>
                            </select>

                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <hr>

                        <!-- Buttons -->
                        <button type="submit"
                                class="btn btn-primary px-4">
                            Save Project
                        </button>

                        <a href="{{ route('projects.index') }}"
                           class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>

                    </form>

                </div>
            </div>

            <!-- Footer -->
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