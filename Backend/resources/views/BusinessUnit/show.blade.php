@extends('layouts.dashboard')

@section('title', 'Business Unit Details')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-eye"></i> Business Unit Details</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-muted mb-3"><i class="fas fa-info-circle"></i> Basic Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th class="text-muted" style="width: 40%;">ID:</th>
                                    <td>{{ $businessUnit->id }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Site:</th>
                                    <td>
                                        <span class="badge {{ $businessUnit->site == 'Jakarta' ? 'bg-info' : 'bg-secondary' }} fs-6">
                                            {{ $businessUnit->site }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Default Active:</th>
                                    <td>
                                        <span class="badge {{ $businessUnit->default_is_active == 'T' ? 'bg-success' : 'bg-danger' }} fs-6">
                                            {{ $businessUnit->default_is_active == 'T' ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Email:</th>
                                    <td>{{ $businessUnit->email }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Created At:</th>
                                    <td>{{ $businessUnit->created_at->format('d M Y, H:i') }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Updated At:</th>
                                    <td>{{ $businessUnit->updated_at->format('d M Y, H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted mb-3"><i class="fas fa-link"></i> Related Information</h5>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title"><i class="fas fa-user"></i> Associated User</h6>
                                    <p class="card-text">
                                        <strong>Email:</strong> {{ $businessUnit->email }}<br>
                                        <small class="text-muted">This business unit is linked to the user with this email address.</small>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('businessunit.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        <div>
                            <a href="{{ route('businessunit.edit', $businessUnit->id) }}" class="btn btn-warning me-2">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('businessunit.destroy', $businessUnit->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this business unit?')">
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
