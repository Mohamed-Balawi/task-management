@extends('cms.parent')

@section('title', 'Tasks')

@section('main-title', 'Tasks')

@section('sub-title', 'Tasks List')

@section('styles')
    <style>
        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            color: white;
            text-decoration: none;
        }

        .action-btn.delete {
            background: #e74c3c;
        }

        .action-btn.edit {
            background: #3498db;
        }

        .action-btn.show {
            background: #2ecc71;
        }

        .action-btn:hover {
            opacity: 0.85;
            transform: scale(1.05);
            transition: 0.2s;
        }
    </style>
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">

            <!-- 🔥 زر عرض المحذوف -->
            <a href="{{ route('tasks.trashed') }}" class="btn btn-dark mb-2">
                View Deleted Tasks
            </a>

            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Tasks List</h3>
                        </div>

                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">ID</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>User</th>
                                        <th>Status</th>
                                        <th style="width: 40px">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($tasks as $task)
                                        <tr class="align-middle">
                                            <td>{{ $task->id }}</td>
                                            <td>{{ $task->title }}</td>
                                            <td>{{ $task->category->name }}</td>
                                            <td>{{ $task->user->name }}</td>
                                            <td>
                                                @if ($task->status == 'completed')
                                                    <span class="badge bg-success">Completed</span>
                                                @else
                                                    <span class="badge bg-warning">Pending</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="actions">

                                                    <button class="action-btn delete"
                                                        onclick="performeDestroy({{ $task->id }}, this)">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>

                                                    <a href="{{ route('tasks.edit', $task->id) }}" class="action-btn edit">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </a>

                                                    <a href="{{ route('tasks.show', $task->id) }}" class="action-btn show">
                                                        <i class="fa-solid fa-eye"></i>
                                                    </a>

                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer clearfix">
                            <ul class="pagination pagination-sm m-0 float-end">
                                <li class="page-item">
                                    <a class="page-link" href="#">&laquo;</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">1</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">2</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">3</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">&raquo;</a>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('scripts')
        <script>
            function performeDestroy(id, reference) {
                confirmDestroy('/cms/admin/tasks/' + id, reference);
            }
        </script>
    @endsection
