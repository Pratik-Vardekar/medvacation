@extends('layouts.admin')

@section('title', 'Edit Service')

@section('content')
    <div class="container-fluid">
        <div class="page-title-head d-flex align-items-center justify-content-between mb-3">
            <h4 class="page-main-title m-0">Edit Service</h4>
            <a href="{{ route('admin.services.index') }}" class="btn btn-light">
                <i class="ti ti-arrow-left me-1"></i> Back to Services
            </a>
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
                <h5 class="card-title mb-0">Update Service Details</h5>
            </div>

            <div class="card-body">
                <form class="row g-3" action="{{ route('admin.services.update', $service->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Service Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control"
                            value="{{ old('title', $service->title) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Display Order (Sr No)</label>
                        <input type="number" name="sr_no" class="form-control"
                            value="{{ old('sr_no', $service->sr_no) }}" min="1">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ $service->is_active ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$service->is_active ? 'selected' : '' }}>Hidden</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="3" required>{{ old('description', $service->description) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Action Link / URL</label>
                        <input type="text" name="link" class="form-control" value="{{ old('link', $service->link) }}"
                            placeholder="e.g. /services or #">
                    </div>

                    <div class="col-md-6"></div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Change Image</label>
                        <small class="text-muted d-block mb-2">Recommended size: 600 × 450 px (Leave blank to keep
                            existing)</small>
                        <input type="file" name="image" accept="image/*" onchange="previewImage(event)"
                            class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Current Image</label><br>
                        <img id="preview-image" src="{{ $service->image_url }}" height="110"
                            style="border-radius:10px; object-fit:cover;" alt="{{ $service->title }}"
                            onerror="this.onerror=null; this.src='{{ asset('frontend/images/services/medical-tourism.jpg') }}';">
                    </div>

                    <div class="col-12 d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.services.index') }}" class="btn btn-light">Back</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-1"></i> Update Service
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            let reader = new FileReader();
            reader.onload = function() {
                document.getElementById('preview-image').src = reader.result;
            };
            if (event.target.files && event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
@endsection
