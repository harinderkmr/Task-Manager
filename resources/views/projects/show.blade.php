@extends('layouts.app')

@section('content')
    <div class="container py-4">

        {{-- Back Button --}}
        <div class="mb-3">
            <a href="{{ route('projects.index') }}" class="text-decoration-none text-danger small fw-semibold">
                ← Back to Tasks
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">

            {{-- Header --}}
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

                    <div>
                        <h2 class="fw-bold mb-0">{{ $task->title }}</h2>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-success btn-sm fw-semibold rounded-3">
                            Mark Complete
                        </a>

                        <a href="{{ route('tasks.edit', $task->id) }}"
                            class="btn btn-warning btn-sm fw-semibold rounded-3 text-white">
                            Edit Task
                        </a>
                    </div>

                </div>

                {{-- Task Info --}}
                <div class="row gy-4 mb-4">

                    <div class="col-md-6">
                        <small class="text-muted d-block">Project</small>
                        <div class="fw-semibold">
                            {{ $task->project->title ?? 'N/A' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Status</small>

                        @if($task->status === 'approved')
                            <span class="badge bg-success px-3 py-2">Approved</span>

                        @elseif($task->status === 'pending')
                            <span class="badge bg-warning text-dark px-3 py-2">Pending</span>

                        @elseif($task->status === 'under_review')
                            <span class="badge bg-primary px-3 py-2">Ready For Review</span>

                        @elseif($task->status === 'rejected')
                            <span class="badge bg-danger px-3 py-2">Rejected</span>

                        @else
                            <span class="badge bg-secondary px-3 py-2">
                                {{ ucfirst($task->status) }}
                            </span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Priority</small>

                        <span class="badge bg-warning text-dark px-3 py-2">
                            {{ ucfirst($task->priority ?? 'Medium') }}
                        </span>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Assigned To</small>
                        <div class="fw-semibold">
                            {{ $task->employee->name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Due Date</small>
                        <div>
                            {{ $task->due_date ?? 'No due date' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Created By</small>
                        <div>
                            {{ $task->creator->name ?? 'Admin' }}
                        </div>
                    </div>

                </div>

                {{-- Description --}}
                <div class="mb-5">
                    <h5 class="fw-bold mb-3">Description</h5>

                    <div class="text-muted">
                        {{ $task->description ?? 'No description available.' }}
                    </div>
                </div>

                {{-- Comments Section --}}
                <div>

                    <h5 class="fw-bold mb-3">Comments</h5>

                    {{-- Comment Form --}}
                    <form action="#" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <textarea name="comment" rows="5" class="form-control rounded-3"
                                placeholder="Write your comment here..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted">
                                Attach Files (optional)
                            </label>

                            <input type="file" name="attachment" class="form-control">
                        </div>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" checked>

                                <label class="form-check-label small text-muted">
                                    Hide from client (team-only comment)
                                </label>
                            </div>

                            <button type="submit" class="btn btn-warning text-white fw-semibold px-4 rounded-3">
                                Post Comment
                            </button>

                        </div>

                    </form>

                    {{-- Comment Card --}}
                    <div class="border rounded-4 p-4 mt-4 bg-light">

                        <div class="d-flex justify-content-between align-items-start mb-3">

                            <div>
                                <span class="fw-bold">
                                    {{ $task->employee->name ?? 'User' }}
                                </span>

                                <span class="badge bg-warning text-dark ms-2">
                                    Team Only
                                </span>
                            </div>

                            <small class="text-muted">
                                4 hours ago
                            </small>

                        </div>

                        <p class="mb-0">
                            Thanks
                        </p>

                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection