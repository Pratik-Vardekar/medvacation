@extends('layouts.admin')

@section('title', 'Edit Slider')

@section('content')
    <div class="container-fluid">
        <div
            class="page-title-head d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between mb-3 gap-2">
            <div>
                <h4 class="page-main-title m-0">Edit Slider / Banner</h4>
                <p class="text-muted mb-0 small">Manage hero banner image, background image, headline, and action buttons</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 p-4">
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">
                    <i class="ti ti-arrow-left me-1"></i> Dashboard
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ti ti-circle-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (isset($sliders) && $sliders->count() > 1)
            <div class="card mb-3">
                <div class="card-body py-2 px-3 d-flex flex-wrap align-items-center gap-2">
                    <span class="small fw-semibold text-muted me-1">Select Slide:</span>
                    @foreach ($sliders as $item)
                        <a href="{{ route('admin.slider.edit', $item->id) }}"
                            class="btn btn-sm {{ $item->id === $slider->id ? 'btn-primary' : 'btn-outline-primary' }}">
                            Slide #{{ $item->sr_no }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Form -->
        <div class="row P-2">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h4 class="card-title mb-0">Update Slider Banner</h4>
                    </div>

                    <div class="card-body">
                        <form class="row g-3" method="POST" action="{{ route('admin.slider.update', $slider->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Sr No -->
                            <div class="col-12 col-md-6 col-lg-4">
                                <label class="form-label fw-semibold">Sr No</label>
                                <input type="number" name="sr_no" value="{{ old('sr_no', $slider->sr_no) }}"
                                    min="1" class="form-control @error('sr_no') is-invalid @enderror" required>
                                @error('sr_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <div class="row g-3">
                                    <!-- Hero Background Image + Preview -->
                                    <div class="col-12 col-md-6">
                                        <div
                                            class="border rounded-3 p-3 bg-light h-100 d-flex flex-column justify-content-between">
                                            <div>
                                                <label class="form-label fw-semibold">Change Hero Background Image</label>
                                                <input type="file" name="bg_image" accept="image/*"
                                                    onchange="previewBgImage(event)"
                                                    class="form-control @error('bg_image') is-invalid @enderror">
                                                <small class="text-muted d-block mt-1">
                                                    Background behind hero section (Recommended: 1920 × 1080 px)
                                                </small>
                                                @error('bg_image')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mt-3">
                                                <label class="form-label small fw-semibold text-muted mb-1">Background Image
                                                    Preview</label>
                                                <div class="rounded overflow-hidden border bg-white">
                                                    <img id="preview-bg-image" src="{{ $slider->bg_image_url }}"
                                                        class="img-fluid w-100 d-block"
                                                        style="max-height: 180px; object-fit: cover;"
                                                        alt="Hero Background Preview"
                                                        onerror="this.onerror=null; this.src='{{ asset('frontend/images/banner-bg.jpg') }}';">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Banner Image + Preview -->
                                    <div class="col-12 col-md-6">
                                        <div
                                            class="border rounded-3 p-3 bg-light h-100 d-flex flex-column justify-content-between">
                                            <div>
                                                <label class="form-label fw-semibold">Change Banner Image</label>
                                                <input type="file" name="image" accept="image/*"
                                                    onchange="previewImage(event)"
                                                    class="form-control @error('image') is-invalid @enderror">
                                                <small class="text-muted d-block mt-1">
                                                    Foreground hero image (Recommended: 1920 × 900 px)
                                                </small>
                                                @error('image')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mt-3">
                                                <label class="form-label small fw-semibold text-muted mb-1">Banner Image
                                                    Preview</label>
                                                <div class="rounded overflow-hidden border bg-white">
                                                    <img id="preview-image" src="{{ $slider->image_url }}"
                                                        class="img-fluid w-100 d-block"
                                                        style="max-height: 180px; object-fit: cover;" alt="Banner Preview"
                                                        onerror="this.onerror=null; this.src='{{ asset('frontend/images/banner.jpg') }}';">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Optional Hero Content Section -->
                            <div class="col-12 mt-3">
                                <div class="border rounded-3 p-3 bg-light">
                                    <h5 class="fw-bold text-primary mb-1">
                                        <i class="ti ti-typography me-1"></i> Hero Text & Buttons (Optional)
                                    </h5>
                                    <p class="text-muted small mb-3">Leave blank to use Med Vacation's default hero headline
                                        and buttons.</p>

                                    <div class="row g-3">
                                        <!-- Heading Title -->
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Hero Title / Headline</label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ old('title', $slider->title) }}"
                                                placeholder="e.g. Connecting <span class='curtainLeft reveal-left'>international patients</span> with India's trusted healthcare excellence.">
                                            <small class="text-muted">Supports HTML tags like <code>&lt;span&gt;</code> and
                                                <code>&lt;br&gt;</code></small>
                                        </div>

                                        <!-- Description -->
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Hero Description</label>
                                            <textarea name="description" class="form-control" rows="3"
                                                placeholder="e.g. From expert consultations to complete medical travel assistance...">{{ old('description', $slider->description) }}</textarea>
                                        </div>

                                        <!-- Button 1 -->
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-semibold">Button 1 Text</label>
                                            <input type="text" name="btn_text_1" class="form-control"
                                                value="{{ old('btn_text_1', $slider->btn_text_1) }}"
                                                placeholder="e.g. Get Free Consultation">
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-semibold">Button 1 URL / Link</label>
                                            <input type="text" name="btn_url_1" class="form-control"
                                                value="{{ old('btn_url_1', $slider->btn_url_1) }}"
                                                placeholder="e.g. {{ route('contact') }} or /contact">
                                        </div>

                                        <!-- Button 2 -->
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-semibold">Button 2 Text</label>
                                            <input type="text" name="btn_text_2" class="form-control"
                                                value="{{ old('btn_text_2', $slider->btn_text_2) }}"
                                                placeholder="e.g. Explore Treatment">
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-semibold">Button 2 URL / Link</label>
                                            <input type="text" name="btn_url_2" class="form-control"
                                                value="{{ old('btn_url_2', $slider->btn_url_2) }}"
                                                placeholder="e.g. {{ route('services') }} or /services">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="col-12 d-flex flex-column-reverse flex-sm-row justify-content-between gap-2 mt-3">
                                <a href="{{ route('dashboard') }}" class="btn btn-light">
                                    Back to Dashboard
                                </a>

                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="ti ti-device-floppy me-1"></i> Update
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
            if (event.target.files && event.target.files[0]) {
                let reader = new FileReader();
                reader.onload = function() {
                    document.getElementById('preview-image').src = reader.result;
                }
                reader.readAsDataURL(event.target.files[0]);
            }
        }

        function previewBgImage(event) {
            if (event.target.files && event.target.files[0]) {
                let reader = new FileReader();
                reader.onload = function() {
                    document.getElementById('preview-bg-image').src = reader.result;
                }
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
@endsection
