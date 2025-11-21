@extends('layouts.dashboard')

@section('title', 'Create Master Data')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="card-title mb-0"><i class="fas fa-plus-circle"></i> Create New Master Data</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('master.store') }}" method="POST" id="masterForm">
                        @csrf
                        
                        <!-- Master Section -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2"><i class="fas fa-file-alt"></i> Master Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Must be an existing user email from the system</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="title" class="form-label">
                                        <i class="fas fa-heading"></i> Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    <i class="fas fa-comment-alt"></i> Description
                                </label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Detail Section -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                <h5 class="mb-0"><i class="fas fa-list"></i> Detail Items</h5>
                                <button type="button" class="btn btn-sm btn-primary" onclick="addDetailRow()">
                                    <i class="fas fa-plus"></i> Add Item
                                </button>
                            </div>
                            <div id="detailsContainer">
                                <div class="detail-row card mb-3">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label class="form-label">Item Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="details[0][item_name]" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Site <span class="text-danger">*</span></label>
                                                <select class="form-select" name="details[0][site]" required>
                                                    <option value="">Choose...</option>
                                                    <option value="Batam">Batam</option>
                                                    <option value="Jakarta">Jakarta</option>
                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label">Value <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="details[0][value]" required>
                                            </div>
                                            <div class="col-md-1">
                                                <label class="form-label">&nbsp;</label>
                                                <button type="button" class="btn btn-danger w-100" onclick="removeDetailRow(this)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('master.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Save Master Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let detailIndex = 1;

function addDetailRow() {
    const container = document.getElementById('detailsContainer');
    const newRow = `
        <div class="detail-row card mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label">Item Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="details[${detailIndex}][item_name]" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Site <span class="text-danger">*</span></label>
                        <select class="form-select" name="details[${detailIndex}][site]" required>
                            <option value="">Choose...</option>
                            <option value="Batam">Batam</option>
                            <option value="Jakarta">Jakarta</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Value <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="details[${detailIndex}][value]" required>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" class="btn btn-danger w-100" onclick="removeDetailRow(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newRow);
    detailIndex++;
}

function removeDetailRow(button) {
    const detailRows = document.querySelectorAll('.detail-row');
    if (detailRows.length > 1) {
        button.closest('.detail-row').remove();
    } else {
        alert('At least one detail item is required!');
    }
}
</script>
@endsection
