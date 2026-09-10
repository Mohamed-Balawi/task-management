@extends('cms.parent')

@section('title', 'Show User')

@section('main-title', 'Show User')

@section('sub-title', 'Show User')

@section('content')
    <div class="card card-info card-outline mb-4">
        <div class="card-header">
            <div class="card-title">User Details</div>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" value="{{ $user->name }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <input type="text" class="form-control" value="{{ $user->status ?? 'active' }}" disabled>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Created At</label>
                    <input type="text" class="form-control" value="{{ $user->created_at }}" disabled>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <a href="{{ route('users.index') }}" class="btn btn-info">Go Back</a>
        </div>
    </div>
@endsection
