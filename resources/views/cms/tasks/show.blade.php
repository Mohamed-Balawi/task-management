@extends('cms.parent')

@section('title', 'Show Task')

@section('main-title', 'Show Task')

@section('sub-title', 'Show Task')

@section('styles')

@endsection

@section('content')

    <div class="card card-info card-outline mb-4">

        <div class="card-header">
            <div class="card-title">Task Details</div>
        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" value="{{ $task->title }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <input type="text" class="form-control" value="{{ $task->status }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <input type="text" class="form-control" value="{{ $task->category->name ?? '' }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Owner</label>
                    <input type="text" class="form-control" value="{{ $task->user->name ?? '' }}" disabled>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" rows="3" disabled>{{ $task->description }}</textarea>
                </div>

            </div>

        </div>

        <div class="card-footer">
            <a href="{{ route('tasks.index') }}" class="btn btn-info">Go Back</a>
        </div>

    </div>

@endsection

@section('scripts')

@endsection
