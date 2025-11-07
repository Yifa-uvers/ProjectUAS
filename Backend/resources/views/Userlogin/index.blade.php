@extends('layouts.dashboard')

@section('title', 'User Login Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-users"></i> User Login Management</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">User Login List</h5>
                        <a href="{{ route('userlogin.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Add New User
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="fas fa-hashtag"></i> ID</th>
                                    <th><i class="fas fa-user"></i> Username</th>
                                    <th><i class="fas fa-desktop"></i> PC Name</th>
                                    <th><i class="fas fa-toggle-on"></i> Active</th>
                                    <th><i class="fas fa-user-tag"></i> Level</th>
                                    <th><i class="fas fa-envelope"></i> Email</th>
                                    <th><i class="fas fa-cogs"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($userLogins ?? [] as $userLogin)
                                    <tr>
                                        <td>{{ $userLogin->id }}</td>
                                        <td>{{ $userLogin->username }}</td>
                                        <td>{{ $userLogin->pc_name }}</td>
                                        <td>
                                            <span class="badge {{ $userLogin->is_active == 'Y' ? 'bg-success' : 'bg-danger' }} fs-6">
                                                {{ $userLogin->is_active == 'Y' ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $userLogin->level == 'Admin' ? 'bg-danger' : 'bg-info' }} fs-6">
                                                {{ $userLogin->level }}
                                            </span>
                                        </td>
                                        <td>{{ $userLogin->email }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('userlogin.show', $userLogin->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('userlogin.edit', $userLogin->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('userlogin.destroy', $userLogin->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this user?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No users found.</p>
                                            <a href="{{ route('userlogin.create') }}" class="btn btn-primary">Create First User</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
