@extends('layouts.dashboard')

@section('title', 'Edit User Login')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-user-edit"></i> Edit User Login</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('userlogin.update', $userLogin->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label">
                                    <i class="fas fa-user"></i> Username <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $userLogin->username) }}" required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="pc_name" class="form-label">
                                    <i class="fas fa-desktop"></i> PC Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('pc_name') is-invalid @enderror" id="pc_name" name="pc_name" value="{{ old('pc_name', $userLogin->pc_name) }}" required>
                                @error('pc_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="is_active" class="form-label">
                                    <i class="fas fa-toggle-on"></i> Is Active <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active" required>
                                    <option value="">Select Status</option>
                                    <option value="Y" {{ old('is_active', $userLogin->is_active) == 'Y' ? 'selected' : '' }}>Active</option>
                                    <option value="N" {{ old('is_active', $userLogin->is_active) == 'N' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="level" class="form-label">
                                    <i class="fas fa-crown"></i> Level <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('level') is-invalid @enderror" id="level" name="level" required>
                                    <option value="">Select Level</option>
                                    <option value="User" {{ old('level', $userLogin->level) == 'User' ? 'selected' : '' }}>User</option>
                                    <option value="Admin" {{ old('level', $userLogin->level) == 'Admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                @error('level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $userLogin->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('userlogin.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Update User Login
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
