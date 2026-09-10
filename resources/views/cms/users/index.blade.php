@extends('cms.parent')

@section('title', 'Users')

@section('main-title', 'Users')

@section('sub-title', 'Users List')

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
            border: none;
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
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">Users List</h3>
                            <a href="{{ route('users.create') }}" class="btn btn-info btn-sm">Add User</a>
                        </div>

                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th style="width: 40px">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($users as $user)
                                        <tr class="align-middle">
                                            <td>{{ $user->id }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                @if (($user->status ?? 'active') === 'active')
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="actions">
                                                    <button class="action-btn delete"
                                                        onclick="performDestroy({{ $user->id }}, this)">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>

                                                    <a href="{{ route('users.edit', $user->id) }}" class="action-btn edit">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </a>

                                                    <a href="{{ route('users.show', $user->id) }}" class="action-btn show">
                                                        <i class="fa-solid fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function performDestroy(id, reference) {
            confirmDestroy('/cms/admin/users/' + id, reference);
        }
    </script>
@endsection
