@extends('layouts.admin')

@section('title', 'Services Management')

@section('content')
    <div class="container-fluid">
        <div class="page-title-head d-flex align-items-center justify-content-between mb-3 p-4">
            <div>
                <h4 class="page-main-title m-0">Services</h4>
                <p class="text-muted mb-0 small p-4">Manage services displayed on the Homepage and Services page</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="card-title mb-0">All Services</h5>
                <a href="{{ route('admin.services.create') }}" class="btn btn-sm btn-primary">
                    <i class="ti ti-plus me-1"></i> Add New Service
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center mb-0 p-4">
                        <thead class="table-light">
                            <tr>
                                <th width="80">Sr No</th>
                                <th width="120">Image</th>
                                <th class="text-start">Title</th>
                                <th class="text-start">Description</th>
                                <th width="100">Status</th>
                                <th width="140">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($services as $service)
                                <tr>
                                    <td class="fw-bold">
                                        <span class="badge bg-light text-dark border">
                                            {{ str_pad($service->sr_no, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </td>
                                    <td>
                                        <img src="{{ $service->image_url }}" width="80" height="60"
                                            style="object-fit: cover; border-radius: 8px;" alt="{{ $service->title }}"
                                            onerror="this.onerror=null; this.src='{{ asset('frontend/images/services/medical-tourism.jpg') }}';">
                                    </td>
                                    <td class="text-start fw-semibold">{{ $service->title }}</td>
                                    <td class="text-start text-muted">{{ $service->description }}</td>
                                    <td>
                                        @if ($service->is_active)
                                            <span class="badge bg-success-subtle text-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Hidden</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('admin.services.edit', $service->id) }}"
                                                class="btn btn-outline-primary btn-sm rounded-circle p-2" title="Edit">
                                                <i class="ti ti-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.services.destroy', $service->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this service?');"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-outline-danger btn-sm rounded-circle p-2" title="Delete">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        No Services found. <a href="{{ route('admin.services.create') }}">Add your first
                                            service</a>.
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
