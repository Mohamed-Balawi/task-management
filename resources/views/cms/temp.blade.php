@extends('cms.parent')

@section('title', 'Workspace')
@section('main-title', 'Workspace')
@section('sub-title', 'Overview')

@section('styles')
    <style>
        .workspace {
            max-width: 1600px;
            margin: 0 auto;
            padding: 2.25rem clamp(1rem, 3vw, 3.5rem) 3rem;
        }

        .eyebrow {
            color: #a3e635;
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .workspace h1 {
            color: #fafafa;
            font-size: clamp(1.8rem, 3vw, 2.8rem);
            font-weight: 600;
            letter-spacing: -.05em;
            margin: .45rem 0 .4rem;
        }

        .workspace-lede {
            color: #8b8b95;
            font-size: .92rem;
            margin: 0;
        }

        .topline {
            align-items: end;
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .primary-action {
            align-items: center;
            background: #bef264;
            border: 0;
            border-radius: 8px;
            color: #1a2e05;
            display: inline-flex;
            font-size: .8rem;
            font-weight: 600;
            gap: .5rem;
            padding: .7rem 1rem;
            text-decoration: none;
            transition: .2s ease;
        }

        .primary-action:hover {
            background: #d9f99d;
            color: #1a2e05;
            transform: translateY(-1px);
        }

        .metric-grid {
            display: grid;
            gap: .75rem;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            margin-bottom: 1.5rem;
        }

        .metric {
            background: linear-gradient(145deg, #151518, #101012);
            border: 1px solid var(--tm-border);
            border-radius: 10px;
            min-height: 128px;
            padding: 1.15rem;
            transition: border-color .2s ease, transform .2s ease;
        }

        .metric:hover {
            border-color: rgba(190, 242, 100, .32);
            transform: translateY(-2px);
        }

        .metric-head {
            align-items: center;
            color: #8b8b95;
            display: flex;
            font-size: .73rem;
            justify-content: space-between;
        }

        .metric-icon {
            color: #bef264;
            font-size: .85rem;
        }

        .metric-value {
            color: #fafafa;
            font-size: 1.85rem;
            font-weight: 600;
            letter-spacing: -.05em;
            margin-top: 1rem;
        }

        .metric-meta {
            color: #71717a;
            font-size: .7rem;
            margin-top: .15rem;
        }

        .dashboard-grid {
            display: grid;
            gap: .75rem;
            grid-template-columns: minmax(0, 1.5fr) minmax(280px, .85fr);
        }

        .panel {
            background: #111113;
            border: 1px solid var(--tm-border);
            border-radius: 10px;
            overflow: hidden;
        }

        .panel-header {
            align-items: center;
            border-bottom: 1px solid var(--tm-border);
            display: flex;
            justify-content: space-between;
            padding: 1.1rem 1.25rem;
        }

        .panel-title {
            color: #f4f4f5;
            font-size: .85rem;
            font-weight: 600;
            margin: 0;
        }

        .panel-link {
            color: #a3e635;
            font-size: .73rem;
            text-decoration: none;
        }

        .panel-body {
            padding: 1.25rem;
        }

        .recent-row {
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, .06);
            display: flex;
            gap: .75rem;
            justify-content: space-between;
            padding: .85rem 0;
        }

        .recent-row:first-child {
            padding-top: 0;
        }

        .recent-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .task-mark {
            align-items: center;
            border: 1px solid rgba(190, 242, 100, .3);
            border-radius: 6px;
            color: #bef264;
            display: flex;
            flex-shrink: 0;
            height: 28px;
            justify-content: center;
            width: 28px;
        }

        .recent-title {
            color: #e4e4e7;
            font-size: .8rem;
            font-weight: 500;
            margin: 0 0 .18rem;
        }

        .recent-meta {
            color: #71717a;
            font-size: .68rem;
            margin: 0;
        }

        .status-chip {
            border-radius: 999px;
            font-size: .64rem;
            padding: .25rem .5rem;
            white-space: nowrap;
        }

        .status-chip.done {
            background: rgba(163, 230, 53, .1);
            color: #bef264;
        }

        .status-chip.pending {
            background: rgba(251, 191, 36, .1);
            color: #fbbf24;
        }

        .category-row {
            margin-bottom: 1.15rem;
        }

        .category-row:last-child {
            margin-bottom: 0;
        }

        .category-label {
            color: #d4d4d8;
            display: flex;
            font-size: .75rem;
            justify-content: space-between;
            margin-bottom: .45rem;
        }

        .category-label span:last-child {
            color: #71717a;
        }

        .bar {
            background: #27272a;
            border-radius: 99px;
            height: 6px;
            overflow: hidden;
        }

        .bar-fill {
            background: linear-gradient(90deg, #84cc16, #bef264);
            border-radius: inherit;
            height: 100%;
        }

        .empty-state {
            color: #71717a;
            padding: 1.25rem 0 .25rem;
            text-align: center;
        }

        .empty-state svg {
            color: #52525b;
            margin-bottom: .65rem;
        }

        .empty-state p {
            font-size: .75rem;
            margin: 0;
        }

        @media (max-width: 900px) {
            .metric-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 520px) {
            .workspace {
                padding-top: 1.35rem;
            }

            .topline {
                align-items: start;
                flex-direction: column;
            }

            .primary-action {
                width: 100%;
                justify-content: center;
            }

            .metric {
                min-height: 110px;
            }
        }
    </style>
@endsection

@section('content')
    <main class="workspace">
        <div class="topline">
            <div>
                <div class="eyebrow">Monday, {{ now()->format('F j, Y') }}</div>
                <h1>Good to see you, {{ auth()->user()->name }}.</h1>
                <p class="workspace-lede">A focused view of the work moving through your team.</p>
            </div><a class="primary-action" href="{{ route('tasks.create') }}"><i class="fa-solid fa-plus"></i> New task</a>
        </div>
        <div class="metric-grid">
            <div class="metric">
                <div class="metric-head"><span>Active tasks</span><i class="metric-icon fa-solid fa-layer-group"></i></div>
                <div class="metric-value">{{ $totalTasks - $completedTasks }}</div>
                <div class="metric-meta">{{ $totalTasks }} total in workspace</div>
            </div>
            <div class="metric">
                <div class="metric-head"><span>Completion rate</span><i class="metric-icon fa-solid fa-chart-line"></i>
                </div>
                <div class="metric-value">{{ $completionRate }}%</div>
                <div class="metric-meta">{{ $completedTasks }} tasks closed</div>
            </div>
            <div class="metric">
                <div class="metric-head"><span>Overdue</span><i class="metric-icon fa-regular fa-clock"></i></div>
                <div class="metric-value">0</div>
                <div class="metric-meta">No due dates tracked yet</div>
            </div>
            <div class="metric">
                <div class="metric-head"><span>Team velocity</span><i class="metric-icon fa-solid fa-arrow-trend-up"></i>
                </div>
                <div class="metric-value">{{ $completedTasks }}</div>
                <div class="metric-meta">Completed tasks to date</div>
            </div>
        </div>
        <div class="dashboard-grid">
            <section class="panel">
                <div class="panel-header">
                    <h2 class="panel-title">Recent activity</h2><a class="panel-link" href="{{ route('tasks.index') }}">Open
                        board <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i></a>
                </div>
                <div class="panel-body">
                    @forelse ($recentTasks as $task)
                        <div class="recent-row">
                            <div class="d-flex align-items-center gap-3">
                                <div class="task-mark"><i
                                        class="fa-solid {{ $task->status === 'completed' ? 'fa-check' : 'fa-arrow-right' }}"></i>
                                </div>
                                <div>
                                    <p class="recent-title">{{ $task->title }}</p>
                                    <p class="recent-meta">{{ $task->category->name ?? 'Uncategorized' }} <span
                                            class="mx-1">/</span> {{ $task->created_at->diffForHumans() }}</p>
                                </div>
                            </div><span
                                class="status-chip {{ $task->status === 'completed' ? 'done' : 'pending' }}">{{ $task->status === 'completed' ? 'Completed' : 'Pending' }}</span>
                        </div>
                    + @empty
                        + <div class="empty-state"><i class="fa-regular fa-folder-open fa-2x"></i>
                            <p>Your activity feed will appear here.</p>
                        </div>
                        +
                    @endforelse
                    +
                </div>
            </section>
            + <section class="panel">
                <div class="panel-header">
                    <h2 class="panel-title">Work by category</h2><span class="panel-link">{{ $totalCategories }}
                        categories</span>
                </div>
                <div class="panel-body">
                    + @php $maxCategoryTasks = $tasksByCategory->max('tasks_count') ?: 1; @endphp
                    + @forelse ($tasksByCategory as $category)
                        <div class="category-row">
                            <div class="category-label">
                                <span>{{ $category->name }}</span><span>{{ $category->tasks_count }}</span>
                            </div>
                            <div class="bar">
                                <div class="bar-fill"
                                    style="width: {{ ($category->tasks_count / $maxCategoryTasks) * 100 }}%"></div>
                            </div>
                    </div>@empty<div class="empty-state"><i class="fa-solid fa-chart-simple fa-2x"></i>
                            <p>Create a category to see your work split.</p>
                        </div>
                    @endforelse
                    + </div>
            </section>
            +
        </div>
        +
    </main>
@endsection
