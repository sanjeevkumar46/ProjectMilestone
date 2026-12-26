<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard | ProjectMilestone</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #17243a;
            position: fixed;
            padding: 25px 18px;
            color: white;
        }

        .sidebar h4 {
            margin-bottom: 35px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #263b59;
            color: white;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .stat-card h2 {
            font-weight: bold;
        }

        .content-card {
            border: none;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h4>ProjectMilestone</h4>

    <a href="{{ route('employee.dashboard') }}" class="active">
        Dashboard
    </a>

    <a href="#milestones">
        My Milestones
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100 mt-3">
            Logout
        </button>
    </form>
</div>

<div class="main">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Employee Dashboard</h2>
            <p class="text-muted mb-0">
                Welcome, {{ Auth::user()->name }}!
            </p>
        </div>
        <span class="badge bg-primary p-2">Employee</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Please enter valid progress.
        </div>
    @endif

    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card stat-card">
                <p class="text-muted mb-1">Total Milestones</p>
                <h2>{{ $totalMilestones }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card">
                <p class="text-muted mb-1">Completed</p>
                <h2 class="text-success">{{ $completedMilestones }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card">
                <p class="text-muted mb-1">Pending</p>
                <h2 class="text-warning">{{ $pendingMilestones }}</h2>
            </div>
        </div>

    </div>

    <div class="card content-card" id="milestones">

        <h4 class="mb-3">My Assigned Milestones</h4>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Project</th>
                        <th>Start Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th>Update Progress</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($milestones as $milestone)

                        <tr>
                            <td>{{ $milestone->title }}</td>

                            <td>
                                {{ $milestone->project->name ?? 'N/A' }}
                            </td>

                            <td>{{ $milestone->start_date }}</td>

                            <td>{{ $milestone->due_date }}</td>

                            <td>
                                <span class="badge
                                    {{ $milestone->status == 'Completed' ? 'bg-success' :
                                    ($milestone->status == 'In Progress' ? 'bg-primary' : 'bg-secondary') }}">
                                    {{ $milestone->status }}
                                </span>
                            </td>

                            <td style="min-width: 120px;">
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar"
                                         style="width: {{ $milestone->progress }}%">
                                    </div>
                                </div>
                                <small>{{ $milestone->progress }}%</small>
                            </td>

                            <td style="min-width: 180px;">

                                <form action="{{ route('employee.milestones.progress', $milestone->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <div class="input-group input-group-sm">

                                        <input type="number"
                                               name="progress"
                                               class="form-control"
                                               min="0"
                                               max="100"
                                               value="{{ $milestone->progress }}"
                                               required>

                                        <button type="submit"
                                                class="btn btn-primary">
                                            Update
                                        </button>

                                    </div>

                                </form>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No milestones assigned to you yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>