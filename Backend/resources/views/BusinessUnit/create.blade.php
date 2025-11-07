@extends('layouts.dashboard')

@section('title', 'Create Business Unit')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-plus-circle"></i> Create New Business Unit</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('businessunit.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="site" class="form-label">
                                    <i class="fas fa-map-marker-alt"></i> Site <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('site') is-invalid @enderror" id="site" name="site" required>
                                    <option value="">Choose a site...</option>
                                    <option value="Batam" {{ old('site') == 'Batam' ? 'selected' : '' }}>Batam</option>
                                    <option value="Jakarta" {{ old('site') == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                                </select>
                                @error('site')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="default_is_active" class="form-label">
                                    <i class="fas fa-toggle-on"></i> Default Active <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('default_is_active') is-invalid @enderror" id="default_is_active" name="default_is_active" required>
                                    <option value="">Choose status...</option>
                                    <option value="T" {{ old('default_is_active') == 'T' ? 'selected' : '' }}>Active (T)</option>
                                    <option value="F" {{ old('default_is_active') == 'F' ? 'selected' : '' }}>Inactive (F)</option>
                                </select>
                                @error('default_is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Must be an existing user email from the system</div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('businessunit.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Create Business Unit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
