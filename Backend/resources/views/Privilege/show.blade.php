@extends('layouts.dashboard')

@section('title', 'Privilege Details')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-eye"></i> Privilege Details</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-muted mb-3"><i class="fas fa-info-circle"></i> Basic Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th class="text-muted" style="width: 40%;">ID:</th>
                                    <td>{{ $privilege->id }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Email:</th>
                                    <td>{{ $privilege->email }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Menu:</th>
                                    <td>
                                        <span class="badge bg-info fs-6">{{ $privilege->menu->menu_name ?? 'N/A' }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Is Active:</th>
                                    <td>
                                        <span class="badge {{ $privilege->is_active == 'Y' ? 'bg-success' : 'bg-danger' }} fs-6">
                                            {{ $privilege->is_active == 'Y' ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Created At:</th>
                                    <td>{{ $privilege->created_at->format('d M Y, H:i') }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Updated At:</th>
                                    <td>{{ $privilege->updated_at->format('d M Y, H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted mb-3"><i class="fas fa-shield-alt"></i> Permissions</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="card {{ $privilege->view == 'Y' ? 'border-success' : 'border-secondary' }}">
                                        <div class="card-body text-center">
                                            <i class="fas fa-eye fa-2x {{ $privilege->view == 'Y' ? 'text-success' : 'text-secondary' }} mb-2"></i>
                                            <h6 class="card-title">View</h6>
                                            <span class="badge {{ $privilege->view == 'Y' ? 'bg-success' : 'bg-secondary' }} fs-6">
                                                {{ $privilege->view == 'Y' ? 'Allowed' : 'Denied' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card {{ $privilege->edit == 'Y' ? 'border-warning' : 'border-secondary' }}">
                                        <div class="card-body text-center">
                                            <i class="fas fa-edit fa-2x {{ $privilege->edit == 'Y' ? 'text-warning' : 'text-secondary' }} mb-2"></i>
                                            <h6 class="card-title">Edit</h6>
                                            <span class="badge {{ $privilege->edit == 'Y' ? 'bg-warning' : 'bg-secondary' }} fs-6">
                                                {{ $privilege->edit == 'Y' ? 'Allowed' : 'Denied' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card {{ $privilege->add == 'Y' ? 'border-primary' : 'border-secondary' }}">
                                        <div class="card-body text-center">
                                            <i class="fas fa-plus fa-2x {{ $privilege->add == 'Y' ? 'text-primary' : 'text-secondary' }} mb-2"></i>
                                            <h6 class="card-title">Add</h6>
                                            <span class="badge {{ $privilege->add == 'Y' ? 'bg-primary' : 'bg-secondary' }} fs-6">
                                                {{ $privilege->add == 'Y' ? 'Allowed' : 'Denied' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card {{ $privilege->delete == 'Y' ? 'border-danger' : 'border-secondary' }}">
                                        <div class="card-body text-center">
                                            <i class="fas fa-trash fa-2x {{ $privilege->delete == 'Y' ? 'text-danger' : 'text-secondary' }} mb-2"></i>
                                            <h6 class="card-title">Delete</h6>
                                            <span class="badge {{ $privilege->delete == 'Y' ? 'bg-danger' : 'bg-secondary' }} fs-6">
                                                {{ $privilege->delete == 'Y' ? 'Allowed' : 'Denied' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('privilege.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        <div>
                            <a href="{{ route('privilege.edit', $privilege->id) }}" class="btn btn-warning me-2">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('privilege.destroy', $privilege->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this privilege?')">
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
