@extends('layouts.admin')

@section('title', 'Careers Page Management')

@section('content')
    @php
        $activeTab = request('tab', 'page');
        $nextJobSr = ($jobs->max('sr_no') ?? 0) + 1;
        $nextBenefitSr = ($benefits->max('sr_no') ?? 0) + 1;
    @endphp

    <div class="container-fluid">
        <div
            class="page-title-head d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between mb-3 gap-2">
            <div>
                <h4 class="page-main-title m-0">Careers Page Management</h4>
                <small class="text-muted">Manage Career page headings, job openings, and Why Join Us benefits.</small>
            </div>
            <a href="{{ route('careers') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="ti ti-external-link me-1"></i> View Live Page
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (!$tablesReady)
            <div class="alert alert-warning">
                <strong>Database tables missing:</strong> Please run the <code>career_pages</code> and
                <code>career_items</code> SQL query in phpMyAdmin (or run <code>php artisan migrate</code>) before
                editing Careers content.
            </div>
        @else
            <!-- Navigation Tabs -->
            <ul class="nav nav-pills mb-4 gap-2" id="careersTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'page' ? 'active' : '' }}" id="tab-page-btn"
                        data-bs-toggle="pill" data-bs-target="#tab-page" type="button" role="tab">
                        <i class="ti ti-file-text me-1"></i> Page Headings &amp; Email
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'jobs' ? 'active' : '' }}" id="tab-jobs-btn"
                        data-bs-toggle="pill" data-bs-target="#tab-jobs" type="button" role="tab">
                        <i class="ti ti-briefcase me-1"></i> Job Openings ({{ $jobs->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'benefits' ? 'active' : '' }}" id="tab-benefits-btn"
                        data-bs-toggle="pill" data-bs-target="#tab-benefits" type="button" role="tab">
                        <i class="ti ti-sparkles me-1"></i> Why Join Us Benefits ({{ $benefits->count() }})
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                <!-- TAB 1: PAGE HEADINGS -->
                <div class="tab-pane fade {{ $activeTab === 'page' ? 'show active' : '' }}" id="tab-page" role="tabpanel">
                    <div class="card">
                        <div class="card-header bg-light border-bottom">
                            <h5 class="card-title mb-0">Careers Page Headings &amp; Settings</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.careers.page.update') }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Hero Page Title</label>
                                        <input type="text" name="hero_title" class="form-control"
                                            value="{{ old('hero_title', $page->hero_title ?? 'Career') }}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Default Application Email</label>
                                        <input type="email" name="apply_email" class="form-control"
                                            value="{{ old('apply_email', $page->apply_email ?? 'info@medvacations.care') }}"
                                            placeholder="info@medvacations.care">
                                        <small class="text-muted">Used for job "Apply Now" buttons unless a custom link is
                                            set.</small>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Section Label</label>
                                        <input type="text" name="section_label" class="form-control"
                                            value="{{ old('section_label', $page->section_label ?? 'Join Our Team') }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Section Title (HTML supported)</label>
                                        <input type="text" name="section_title" class="form-control"
                                            value="{{ old('section_title', $page->section_title ?? '') }}"
                                            placeholder="Build a Career <br> <span>That Makes a Difference</span>">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Section Intro Description</label>
                                        <textarea name="section_description" rows="3" class="form-control">{{ old('section_description', $page->section_description ?? '') }}</textarea>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Why Join Section Label</label>
                                        <input type="text" name="benefits_label" class="form-control"
                                            value="{{ old('benefits_label', $page->benefits_label ?? 'WHY JOIN US') }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Why Join Section Title (HTML
                                            supported)</label>
                                        <input type="text" name="benefits_title" class="form-control"
                                            value="{{ old('benefits_title', $page->benefits_title ?? 'Why Join <span>Med Vacation?</span>') }}">
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary px-4">
                                            Save Page Settings
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: JOB OPENINGS -->
                <div class="tab-pane fade {{ $activeTab === 'jobs' ? 'show active' : '' }}" id="tab-jobs"
                    role="tabpanel">
                    <div class="card mb-4">
                        <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Add New Job Opening</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.careers.items.store') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="type" value="job">
                                <div class="row g-3">
                                    <div class="col-md-2">
                                        <label class="form-label fw-semibold">Order #</label>
                                        <input type="number" name="sr_no" min="1" class="form-control"
                                            value="{{ $nextJobSr }}" required>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label fw-semibold">Job Title</label>
                                        <input type="text" name="title" class="form-control"
                                            placeholder="e.g. Medical Tourism Coordinator" required>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label fw-semibold">Tagline / Subtitle</label>
                                        <input type="text" name="subtitle" class="form-control"
                                            placeholder="e.g. Manage. Coordinate. Care.">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Upload Image</label>
                                        <input type="file" name="image" class="form-control" accept="image/*">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Or Image URL</label>
                                        <input type="text" name="image_url" class="form-control"
                                            placeholder="https://...">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Description</label>
                                        <textarea name="description" rows="3" class="form-control"
                                            placeholder="Role responsibilities and description..."></textarea>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Requirement Label</label>
                                        <input type="text" name="meta_label" class="form-control" value="Required:"
                                            placeholder="Preferred: / Required:">
                                    </div>
                                    <div class="col-md-9">
                                        <label class="form-label fw-semibold">Requirement Details</label>
                                        <input type="text" name="meta_text" class="form-control"
                                            placeholder="e.g. Background in healthcare, hospitality, or medical tourism.">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Button Text</label>
                                        <input type="text" name="button_text" class="form-control" value="Apply Now">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label fw-semibold">Custom Apply URL (Optional)</label>
                                        <input type="text" name="apply_url" class="form-control"
                                            placeholder="Leave blank to use default application email">
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="is_active"
                                                value="1" id="newJobActive" checked>
                                            <label class="form-check-label fw-semibold" for="newJobActive">Active</label>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="btn btn-success px-4">
                                            <i class="ti ti-plus me-1"></i> Add Job Opening
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    @foreach ($jobs as $job)
                        <div class="card mb-3">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary">{{ $job->formatted_number }}</span>
                                    <h6 class="mb-0 fw-bold">{{ $job->title }}</h6>
                                    @if (!$job->is_active)
                                        <span class="badge bg-secondary">Hidden</span>
                                    @endif
                                </div>
                                <form action="{{ route('admin.careers.items.destroy', $job->id) }}" method="POST"
                                    onsubmit="return confirm('Delete this job opening?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="ti ti-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.careers.items.update', $job->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row g-3">
                                        <div class="col-md-2">
                                            <label class="form-label">Order #</label>
                                            <input type="number" name="sr_no" min="1" class="form-control"
                                                value="{{ $job->sr_no }}" required>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Job Title</label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ $job->title }}" required>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Tagline / Subtitle</label>
                                            <input type="text" name="subtitle" class="form-control"
                                                value="{{ $job->subtitle }}">
                                        </div>

                                        <div class="col-md-5">
                                            <label class="form-label">Change Image (Upload)</label>
                                            <input type="file" name="image" class="form-control" accept="image/*">
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Or Image URL</label>
                                            <input type="text" name="image_url" class="form-control"
                                                value="{{ $job->image }}">
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <img src="{{ $job->image_url }}" alt="{{ $job->title }}"
                                                class="rounded border"
                                                style="height: 46px; width: 100%; object-fit: cover;">
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Description</label>
                                            <textarea name="description" rows="3" class="form-control">{{ $job->description }}</textarea>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Requirement Label</label>
                                            <input type="text" name="meta_label" class="form-control"
                                                value="{{ $job->meta_label }}">
                                        </div>
                                        <div class="col-md-9">
                                            <label class="form-label">Requirement Details</label>
                                            <input type="text" name="meta_text" class="form-control"
                                                value="{{ $job->meta_text }}">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Button Text</label>
                                            <input type="text" name="button_text" class="form-control"
                                                value="{{ $job->button_text ?? 'Apply Now' }}">
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Custom Apply URL (Optional)</label>
                                            <input type="text" name="apply_url" class="form-control"
                                                value="{{ $job->apply_url }}"
                                                placeholder="Leave blank for default email">
                                        </div>
                                        <div class="col-md-3 d-flex align-items-end justify-content-between">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" name="is_active"
                                                    value="1" id="jobActive{{ $job->id }}"
                                                    @checked($job->is_active)>
                                                <label class="form-check-label"
                                                    for="jobActive{{ $job->id }}">Active</label>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm px-3">
                                                Save Job
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- TAB 3: WHY JOIN US BENEFITS -->
                <div class="tab-pane fade {{ $activeTab === 'benefits' ? 'show active' : '' }}" id="tab-benefits"
                    role="tabpanel">
                    <div class="card mb-4">
                        <div class="card-header bg-light border-bottom">
                            <h5 class="card-title mb-0">Add New Benefit Card</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.careers.items.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="type" value="benefit">
                                <div class="row g-3">
                                    <div class="col-md-2">
                                        <label class="form-label fw-semibold">Order #</label>
                                        <input type="number" name="sr_no" min="1" class="form-control"
                                            value="{{ $nextBenefitSr }}" required>
                                    </div>
                                    <div class="col-md-7">
                                        <label class="form-label fw-semibold">Benefit Title</label>
                                        <input type="text" name="title" class="form-control"
                                            placeholder="e.g. Meaningful Work" required>
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="is_active"
                                                value="1" id="newBenefitActive" checked>
                                            <label class="form-check-label fw-semibold"
                                                for="newBenefitActive">Active</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Description</label>
                                        <textarea name="description" rows="2" class="form-control" placeholder="Short benefit description..."></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-success px-4">
                                            <i class="ti ti-plus me-1"></i> Add Benefit
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="row g-3">
                        @foreach ($benefits as $benefit)
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-primary">{{ $benefit->formatted_number }}</span>
                                            <h6 class="mb-0 fw-bold">{{ $benefit->title }}</h6>
                                        </div>
                                        <form action="{{ route('admin.careers.items.destroy', $benefit->id) }}"
                                            method="POST" onsubmit="return confirm('Delete this benefit?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('admin.careers.items.update', $benefit->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="row g-2">
                                                <div class="col-3">
                                                    <label class="form-label">Order #</label>
                                                    <input type="number" name="sr_no" min="1"
                                                        class="form-control" value="{{ $benefit->sr_no }}" required>
                                                </div>
                                                <div class="col-9">
                                                    <label class="form-label">Title</label>
                                                    <input type="text" name="title" class="form-control"
                                                        value="{{ $benefit->title }}" required>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label">Description</label>
                                                    <textarea name="description" rows="2" class="form-control">{{ $benefit->description }}</textarea>
                                                </div>
                                                <div class="col-12 d-flex justify-content-between align-items-center mt-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="is_active"
                                                            value="1" id="benefitActive{{ $benefit->id }}"
                                                            @checked($benefit->is_active)>
                                                        <label class="form-check-label"
                                                            for="benefitActive{{ $benefit->id }}">Active</label>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary btn-sm px-3">
                                                        Save Benefit
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
