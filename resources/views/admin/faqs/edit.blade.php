@extends('layouts.admin')

@section('title', 'Edit FAQ')

@section('content')
    <div class="container-fluid">
        <div
            class="page-title-head d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between mb-3 gap-2">
            <div>
                <h4 class="page-main-title m-0">Edit FAQ</h4>
            </div>
            <div>
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-light">
                    <i class="ti ti-arrow-left me-1"></i> Back to FAQs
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
                <h5 class="card-title mb-0">Update FAQ Details</h5>
            </div>

            <div class="card-body">
                <form class="row g-3" action="{{ route('admin.faqs.update', $faq->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold">Display Order (Sr No)</label>
                        <input type="number" name="sr_no" class="form-control" value="{{ old('sr_no', $faq->sr_no) }}"
                            min="1">
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ $faq->is_active ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$faq->is_active ? 'selected' : '' }}>Hidden</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Question <span class="text-danger">*</span></label>
                        <input type="text" name="question" class="form-control"
                            value="{{ old('question', $faq->question) }}" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Answer <span class="text-danger">*</span></label>
                        <textarea name="answer" class="form-control" rows="5" required>{{ old('answer', $faq->answer) }}</textarea>
                    </div>

                    <div class="col-12 d-flex flex-column-reverse flex-sm-row justify-content-between gap-2 mt-4">
                        <a href="{{ route('admin.faqs.index') }}" class="btn btn-light">Back</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="ti ti-device-floppy me-1"></i> Update FAQ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
