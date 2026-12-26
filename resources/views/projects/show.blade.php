@extends('layouts.app')

@section('content')

<div class="card p-4 shadow-sm mb-4">

    <div class="d-flex justify-content-between align-items-center">
        <h2>{{ $project->name }}</h2>

        <a href="{{ route('projects.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <p class="text-muted mt-2">{{ $project->description }}</p>

    <div class="row mt-3">
        <div class="col-md-4">
            <strong>Start Date:</strong>
            {{ $project->start_date }}
        </div>

        <div class="col-md-4">
            <strong>End Date:</strong>
            {{ $project->end_date ?? 'Not specified' }}
        </div>

        <div class="col-md-4">
            <strong>Status:</strong>
            {{ $project->status }}
        </div>
    </div>

</div>

<div class="card p-4 shadow-sm">

    <h4 class="mb-3">Project Milestones</h4>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-dark">
                <tr>
                    <th>Title</th>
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

                        <td>
                            <div class="progress" style="height: 20px;">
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
                                    style="width: {{ $milestone->progress }}%;">
                                    {{ $milestone->progress }}%
                                </div>
                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            No milestones assigned to this project.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection