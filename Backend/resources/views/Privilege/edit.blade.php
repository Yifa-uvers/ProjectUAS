@extends('layouts.dashboard')

@section('title', 'Edit Privilege')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="card-title mb-0"><i class="fas fa-edit"></i> Edit Privilege</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('privilege.update', $privilege->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $privilege->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Must be an existing user email from the system</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="allowed_menu" class="form-label">
                                    <i class="fas fa-list"></i> Allowed Menu <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('allowed_menu') is-invalid @enderror" id="allowed_menu" name="allowed_menu" required>
                                    <option value="">Choose a menu...</option>
                                    @foreach($menus as $menu)
                                        <option value="{{ $menu->id }}" {{ old('allowed_menu', $privilege->allowed_menu) == $menu->id ? 'selected' : '' }}>
                                            {{ $menu->menu_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('allowed_menu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="is_active" class="form-label">
                                    <i class="fas fa-toggle-on"></i> Is Active <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active" required>
                                    <option value="">Choose status...</option>
                                    <option value="Y" {{ old('is_active', $privilege->is_active) == 'Y' ? 'selected' : '' }}>Yes (Y)</option>
                                    <option value="N" {{ old('is_active', $privilege->is_active) == 'N' ? 'selected' : '' }}>No (N)</option>
                                </select>
                                @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="view" class="form-label">
                                    <i class="fas fa-eye"></i> View Permission <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('view') is-invalid @enderror" id="view" name="view" required>
                                    <option value="Y" {{ old('view', $privilege->view) == 'Y' ? 'selected' : '' }}>Yes (Y)</option>
                                    <option value="N" {{ old('view', $privilege->view) == 'N' ? 'selected' : '' }}>No (N)</option>
                                </select>
                                @error('view')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="edit" class="form-label">
                                    <i class="fas fa-edit"></i> Edit Permission <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('edit') is-invalid @enderror" id="edit" name="edit" required>
                                    <option value="Y" {{ old('edit', $privilege->edit) == 'Y' ? 'selected' : '' }}>Yes (Y)</option>
                                    <option value="N" {{ old('edit', $privilege->edit) == 'N' ? 'selected' : '' }}>No (N)</option>
                                </select>
                                @error('edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="add" class="form-label">
                                    <i class="fas fa-plus"></i> Add Permission <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('add') is-invalid @enderror" id="add" name="add" required>
                                    <option value="Y" {{ old('add', $privilege->add) == 'Y' ? 'selected' : '' }}>Yes (Y)</option>
                                    <option value="N" {{ old('add', $privilege->add) == 'N' ? 'selected' : '' }}>No (N)</option>
                                </select>
                                @error('add')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="delete" class="form-label">
                                    <i class="fas fa-trash"></i> Delete Permission <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('delete') is-invalid @enderror" id="delete" name="delete" required>
                                    <option value="Y" {{ old('delete', $privilege->delete) == 'Y' ? 'selected' : '' }}>Yes (Y)</option>
                                    <option value="N" {{ old('delete', $privilege->delete) == 'N' ? 'selected' : '' }}>No (N)</option>
                                </select>
                                @error('delete')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('privilege.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Update Privilege
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
