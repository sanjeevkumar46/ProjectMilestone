<!DOCTYPE html>
<html>
<head>
    <title>ProjectMilestone Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #243b64;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        h3 {
            color: #243b64;
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #eaf0f8;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #777;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <h1>ProjectMilestone</h1>

    <p class="subtitle">
        Project Milestone Management Report
    </p>

    <p>
        <strong>Generated Date:</strong>
        {{ now()->format('d M Y') }}
    </p>

    <p>
        <strong>Total Projects:</strong>
        {{ $projects->count() }}
    </p>

    @foreach($projects as $project)

        <h3>{{ $project->name }}</h3>

        <p>
            <strong>Status:</strong> {{ $project->status }}<br>
            <strong>Start Date:</strong> {{ $project->start_date }}<br>
            <strong>End Date:</strong> {{ $project->end_date ?? 'N/A' }}<br>
            <strong>Progress:</strong> {{ $project->progress }}%
        </p>

        <table>
            <thead>
                <tr>
                    <th>Milestone</th>
                    <th>Start Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Progress</th>
                </tr>
            </thead>

            <tbody>
                @forelse($project->milestones as $milestone)
                    <tr>
                        <td>{{ $milestone->title }}</td>
                        <td>{{ $milestone->start_date }}</td>
                        <td>{{ $milestone->due_date }}</td>
                        <td>{{ $milestone->status }}</td>
                        <td>{{ $milestone->progress }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No milestones available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @endforeach

    <div class="footer">
        ProjectMilestone | Project Milestone Management System
    </div>

</body>
</html>