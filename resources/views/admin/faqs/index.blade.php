@extends('layouts.admin')

@section('title', 'FAQs Management')

@section('content')
    <div class="container-fluid">
        <div
            class="page-title-head d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between mb-3 gap-2">
            <div>
                <h4 class="page-main-title m-0">FAQs</h4>
                <p class="text-muted mb-0 small p-2">Manage Frequently Asked Questions displayed on the website</p>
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
                <h5 class="card-title mb-0">All FAQs ({{ $faqs->count() }})</h5>
                <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-1"></i> Add New
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="75">Sr No</th>
                                <th class="text-start">Question</th>
                                <th class="text-start">Answer</th>
                                <th width="100">Status</th>
                                <th width="130">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($faqs as $faq)
                                <tr>
                                    <td class="fw-bold">
                                        <span class="badge bg-light text-dark border">#{{ $faq->sr_no }}</span>
                                    </td>
                                    <td class="text-start fw-semibold" style="max-width: 280px;">
                                        {{ $faq->question }}
                                    </td>
                                    <td class="text-start text-muted" style="max-width: 420px;">
                                        {{ Str::limit($faq->answer, 140) }}
                                    </td>
                                    <td>
                                        @if ($faq->is_active)
                                            <span class="badge bg-success-subtle text-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Hidden</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('admin.faqs.edit', $faq->id) }}"
                                                class="btn btn-outline-primary btn-sm rounded-circle p-2" title="Edit FAQ">
                                                <i class="ti ti-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this FAQ?');"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-outline-danger btn-sm rounded-circle p-2"
                                                    title="Delete FAQ">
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
                                            <i class="ti ti-help fs-1"></i>
                                        </div>
                                        <p class="mb-2">No FAQs Found</p>
                                        <a href="{{ route('admin.faqs.create') }}" class="btn btn-sm btn-primary">
                                            <i class="ti ti-plus me-1"></i> Add First FAQ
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
