@extends('layouts.dashboard')

@section('title', 'Menu Details')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-list"></i> Menu Details</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-hashtag"></i> ID</label>
                                <p class="form-control-plaintext">{{ $menu->id }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-tag"></i> Menu Name</label>
                                <p class="form-control-plaintext">{{ $menu->nama_menu }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-link"></i> Navigate URL</label>
                                <p class="form-control-plaintext">{{ $menu->navigate_url }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-sitemap"></i> Parent Menu</label>
                                <p class="form-control-plaintext">{{ $menu->parent_menu ?: 'Root Menu' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-calendar-plus"></i> Created At</label>
                                <p class="form-control-plaintext">{{ $menu->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fas fa-calendar-check"></i> Updated At</label>
                                <p class="form-control-plaintext">{{ $menu->updated_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('menu.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        <div>
                            <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-warning me-2">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this menu?')">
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
