@extends('layouts.dashboard')

@section('title', 'Edit Master Data')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="card-title mb-0"><i class="fas fa-edit"></i> Edit Master Data</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('master.update', $master->id) }}" method="POST" id="masterForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Master Section -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2"><i class="fas fa-file-alt"></i> Master Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $master->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="title" class="form-label">
                                        <i class="fas fa-heading"></i> Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $master->title) }}" required>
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
                                          id="description" name="description" rows="3">{{ old('description', $master->description) }}</textarea>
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
                                @foreach($master->details as $index => $detail)
                                <div class="detail-row card mb-3">
                                    <div class="card-body">
                                        <input type="hidden" name="details[{{ $index }}][id]" value="{{ $detail->id }}">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label class="form-label">Item Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="details[{{ $index }}][item_name]" 
                                                       value="{{ $detail->item_name }}" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Site <span class="text-danger">*</span></label>
                                                <select class="form-select" name="details[{{ $index }}][site]" required>
                                                    <option value="Batam" {{ $detail->site == 'Batam' ? 'selected' : '' }}>Batam</option>
                                                    <option value="Jakarta" {{ $detail->site == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label">Value <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="details[{{ $index }}][value]" 
                                                       value="{{ $detail->value }}" required>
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
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('master.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Update Master Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let detailIndex = {{ $master->details->count() }};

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
