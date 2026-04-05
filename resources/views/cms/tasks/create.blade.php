@extends('cms.parent')

@section('title', 'Create Task')

@section('main-title', 'Create Task')

@section('sub-title', 'Create Task')

@section('styles')

@endsection

@section('content')

    <div class="card card-info card-outline mb-4">

        <div class="card-header">
            <div class="card-title">Create New Task</div>
        </div>

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-control" id="category_id" name="category_id" required>
                            <option value="">Choose Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description"></textarea>
                    </div>

                </div>

            </div>

            <div class="card-footer">
                <a href="{{ route('tasks.index') }}" class="btn btn-info" type="submit">Back</a>
                <button class="btn btn-info" type="button" onclick="performStore()">Save</button>
            </div>

        </form>

    </div>

@endsection

@section('scripts')
    <script>
        function performStore() {
            let formData = new FormData();
            formData.append('title', document.getElementById('title').value);
            formData.append('status', document.getElementById('status').value);
            formData.append('category_id', document.getElementById('category_id').value);
            formData.append('description', document.getElementById('description').value);

            store('/cms/admin/tasks', formData);
        }
    </script>
@endsection
