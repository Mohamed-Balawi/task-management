@extends('cms.parent')

@section('title', 'Trashed Tasks')

@section('main-title', 'Trashed Tasks')

@section('sub-title', 'Archived Tasks')

@section('styles')

@endsection

@section('content')

    <div class="card card-info card-outline mb-4">

        <div class="card-header">
            <div class="card-title">Archived Tasks</div>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Owner</th>
                        <th>Deleted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tasks as $task)
                        <tr>
                            <td>{{ $task->id }}</td>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->category->name ?? '' }}</td>
                            <td>
                                @if ($task->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td>{{ $task->user->name ?? '' }}</td>
                            <td>{{ $task->deleted_at }}</td>

                            <td>
                                <div class="actions">

                                    {{-- Restore --}}
                                    <button class="action-btn show" onclick="restoreTask({{ $task->id }})">
                                        <i class="fas fa-undo"></i>
                                    </button>

                                    {{-- Force Delete --}}
                                    <button class="action-btn delete" onclick="forceDeleteTask({{ $task->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No archived tasks</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

@endsection

@section('scripts')
    <script>
        function restoreTask(id) {
            confirmDestroy('/cms/admin/tasks/' + id + '/restore', "Data restored successfully");
        }

        function forceDeleteTask(id) {
            confirmDestroy('/cms/admin/tasks/' + id + '/force-delete', "Data deleted permanently");
        }
    </script>
@endsection
