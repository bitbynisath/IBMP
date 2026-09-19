@extends('layouts.app')

@section('title')
    Dashboard
@endsection

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Dashboard</h2>
        <p class="text-muted small mb-0">Here's what's happening with your tasks today.</p>
    </div>

    <!-- Welcome banner -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h3 class="h5 mb-1">Welcome back, {{ explode(' ', Auth::user()->name)[0] }}!</h3>
                <p class="text-muted mb-0">{{ now()->format('l, d F Y') }}</p>
            </div>
            @can('add tasks')
                <a href="{{ route('tasks.index') }}" class="btn btn-primary fw-medium">
                    <i class="ti ti-plus me-1"></i> New Task
                </a>
            @endcan
        </div>
    </div>

    <!-- Stat cards -->
    <div class="row g-3">
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="ti ti-list-check"></i>
                    </div>
                    <div>
                        <div class="text-muted text-uppercase" style="font-size: .72rem; letter-spacing: .04em;">Total Tasks</div>
                        <div class="fs-3 fw-bold">{{ $totalTasks }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                        <i class="ti ti-hourglass-high"></i>
                    </div>
                    <div>
                        <div class="text-muted text-uppercase" style="font-size: .72rem; letter-spacing: .04em;">Pending</div>
                        <div class="fs-3 fw-bold">{{ $pendingTasks }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="ti ti-progress"></i>
                    </div>
                    <div>
                        <div class="text-muted text-uppercase" style="font-size: .72rem; letter-spacing: .04em;">In Progress</div>
                        <div class="fs-3 fw-bold">{{ $inProgressTasks }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="ti ti-circle-check"></i>
                    </div>
                    <div>
                        <div class="text-muted text-uppercase" style="font-size: .72rem; letter-spacing: .04em;">Completed</div>
                        <div class="fs-3 fw-bold">{{ $completedTasks }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent tasks -->
    <div class="card mt-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Recent Tasks</h5>
            @can('view tasks')
                <a href="{{ route('tasks.index') }}" class="small text-decoration-none fw-medium">
                    View all <i class="ti ti-arrow-right"></i>
                </a>
            @endcan
        </div>
        <div class="card-body p-0">
            @forelse ($recentTasks as $task)
                <div class="d-flex align-items-center justify-content-between px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="me-3">
                        <div class="fw-medium">{{ $task->title }}</div>
                        <div class="text-muted small">
                            by {{ $task->user->name ?? '—' }} · {{ $task->created_at->diffForHumans() }}
                        </div>
                    </div>
                    @php
                        $badge = match ($task->status) {
                            'completed' => 'success',
                            'in_progress' => 'warning',
                            default => 'secondary',
                        };
                    @endphp
                    <span class="badge rounded-pill text-bg-{{ $badge }} text-capitalize">{{ str_replace('_', ' ', $task->status) }}</span>
                </div>
            @empty
                <div class="text-center text-muted py-5">
                    <i class="ti ti-inbox fs-1 d-block mb-2"></i>
                    No tasks yet.
                </div>
            @endforelse
        </div>
    </div>
@endsection
