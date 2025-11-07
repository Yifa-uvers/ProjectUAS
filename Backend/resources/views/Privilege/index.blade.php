@extends('layouts.dashboard')

@section('title', 'Privilege Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-key"></i> Privilege Management</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Privilege List</h5>
                        <a href="{{ route('privilege.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Add New Privilege
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="fas fa-hashtag"></i> ID</th>
                                    <th><i class="fas fa-envelope"></i> Email</th>
                                    <th><i class="fas fa-list"></i> Menu</th>
                                    <th><i class="fas fa-toggle-on"></i> Active</th>
                                    <th><i class="fas fa-eye"></i> View</th>
                                    <th><i class="fas fa-edit"></i> Edit</th>
                                    <th><i class="fas fa-plus"></i> Add</th>
                                    <th><i class="fas fa-trash"></i> Delete</th>
                                    <th><i class="fas fa-cogs"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($privileges ?? [] as $privilege)
                                    <tr>
                                        <td>{{ $privilege->id }}</td>
                                        <td>{{ $privilege->email }}</td>
                                        <td>
                                            <span class="badge bg-info fs-6">{{ $privilege->menu->nama_menu ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $privilege->is_active == 'Y' ? 'bg-success' : 'bg-danger' }} fs-6">
                                                {{ $privilege->is_active == 'Y' ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $privilege->view == 'Y' ? 'bg-success' : 'bg-secondary' }} fs-6">
                                                {{ $privilege->view }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $privilege->edit == 'Y' ? 'bg-warning' : 'bg-secondary' }} fs-6">
                                                {{ $privilege->edit }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $privilege->add == 'Y' ? 'bg-primary' : 'bg-secondary' }} fs-6">
                                                {{ $privilege->add }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $privilege->delete == 'Y' ? 'bg-danger' : 'bg-secondary' }} fs-6">
                                                {{ $privilege->delete }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('privilege.show', $privilege->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('privilege.edit', $privilege->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('privilege.destroy', $privilege->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this privilege?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <i class="fas fa-key fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No privileges found.</p>
                                            <a href="{{ route('privilege.create') }}" class="btn btn-primary">Create First Privilege</a>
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
