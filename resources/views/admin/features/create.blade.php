@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="page-title-head d-flex align-items-center mb-3">
            <div class="flex-grow-1">
                <h4 class="page-main-title m-0">Add Feature / Service</h4>
            </div>
            <div>
                <a href="{{ route('admin.features.index') }}" class="btn btn-light">
                    <i class="ti ti-arrow-left me-1"></i> Back to Features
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

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Feature Details</h4>
                    </div>

                    <div class="card-body">
                        <form class="row g-3" action="{{ route('admin.features.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <!-- Title -->
                            <div class="col-md-6">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                                    placeholder="e.g. Top Doctors" required>
                            </div>

                            <!-- Serial No -->
                            <div class="col-md-6">
                                <label class="form-label">Serial No / Display Order</label>
                                <input type="number" name="sr_no" class="form-control"
                                    value="{{ old('sr_no', $nextSrNo ?? 1) }}" min="1">
                                <small class="text-muted">Determines the order in which features are displayed</small>
                            </div>

                            <!-- Description / Subtitle -->
                            <div class="col-md-12">
                                <label class="form-label">Short Description / Subtitle <span
                                        class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" rows="3" placeholder="e.g. Expert Medical Care" required>{{ old('description') }}</textarea>
                            </div>

                            <!-- Icon Upload -->
                            <div class="col-md-6">
                                <label class="form-label">Feature Icon <span class="text-danger">*</span></label>
                                <small class="text-muted d-block mb-2">
                                    Recommended: PNG / SVG / WebP with transparent background, ~100 × 100 px
                                </small>
                                <input type="file" name="icon" accept="image/*" onchange="previewImage(event)"
                                    class="form-control" required>
                            </div>

                            <!-- Icon Preview -->
                            <div class="col-md-6">
                                <label class="form-label">Icon Preview</label><br>
                                <div class="p-2 border rounded d-inline-block bg-light"
                                    style="min-width: 90px; min-height: 90px; text-align: center;">
                                    <img id="preview-image" src="{{ asset('frontend/images/icons/care.png') }}"
                                        height="70" style="object-fit: contain; max-width: 100%;" alt="Preview">
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="col-12 d-flex justify-content-between mt-4">
                                <a href="{{ route('admin.features.index') }}" class="btn btn-light">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-plus me-1"></i> Save Feature
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            let reader = new FileReader();
            reader.onload = function() {
                document.getElementById('preview-image').src = reader.result;
            }
            if (event.target.files && event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
@endsection
