@extends('layouts.dashboard')

@section('title', 'Edit Region')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="card-title mb-0"><i class="fas fa-edit"></i> Edit Region</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('region.update', $region->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $region->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Must be an existing user email from the system</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="allowed_site" class="form-label">
                                    <i class="fas fa-map-marker-alt"></i> Allowed Site <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('allowed_site') is-invalid @enderror" id="allowed_site" name="allowed_site" required>
                                    <option value="">Choose a site...</option>
                                    <option value="Batam" {{ old('allowed_site', $region->allowed_site) == 'Batam' ? 'selected' : '' }}>Batam</option>
                                    <option value="Jakarta" {{ old('allowed_site', $region->allowed_site) == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                                </select>
                                @error('allowed_site')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="allowed_db" class="form-label">
                                <i class="fas fa-database"></i> Allowed DB <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control @error('allowed_db') is-invalid @enderror" id="allowed_db" name="allowed_db" value="{{ old('allowed_db', $region->allowed_db) }}" required min="0">
                            @error('allowed_db')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Enter the database number (integer value)</div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('region.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Update Region
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
