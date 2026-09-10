@extends('cms.parent')

@section('title', 'Tasks')
@section('main-title', 'Tasks')
@section('sub-title', 'Board')

@section('styles')
    <style>
        .board-page {
            max-width: 1800px;
            margin: 0 auto;
            padding: 2rem clamp(1rem, 2.5vw, 2.5rem) 3rem
        }

        .board-heading {
            align-items: end;
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.35rem
        }

        .board-kicker {
            color: #a3e635;
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .14em;
            text-transform: uppercase
        }

        .board-heading h1 {
            color: #fafafa;
            font-size: clamp(1.7rem, 3vw, 2.45rem);
            font-weight: 600;
            letter-spacing: -.05em;
            margin: .35rem 0
        }

        .board-heading p {
            color: #71717a;
            font-size: .8rem;
            margin: 0
        }

        .board-actions {
            display: flex;
            gap: .5rem
        }

        .board-btn {
            align-items: center;
            border: 1px solid var(--tm-border);
            border-radius: 7px;
            color: #a1a1aa;
            display: inline-flex;
            font-size: .74rem;
            gap: .45rem;
            padding: .65rem .8rem;
            text-decoration: none;
            transition: .2s ease
        }

        .board-btn:hover {
            border-color: #bef264;
            color: #bef264
        }

        .board-btn.primary {
            background: #bef264;
            border-color: #bef264;
            color: #1a2e05;
            font-weight: 600
        }

        .filter-bar {
            align-items: center;
            background: #111113;
            border: 1px solid var(--tm-border);
            border-radius: 9px;
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            margin-bottom: 1rem;
            padding: .55rem
        }

        .search-box {
            align-items: center;
            background: #18181b;
            border: 1px solid transparent;
            border-radius: 6px;
            display: flex;
            flex: 1 1 210px;
            gap: .5rem;
            min-height: 34px;
            padding: 0 .65rem
        }

        .search-box:focus-within {
            border-color: rgba(190, 242, 100, .55)
        }

        .search-box i {
            color: #71717a;
            font-size: .75rem
        }

        .search-box input {
            background: transparent;
            border: 0;
            color: #e4e4e7;
            font-size: .75rem;
            min-width: 0;
            outline: 0;
            width: 100%
        }

        .shortcut {
            border: 1px solid #3f3f46;
            border-radius: 4px;
            color: #71717a;
            font-size: .62rem;
            padding: .15rem .3rem;
            white-space: nowrap
        }

        .filter-select {
            background: #18181b;
            border: 1px solid transparent;
            border-radius: 6px;
            color: #a1a1aa;
            font-size: .72rem;
            min-height: 34px;
            outline: 0;
            padding: 0 .55rem
        }

        .board {
            display: grid;
            gap: .7rem;
            grid-template-columns: repeat(5, minmax(220px, 1fr));
            overflow-x: auto;
            padding-bottom: .75rem
        }

        .column {
            background: #0f0f11;
            border: 1px solid var(--tm-border);
            border-radius: 9px;
            min-height: 440px;
            padding: .7rem
        }

        .column-header {
            align-items: center;
            display: flex;
            justify-content: space-between;
            margin-bottom: .8rem
        }

        .column-title {
            align-items: center;
            color: #d4d4d8;
            display: flex;
            font-size: .73rem;
            font-weight: 600;
            gap: .45rem;
            margin: 0
        }

        .column-dot {
            background: #71717a;
            border-radius: 50%;
            height: 7px;
            width: 7px
        }

        .column:nth-child(2) .column-dot {
            background: #fbbf24
        }

        .column:nth-child(3) .column-dot {
            background: #60a5fa
        }

        .column:nth-child(4) .column-dot {
            background: #c084fc
        }

        .column:nth-child(5) .column-dot {
            background: #a3e635
        }

        .column-count {
            background: #27272a;
            border-radius: 5px;
            color: #71717a;
            font-size: .62rem;
            padding: .17rem .38rem
        }

        .task-card {
            background: #18181b;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: .55rem;
            padding: .85rem;
            transition: .2s ease
        }

        .task-card:hover {
            border-color: rgba(190, 242, 100, .4);
            transform: translateY(-2px)
        }

        .task-card.is-hidden {
            display: none
        }

        .task-card-top,
        .task-footer {
            align-items: center;
            display: flex;
            justify-content: space-between
        }

        .priority {
            color: #a1a1aa;
            font-size: .62rem
        }

        .priority-dot {
            background: #facc15;
            border-radius: 50%;
            display: inline-block;
            height: 6px;
            margin-right: .35rem;
            width: 6px
        }

        .priority.low .priority-dot {
            background: #64748b
        }

        .task-menu {
            color: #52525b
        }

        .task-title {
            color: #e4e4e7;
            font-size: .78rem;
            font-weight: 500;
            line-height: 1.45;
            margin: .65rem 0 .7rem
        }

        .tag {
            background: #27272a;
            border-radius: 4px;
            color: #a1a1aa;
            font-size: .6rem;
            padding: .23rem .4rem
        }

        .task-footer {
            border-top: 1px solid rgba(255, 255, 255, .06);
            margin-top: .75rem;
            padding-top: .7rem
        }

        .due {
            color: #71717a;
            font-size: .62rem
        }

        .due i {
            color: #fbbf24;
            margin-right: .2rem
        }

        .avatar {
            align-items: center;
            background: #d9f99d;
            border: 2px solid #18181b;
            border-radius: 50%;
            color: #365314;
            display: inline-flex;
            font-size: .56rem;
            font-weight: 700;
            height: 23px;
            justify-content: center;
            width: 23px
        }

        .empty-column {
            align-items: center;
            color: #52525b;
            display: flex;
            flex-direction: column;
            font-size: .68rem;
            justify-content: center;
            min-height: 330px;
            text-align: center
        }

        .empty-column i {
            font-size: 1.35rem;
            margin-bottom: .65rem
        }

        .drawer-backdrop {
            background: rgba(0, 0, 0, .65);
            inset: 0;
            opacity: 0;
            pointer-events: none;
            position: fixed;
            transition: opacity .25s ease;
            z-index: 1040
        }

        .drawer-backdrop.open {
            opacity: 1;
            pointer-events: auto
        }

        .task-drawer {
            background: #111113;
            border-left: 1px solid var(--tm-border);
            bottom: 0;
            max-width: 500px;
            overflow-y: auto;
            padding: 1.5rem;
            position: fixed;
            right: 0;
            top: 0;
            transform: translateX(100%);
            transition: transform .28s ease;
            width: min(92vw, 500px);
            z-index: 1050
        }

        .task-drawer.open {
            transform: translateX(0)
        }

        .drawer-close {
            background: transparent;
            border: 0;
            color: #71717a;
            font-size: 1.1rem
        }

        .drawer-label {
            color: #a3e635;
            font-size: .65rem;
            letter-spacing: .12em;
            text-transform: uppercase
        }

        .drawer-title {
            color: #fafafa;
            font-size: 1.35rem;
            margin: 1rem 0
        }

        .drawer-description,
        .activity-line {
            color: #a1a1aa;
            font-size: .8rem;
            line-height: 1.7
        }

        .drawer-section {
            border-top: 1px solid var(--tm-border);
            margin-top: 1.5rem;
            padding-top: 1.2rem
        }

        .drawer-section h3 {
            color: #e4e4e7;
            font-size: .75rem
        }

        @media(max-width:900px) {
            .board {
                grid-template-columns: repeat(5, minmax(250px, 1fr))
            }
        }

        @media(max-width:540px) {
            .board-heading {
                align-items: start;
                flex-direction: column
            }

            .board-actions,
            .board-btn {
                width: 100%
            }

            .board-btn {
                justify-content: center
            }

            .filter-select {
                flex: 1 1 30%
            }
        }
    </style>
