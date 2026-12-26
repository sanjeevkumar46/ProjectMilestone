<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | ProjectMilestone</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #17243a;
            padding: 25px 15px;
            color: white;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #b9c5d8;
            text-decoration: none;
            padding: 13px;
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
            font-size: 32px;
            font-weight: bold;
            margin-top: 12px;
        }

        .admin-badge {
            background: #e7efff;
            color: #3156a3;
            padding: 8px 15px;
            border-radius: 20px;
        }

        @media(max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">

            <div class="brand">📊 ProjectMilestone</div>

            <small class="text-uppercase text-secondary">Admin Panel</small>

            <a href="{{ route('admin.dashboard') }}" class="active">
                🏠 Dashboard
            </a>

            <a href="{{ route('admin.users.index') }}">
                👥 Manage Users
            </a>

            <a href="{{ route('projects.index') }}">
                📁 Projects
            </a>

            <a href="{{ route('milestones.index') }}">
                🎯 Milestones
            </a>

            <a href="{{ route('reports.projects.pdf') }}" target="_blank">
                📄 PDF Report
            </a>

            <hr class="border-secondary">

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">
                    Logout
                </button>
            </form>

        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

                <div>
                    <h3 class="fw-bold">Admin Dashboard</h3>
                    <p class="text-muted">
                        Manage your ProjectMilestone system.
                    </p>
                </div>

                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <span class="admin-badge">
                        👑 Administrator
                    </span>

                    <a href="{{ route('reports.projects.pdf') }}"
                       target="_blank"
                       class="btn btn-danger">
                        📄 Generate PDF Report
                    </a>
                </div>

            </div>

            <!-- Welcome -->
            <div class="alert alert-primary">
                Welcome, <strong>{{ auth()->user()->name }}</strong>!
                You are logged in as Administrator.
            </div>

            <!-- Statistics -->
            <div class="row g-4">

                <div class="col-sm-6 col-xl-4">
                    <div class="card stat-card">
                        <div class="text-muted">Total Users</div>
                        <div class="stat-number text-primary">
                            {{ $totalUsers }}
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-4">
                    <div class="card stat-card">
                        <div class="text-muted">Total Admins</div>
                        <div class="stat-number text-danger">
                            {{ $totalAdmins }}
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-4">
                    <div class="card stat-card">
                        <div class="text-muted">Total Employees</div>
                        <div class="stat-number text-success">
                            {{ $totalEmployees }}
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-4">
                    <div class="card stat-card">
                        <div class="text-muted">Total Projects</div>
                        <div class="stat-number text-info">
                            {{ $totalProjects }}
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-4">
                    <div class="card stat-card">
                        <div class="text-muted">Total Milestones</div>
                        <div class="stat-number text-warning">
                            {{ $totalMilestones }}
                        </div>
                    </div>
                </div>

            </div>

            <div class="text-center text-muted small mt-5">
                ProjectMilestone – Project Milestone Management System
            </div>

        </div>

    </div>
</div>

</body>
</html>