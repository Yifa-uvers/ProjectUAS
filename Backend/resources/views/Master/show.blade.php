@extends('layouts.dashboard')

@section('title', 'Master Detail')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Master Info Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-info-circle"></i> Master Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">ID:</th>
                                    <td>{{ $master->id }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $master->email }}</td>
                                </tr>
                                <tr>
                                    <th>Title:</th>
                                    <td><strong>{{ $master->title }}</strong></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">Created At:</th>
                                    <td>{{ $master->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated At:</th>
                                    <td>{{ $master->updated_at->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Total Items:</th>
                                    <td><span class="badge bg-info">{{ $master->details->count() }}</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    @if($master->description)
                    <div class="row">
                        <div class="col-12">
                            <hr>
                            <h6>Description:</h6>
                            <p class="text-muted">{{ $master->description }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Details Card -->
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0"><i class="fas fa-list"></i> Detail Items</h4>
                    <a href="{{ route('master.edit', $master->id) }}" class="btn btn-light btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Item Name</th>
                                    <th>Site</th>
                                    <th>Value</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($master->details as $detail)
                                <tr>
                                    <td>{{ $detail->id }}</td>
                                    <td>{{ $detail->item_name }}</td>
                                    <td>
                                        <span class="badge {{ $detail->site == 'Batam' ? 'bg-primary' : 'bg-success' }}">
                                            {{ $detail->site }}
                                        </span>
                                    </td>
                                    <td>{{ $detail->value }}</td>
                                    <td>{{ $detail->created_at->format('d M Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>No detail items found.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('master.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <a href="{{ route('master.edit', $master->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Master
                </a>
                <form action="{{ route('master.destroy', $master->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this master and all its details?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Master
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
