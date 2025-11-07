@extends('layouts.dashboard')

@section('title', 'Region Details')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-eye"></i> Region Details</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-muted mb-3"><i class="fas fa-info-circle"></i> Basic Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th class="text-muted" style="width: 40%;">ID:</th>
                                    <td>{{ $region->id }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Email:</th>
                                    <td>{{ $region->email }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Allowed Site:</th>
                                    <td>
                                        <span class="badge {{ $region->allowed_site == 'Jakarta' ? 'bg-info' : 'bg-secondary' }} fs-6">
                                            {{ $region->allowed_site }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Allowed DB:</th>
                                    <td>
                                        <span class="badge bg-primary fs-6">{{ $region->allowed_db }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Created At:</th>
                                    <td>{{ $region->created_at->format('d M Y, H:i') }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Updated At:</th>
                                    <td>{{ $region->updated_at->format('d M Y, H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted mb-3"><i class="fas fa-link"></i> Related Information</h5>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title"><i class="fas fa-user"></i> Associated User</h6>
                                    <p class="card-text">
                                        <strong>Email:</strong> {{ $region->email }}<br>
                                        <small class="text-muted">This region is linked to the user with this email address.</small>
                                    </p>
                                </div>
                            </div>
                            <div class="card bg-light mt-3">
                                <div class="card-body">
                                    <h6 class="card-title"><i class="fas fa-server"></i> Database Access</h6>
                                    <p class="card-text">
                                        <strong>Allowed Site:</strong> {{ $region->allowed_site }}<br>
                                        <strong>Database ID:</strong> {{ $region->allowed_db }}<br>
                                        <small class="text-muted">This user has access to the specified database on the selected site.</small>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('region.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        <div>
                            <a href="{{ route('region.edit', $region->id) }}" class="btn btn-warning me-2">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('region.destroy', $region->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this region?')">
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
