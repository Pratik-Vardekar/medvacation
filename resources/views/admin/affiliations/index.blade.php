@extends('layouts.admin')

@section('title', 'Affiliations & Accreditation')

@section('content')
    <div class="container-fluid">
        <div
            class="page-title-head d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between mb-3 gap-2">
            <div>
                <h4 class="page-main-title m-0">Affiliations & Accreditation Gallery</h4>
                <p class="text-muted mb-0 small p-2">Manage partner certificates, accreditations, and gallery images</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ti ti-circle-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="card-title mb-0">Gallery Images ({{ $affiliations->count() }})</h5>
                <a href="{{ route('admin.affiliations.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-1"></i> Add Affiliation Image
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="75">Sr No</th>
                                <th width="140">Image</th>
                                <th class="text-start">Title / Alt Text</th>
                                <th width="130">Layout Size</th>
                                <th width="100">Status</th>
                                <th width="130">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($affiliations as $item)
                                <tr>
                                    <td class="fw-bold">
                                        <span class="badge bg-light text-dark border">#{{ $item->sr_no }}</span>
                                    </td>

                                    <td>
                                        <div class="p-1 border rounded d-inline-block bg-light">
                                            <img src="{{ $item->image_url }}" width="100" height="70"
                                                style="object-fit: cover; border-radius: 6px;"
                                                alt="{{ $item->title ?? 'Affiliation' }}"
                                                onerror="this.onerror=null; this.src='{{ asset('frontend/images/affiliations/10.jpeg') }}';">
                                        </div>
                                    </td>

                                    <td class="text-start fw-semibold">
                                        {{ $item->title ?? 'MED VACATION affiliation' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-info-subtle text-info text-capitalize">
                                            {{ $item->layout_size ?? 'normal' }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($item->is_active)
                                            <span class="badge bg-success-subtle text-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Hidden</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('admin.affiliations.edit', $item->id) }}"
                                                class="btn btn-outline-primary btn-sm rounded-circle p-2" title="Edit">
                                                <i class="ti ti-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.affiliations.destroy', $item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this affiliation image?');"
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
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted mb-2">
                                            <i class="ti ti-certificate fs-1"></i>
                                        </div>
                                        <p class="mb-2">No Affiliation Images Found</p>
                                        <a href="{{ route('admin.affiliations.create') }}" class="btn btn-sm btn-primary">
                                            <i class="ti ti-plus me-1"></i> Add First Image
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
