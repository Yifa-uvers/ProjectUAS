@extends('layouts.dashboard')

@section('title', 'Business Unit Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-building"></i> Business Unit Management</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Business Unit List</h5>
                        <a href="{{ route('businessunit.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Add New Business Unit
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="fas fa-hashtag"></i> ID</th>
                                    <th><i class="fas fa-map-marker-alt"></i> Site</th>
                                    <th><i class="fas fa-toggle-on"></i> Default Active</th>
                                    <th><i class="fas fa-envelope"></i> Email</th>
                                    <th><i class="fas fa-cogs"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($businessUnits ?? [] as $businessUnit)
                                    <tr>
                                        <td>{{ $businessUnit->id }}</td>
                                        <td>
                                            <span class="badge {{ $businessUnit->site == 'Jakarta' ? 'bg-info' : 'bg-secondary' }} fs-6">
                                                {{ $businessUnit->site }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $businessUnit->default_is_active == 'T' ? 'bg-success' : 'bg-danger' }} fs-6">
                                                {{ $businessUnit->default_is_active == 'T' ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>{{ $businessUnit->email }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('businessunit.show', $businessUnit->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('businessunit.edit', $businessUnit->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('businessunit.destroy', $businessUnit->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this business unit?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="fas fa-building fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No business units found.</p>
                                            <a href="{{ route('businessunit.create') }}" class="btn btn-primary">Create First Business Unit</a>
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
