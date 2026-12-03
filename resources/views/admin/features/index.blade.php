@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="page-title-head d-flex align-items-center justify-content-between mb-3">
            <div>
                <h4 class="page-main-title m-0">Features & Services</h4>
                <p class="text-muted mb-0 small">Manage the feature cards displayed on the homepage hero section</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ti ti-circle-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="ti ti-alert-triangle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="70">Sr No</th>
                                <th width="100">Icon</th>
                                <th class="text-start">Title</th>
                                <th class="text-start">Description / Subtitle</th>
                                <th width="130">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($cards as $feature)
                                <tr>
                                    <td class="align-middle fw-bold">
                                        <span class="badge bg-light text-dark border">#{{ $feature->sr_no }}</span>
                                    </td>

                                    <td class="align-middle">
                                        <div class="p-1 border rounded d-inline-block bg-light">
                                            <img src="{{ $feature->icon_url }}" width="45" height="45"
                                                style="object-fit: contain;" alt="{{ $feature->title }}"
                                                onerror="this.onerror=null; this.src='{{ asset('frontend/images/icons/care.png') }}';">
                                        </div>
                                    </td>

                                    <td class="align-middle text-start fw-semibold">
                                        {{ $feature->title }}
                                    </td>

                                    <td class="align-middle text-start text-muted">
                                        {{ $feature->description }}
                                    </td>

                                    <td class="align-middle">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('admin.features.edit', $feature->id) }}"
                                                class="btn btn-outline-primary btn-sm rounded-circle p-2"
                                                title="Edit Feature">
                                                <i class="ti ti-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.features.destroy', $feature->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this feature card?');"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-outline-danger btn-sm rounded-circle p-2"
                                                    title="Delete Feature">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted mb-2">
                                            <i class="ti ti-layout-grid-add fs-1"></i>
                                        </div>
                                        <p class="mb-2">No Feature Cards Found</p>
                                        <a href="{{ route('admin.features.create') }}" class="btn btn-sm btn-primary">
                                            <i class="ti ti-plus me-1"></i> Add First Feature
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
