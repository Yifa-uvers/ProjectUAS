@extends('layouts.dashboard')

@section('title', 'Create Menu')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-plus-circle"></i> Create New Menu</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('menu.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama_menu" class="form-label">
                                    <i class="fas fa-tag"></i> Menu Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('nama_menu') is-invalid @enderror" id="nama_menu" name="nama_menu" value="{{ old('nama_menu') }}" required>
                                @error('nama_menu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="navigate_url" class="form-label">
                                    <i class="fas fa-link"></i> Navigate URL <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('navigate_url') is-invalid @enderror" id="navigate_url" name="navigate_url" value="{{ old('navigate_url') }}" required>
                                @error('navigate_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="parent_menu" class="form-label">
                                <i class="fas fa-sitemap"></i> Parent Menu
                            </label>
                            <input type="text" class="form-control @error('parent_menu') is-invalid @enderror" id="parent_menu" name="parent_menu" value="{{ old('parent_menu') }}">
                            @error('parent_menu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Optional: Leave empty if this is a root menu</div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('menu.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Create Menu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
