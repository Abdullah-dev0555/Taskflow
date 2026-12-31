
@extends('layouts.app')

@section('title', 'My Tasks | TASKFLOW')

@section('content')
<div class="dashboard">

    {{-- Welcome header --}}
    <section class="welcome-section">
        <div class="welcome-copy">
            <p class="eyebrow">PERSONAL WORKSPACE</p>
            <h1>Good work starts here.</h1>
            <p class="muted">
                Organize your priorities, manage your deadlines, and keep moving forward.
            </p>
        </div>

        <a href="{{ route('tasks.create') }}" class="btn btn-primary add-button">
            <span class="plus-icon">+</span>
            Create task
        </a>
    </section>

    {{-- Overview --}}
    <section class="overview-section">
        <div class="section-heading">
            <div>
                <h2>Your overview</h2>
                <p class="section-subtitle">A snapshot of your current workload.</p>
            </div>
        </div>

        <div class="stats-grid">

            <article class="stat-card stat-total">
                <div class="stat-top">
                    <span class="stat-label">Total tasks</span>
                    <span class="stat-symbol">01</span>
                </div>
                <strong>{{ $counts['total'] }}</strong>
                <p>Tasks in your workspace</p>
            </article>

            <article class="stat-card stat-pending">
                <div class="stat-top">
                    <span class="stat-label">Pending</span>
                    <span class="stat-symbol">02</span>
                </div>
                <strong>{{ $counts['pending'] }}</strong>
                <p>Waiting to be started</p>
            </article>

            <article class="stat-card stat-progress">
                <div class="stat-top">
                    <span class="stat-label">In progress</span>
                    <span class="stat-symbol">03</span>
                </div>
                <strong>{{ $counts['in_progress'] }}</strong>
                <p>Currently being worked on</p>
            </article>

            <article class="stat-card stat-completed">
                <div class="stat-top">
                    <span class="stat-label">Completed</span>
                    <span class="stat-symbol">04</span>
                </div>
                <strong>{{ $counts['completed'] }}</strong>
                <p>Tasks finished</p>
            </article>

        </div>
    </section>

    {{-- Task list --}}
    <section class="task-panel">

        <div class="panel-heading">
            <div class="panel-title">
                <p class="eyebrow">YOUR WORK</p>
                <h2>Task list</h2>
            </div>

            <form method="GET"
                  action="{{ route('tasks.index') }}"
                  class="filter-form">

                <label for="status">Show</label>

                <select id="status"
                        name="status"
                        onchange="this.form.submit()">

                    <option value="" @selected($status === '')>
                        All tasks
                    </option>

                    @foreach (['Pending', 'In Progress', 'Completed'] as $option)
                        <option value="{{ $option }}"
                            @selected($status === $option)>
                            {{ $option }}
                        </option>
                    @endforeach

                </select>
            </form>
        </div>

        @if ($counts['total'] > 0)
            <div class="task-list-summary">
                <span>
                    {{ $tasks->count() }}
                    {{ $tasks->count() === 1 ? 'task' : 'tasks' }} displayed
                </span>

                @if ($status)
                    <a href="{{ route('tasks.index') }}" class="clear-filter">
                        Clear filter
                    </a>
                @endif
            </div>
        @endif

        <div class="task-list">
            @forelse ($tasks as $task)

                <article class="task-item">

                    <div class="task-indicator
                        {{ strtolower(str_replace(' ', '-', $task->status)) }}">
                    </div>

                    <div class="task-details">
                        <div class="task-title-row">
                            <h3>{{ $task->title }}</h3>

                            <span class="status status-{{ strtolower(str_replace(' ', '-', $task->status)) }}">
                                {{ $task->status }}
                            </span>
                        </div>

                        <p class="task-description">
                            {{ $task->description ?: 'No description provided.' }}
                        </p>

                        <div class="task-meta">
                            <span class="task-date-label">DEADLINE</span>

                            <span class="{{ $task->due_date && $task->due_date->isPast() && $task->status !== 'Completed' ? 'overdue-date' : '' }}">
                                @if ($task->due_date)
                                    {{ $task->due_date->format('d M Y') }}
                                    @if ($task->due_date->isPast() && $task->status !== 'Completed')
                                        · Overdue
                                    @endif
                                @else
                                    No deadline
                                @endif
                            </span>
                        </div>
                    </div>

                    <div class="task-actions">
                        <a class="btn btn-outline"
                           href="{{ route('tasks.edit', $task) }}">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('tasks.destroy', $task) }}"
                              onsubmit="return confirm('Delete this task permanently?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Delete
                            </button>
                        </form>
                    </div>

                </article>

            @empty

                <div class="empty-state">
                    <div class="empty-mark">—</div>

                    @if ($status)
                        <h3>No {{ strtolower($status) }} tasks</h3>
                        <p>
                            There are no tasks matching this status.
                            Try another filter or view all your tasks.
                        </p>

                        <a href="{{ route('tasks.index') }}" class="btn btn-outline">
                            View all tasks
                        </a>
                    @else
                        <h3>Your workspace is ready.</h3>
                        <p>
                            Every project starts with one task.
                            Create your first one and get moving.
                        </p>

                        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                            Create your first task
                        </a>
                    @endif
                </div>

            @endforelse
        </div>

    </section>

</div>
@endsection
