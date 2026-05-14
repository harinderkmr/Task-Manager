@extends('layouts.app')

@section('content')
    <div class="container py-4">

        {{-- Back Button --}}
        <div class="mb-3">
            <a href="{{ route('tasks.my') }}" class="text-decoration-none text-danger small fw-semibold">
                ← Back to My Tasks
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            {{-- Header --}}
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                    <div>
                        <h2 class="fw-bold mb-0">{{ $task->title }}</h2>
                    </div>

                    {{-- Employee Action Buttons --}}
                    <div class="d-flex gap-2">
                        @if($task->status === 'pending')
                            <form action="{{ route('tasks.start', $task->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm fw-semibold rounded-3">
                                    <i class="bi bi-play-fill"></i> Start Task
                                </button>
                            </form>
                        @elseif($task->status === 'in_progress')
                            <form action="{{ route('tasks.complete', $task->id) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="text" name="remarks" class="form-control form-control-sm"
                                    placeholder="Final remarks (optional)">
                                <button type="submit"
                                    class="btn btn-success btn-sm fw-semibold rounded-3 text-white text-nowrap">
                                    <i class="bi bi-check-circle"></i> Submit Task
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Task Info --}}
                <div class="row gy-4 mb-4">
                    <div class="col-md-6">
                        <small class="text-muted d-block">Project</small>
                        <div class="fw-semibold">{{ $task->project->title ?? $task->project->name ?? 'N/A' }}</div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Status</small>
                        @if($task->status === 'approved')
                            <span class="badge bg-success px-3 py-2">Approved</span>
                        @elseif($task->status === 'pending')
                            <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                        @elseif($task->status === 'in_progress')
                            <span class="badge bg-info text-dark px-3 py-2">In Progress</span>
                        @elseif($task->status === 'under_review')
                            <span class="badge bg-primary px-3 py-2">Under Review</span>
                        @elseif($task->status === 'rejected')
                            <span class="badge bg-danger px-3 py-2">Rejected</span>
                        @else
                            <span class="badge bg-secondary px-3 py-2">{{ ucfirst($task->status) }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Priority</small>
                        <span class="badge bg-warning text-dark px-3 py-2">{{ ucfirst($task->priority ?? 'Medium') }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Assigned To</small>
                        <div class="fw-semibold">
                            {{ $task->employee->name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Due Date</small>
                        <div>{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M Y') : 'No due date' }}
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
                        {!! nl2br(e($task->description ?? 'No description available.')) !!}
                    </div>
                </div>

                {{-- Comments Section --}}
                <div>
                    <h5 class="fw-bold mb-3">Comments</h5>

                    {{-- Comment Form --}}
                    <form action="{{ route('tasks.comments.store', $task->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <textarea name="comment" rows="5" class="form-control rounded-3"
                                placeholder="Write your comment here..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted">Attach Files (optional)</label>
                            <input type="file" name="attachment" class="form-control">
                        </div>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            {{-- Hide from Client Checkbox (Added Back) --}}
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_team_only" value="1">
                                <label class="form-check-label small text-muted">
                                    Hide from client (team-only comment)
                                </label>
                            </div>

                            <button type="submit" class="btn btn-warning text-white fw-semibold px-4 rounded-3">
                                Post Comment
                            </button>
                        </div>
                    </form>

                    {{-- Comment Cards --}}
                    <div class="mt-4">
                        @foreach($task->comments as $comment)
                            <div class="border rounded-4 p-4 mb-3 bg-light">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <span class="fw-bold">{{ $comment->user->name }}</span>

                                        @if($comment->user->role == 'admin')
                                            <span class="badge bg-primary ms-1">Admin</span>
                                        @endif

                                        @if($comment->is_team_only)
                                            <span class="badge bg-warning text-dark ms-2">Team Only</span>
                                        @endif
                                    </div>

                                    <div class="d-flex align-items-center gap-3">
                                        <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>

                                        <!-- Employee can only delete their own comments -->
                                        @if($comment->user_id == auth()->id())
                                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST"
                                                onsubmit="return confirm('Delete your comment?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger border-0 p-1"
                                                    title="Delete">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                                <p class="mb-0">{{ $comment->comment }}</p>
                                {{-- Show Attachment Link if it exists --}}
                                @if($comment->attachment)
                                    <div class="mt-2">
                                        <a href="{{ asset('storage/' . $comment->attachment) }}" target="_blank"
                                            class="btn btn-sm btn-outline-secondary rounded-pill">
                                            <i class="bi bi-paperclip"></i> View Attachment
                                        </a>
                                    </div>
                                @endif

                            </div>
                        @endforeach

                        @if($task->comments->isEmpty())
                            <p class="text-muted small mt-3">No comments yet.</p>
                        @endif
                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection