@extends('layouts.dashboard')

@section('title', 'User Login Details')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-user"></i> User Login Details</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-hashtag"></i> ID</label>
                                <p class="form-control-plaintext">{{ $userLogin->id }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-user"></i> Username</label>
                                <p class="form-control-plaintext">{{ $userLogin->username }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-desktop"></i> PC Name</label>
                                <p class="form-control-plaintext">{{ $userLogin->pc_name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-toggle-on"></i> Is Active</label>
                                <p class="form-control-plaintext">
                                    <span class="badge {{ $userLogin->is_active == 'Y' ? 'bg-success' : 'bg-danger' }} fs-6">
                                        {{ $userLogin->is_active == 'Y' ? 'Active' : 'Inactive' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-crown"></i> Level</label>
                                <p class="form-control-plaintext">
                                    <span class="badge {{ $userLogin->level == 'Admin' ? 'bg-warning' : 'bg-info' }} fs-6">
                                        {{ $userLogin->level }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-envelope"></i> Email</label>
                                <p class="form-control-plaintext">{{ $userLogin->email }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-calendar-plus"></i> Created At</label>
                                <p class="form-control-plaintext">{{ $userLogin->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-calendar-check"></i> Updated At</label>
                                <p class="form-control-plaintext">{{ $userLogin->updated_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('userlogin.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        <div>
                            <a href="{{ route('userlogin.edit', $userLogin->id) }}" class="btn btn-warning me-2">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('userlogin.destroy', $userLogin->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
