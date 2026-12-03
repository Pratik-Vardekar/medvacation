@extends('layouts.admin')

@section('title', 'Add Affiliation Image')

@section('content')
    <div class="container-fluid">
        <div
            class="page-title-head d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between mb-3 gap-2">
            <div>
                <h4 class="page-main-title m-0">Add Affiliation / Accreditation Image</h4>
            </div>
            <div>
                <a href="{{ route('admin.affiliations.index') }}" class="btn btn-light">
                    <i class="ti ti-arrow-left me-1"></i> Back to Gallery
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">Affiliation Image Details</h5>
            </div>

            <div class="card-body">
                <form class="row g-3" action="{{ route('admin.affiliations.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold">Display Order (Sr No)</label>
                        <input type="number" name="sr_no" class="form-control" value="{{ old('sr_no', $nextSrNo ?? 1) }}"
                            min="1">
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold">Gallery Card Size</label>
                        <select name="layout_size" class="form-select">
                            <option value="normal" {{ old('layout_size') === 'normal' ? 'selected' : '' }}>Normal (Standard
                                Grid)</option>
                            <option value="large" {{ old('layout_size') === 'large' ? 'selected' : '' }}>Large (Featured
                                Block)</option>
                            <option value="wide" {{ old('layout_size') === 'wide' ? 'selected' : '' }}>Wide (2-Column
                                Span)</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" selected>Active</option>
                            <option value="0">Hidden</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Title / Alt Description</label>
                        <input type="text" name="title" class="form-control"
                            value="{{ old('title', 'MED VACATION affiliation') }}"
                            placeholder="e.g. MED VACATION affiliation">
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="border rounded-3 p-3 bg-light h-100">
                            <label class="form-label fw-semibold">Upload Image <span class="text-danger">*</span></label>
                            <input type="file" name="image" accept="image/*" onchange="previewImage(event)"
                                class="form-control" required>
                            <small class="text-muted d-block mt-1">Allowed: JPG, JPEG, PNG, WebP (up to 5MB)</small>

                            <div class="mt-3">
                                <label class="form-label small fw-semibold text-muted mb-1">Preview</label>
                                <div class="rounded overflow-hidden border bg-white text-center p-2">
                                    <img id="preview-image" src="{{ asset('frontend/images/affiliations/10.jpeg') }}"
                                        class="img-fluid rounded" style="max-height: 200px; object-fit: cover;"
                                        alt="Preview">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-flex flex-column-reverse flex-sm-row justify-content-between gap-2 mt-4">
                        <a href="{{ route('admin.affiliations.index') }}" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="ti ti-plus me-1"></i> Save Image
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            if (event.target.files && event.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function() {
                    document.getElementById('preview-image').src = reader.result;
                };
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
@endsection