@endsection

@section('content')
    <main class="board-page">
        <div class="board-heading">
            <div>
                <div class="board-kicker">Project workspace</div>
                <h1>Tasks</h1>
                <p>Keep the team aligned on what is moving next.</p>
            </div>
            <div class="board-actions"><a class="board-btn" href="{{ route('tasks.trashed') }}"><i
                        class="fa-regular fa-trash-can"></i> Deleted</a><a class="board-btn primary"
                    href="{{ route('tasks.create') }}"><i class="fa-solid fa-plus"></i> New task</a></div>
        </div>
        <div class="filter-bar"><label class="search-box"><i class="fa-solid fa-magnifying-glass"></i><input
                    id="task-search" type="search" placeholder="Search tasks..." aria-label="Search tasks"><span
                    class="shortcut">Ctrl K</span></label><select class="filter-select" id="status-filter"
                aria-label="Filter by status">
                <option value="all">All statuses</option>
                <option value="pending">To do</option>
                <option value="completed">Done</option>
            </select><select class="filter-select" id="category-filter" aria-label="Filter by category">
                <option value="all">All categories</option>
                @foreach ($tasks->pluck('category')->filter()->unique('id') as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select><button class="board-btn" id="clear-filters" type="button"><i class="fa-solid fa-sliders"></i>
                Reset</button></div>
        @php
            $pending = $tasks->where('status', '!=', 'completed');
            $completed = $tasks->where('status', 'completed');
        @endphp
        <div class="board" id="task-board">
            @foreach ([['Backlog', collect(), 'Nothing queued'], ['To Do', $pending, 'No pending tasks'], ['In Progress', collect(), 'Nothing in progress'], ['In Review', collect(), 'Nothing to review'], ['Done', $completed, 'No completed tasks']] as [$name, $columnTasks, $emptyMessage])
                <section class="column">
                    <div class="column-header">
                        <h2 class="column-title"><span class="column-dot"></span>{{ $name }}</h2><span
                            class="column-count">{{ $columnTasks->count() }}</span>
                    </div>
                    @forelse ($columnTasks as $task)
                        @php
                            $priority = $task->status === 'completed' ? 'low' : 'medium';
                            $initials = collect(explode(' ', $task->user->name ?? 'TM'))
                                ->filter()
                                ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                ->take(2)
                                ->join('');
                        @endphp
                        <article class="task-card" data-title="{{ strtolower($task->title) }}"
                            data-status="{{ $task->status }}" data-category="{{ $task->category_id }}"
                            data-task-title="{{ $task->title }}"
                            data-task-description="{{ $task->description ?: 'No description has been added to this task yet.' }}">
                            <div class="task-card-top"><span class="priority {{ $priority }}"><span
                                        class="priority-dot"></span>{{ ucfirst($priority) }}</span><i
                                    class="task-menu fa-solid fa-ellipsis"></i></div>
                            <p class="task-title">{{ $task->title }}</p>
                            <div class="d-flex gap-1 flex-wrap"><span
                                    class="tag">{{ $task->category->name ?? 'General' }}</span><span
                                    class="tag">{{ $task->status === 'completed' ? 'Shipped' : 'Active' }}</span></div>
                            <div class="task-footer"><span class="due"><i class="fa-regular fa-calendar"></i> No due
                                    date</span><span class="avatar"
                                    title="{{ $task->user->name ?? 'Unassigned' }}">{{ $initials ?: 'TM' }}</span></div>
                        </article>
                    @empty
                        <div class="empty-column"><i class="fa-regular fa-circle-dot"></i><span>{{ $emptyMessage }}</span>
                        </div>
                    @endforelse
                </section>
            @endforeach
        </div>
    </main>
    <div class="drawer-backdrop" id="drawer-backdrop"></div>
    <aside class="task-drawer" id="task-drawer" aria-hidden="true">
        <div class="d-flex justify-content-between align-items-center"><span class="drawer-label">Task details</span><button
                class="drawer-close" id="drawer-close" type="button" aria-label="Close task details"><i
                    class="fa-solid fa-xmark"></i></button></div>
        <h2 class="drawer-title" id="drawer-title">Select a task</h2>
        <p class="drawer-description" id="drawer-description">Choose a task card to inspect its details.</p>
        <div class="drawer-section">
            <h3>Checklist</h3>
            <div class="activity-line"><i class="fa-regular fa-square me-2"></i> Add subtasks when this task is ready to be
                broken down.</div>
        </div>
        <div class="drawer-section">
            <h3>Activity</h3>
            <div class="activity-line"><i class="fa-regular fa-clock me-2"></i> Task activity will appear here as the team
                works.</div>
        </div>
    </aside>
@endsection

@section('scripts')
    <script>
        (() => {
            const search = document.getElementById('task-search'),
                status = document.getElementById('status-filter'),
                category = document.getElementById('category-filter'),
                cards = [...document.querySelectorAll('.task-card')];
            const filter = () => {
                const query = search.value.toLowerCase().trim();
                cards.forEach(card => {
                    const visible = (!query || card.dataset.title.includes(query)) && (status.value ===
                        'all' || card.dataset.status === status.value) && (category.value === 'all' ||
                        card.dataset.category === category.value);
                    card.classList.toggle('is-hidden', !visible);
                });
            };
            [search, status, category].forEach(control => control.addEventListener('input', filter));
            document.getElementById('clear-filters').addEventListener('click', () => {
                search.value = '';
                status.value = 'all';
                category.value = 'all';
                filter();
            });
            document.addEventListener('keydown', event => {
                if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                    event.preventDefault();
                    search.focus();
                }
            });
            const drawer = document.getElementById('task-drawer'),
                backdrop = document.getElementById('drawer-backdrop'),
                close = () => {
                    drawer.classList.remove('open');
                    backdrop.classList.remove('open');
                    drawer.setAttribute('aria-hidden', 'true');
                };
            document.querySelectorAll('.task-card').forEach(card => card.addEventListener('click', () => {
                document.getElementById('drawer-title').textContent = card.dataset.taskTitle;
                document.getElementById('drawer-description').textContent = card.dataset.taskDescription;
                drawer.classList.add('open');
                backdrop.classList.add('open');
                drawer.setAttribute('aria-hidden', 'false');
            }));
            document.getElementById('drawer-close').addEventListener('click', close);
            backdrop.addEventListener('click', close);
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') close();
            });
        })();
    </script>
    <script>
        function performeDestroy(id, reference) {
            confirmDestroy('/cms/admin/tasks/' + id, reference);
        }
    </script>
@endsection
