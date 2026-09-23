@extends('admin.layouts.app')

@section('title', 'Add Recent Project')
@section('page-title', 'Add Recent Project')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Recent Project</h1>
        <p class="text-secondary mb-0">Add a new project with images and videos.</p>
    </div>

    <a href="{{ route('admin.recent-projects.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Back
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.recent-projects.store') }}" enctype="multipart/form-data" class="row g-4">
    @csrf

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Project Name</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" placeholder="Luxury Office Interior">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="draft" @selected(old('status', 'draft') === 'draft')>Draft</option>
                            <option value="published" @selected(old('status') === 'published')>Published</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Client Name</label>
                        <input type="text" name="client_name" value="{{ old('client_name') }}" class="form-control @error('client_name') is-invalid @enderror" placeholder="Aurelia Group">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category</label>
                        <input type="text" name="category" value="{{ old('category') }}" class="form-control @error('category') is-invalid @enderror" placeholder="Interior Design">
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Location</label>
                        <input type="text" name="location" value="{{ old('location') }}" class="form-control @error('location') is-invalid @enderror" placeholder="Bengaluru, India">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Year</label>
                        <input type="number" name="project_year" value="{{ old('project_year') }}" min="1900" max="2100" class="form-control @error('project_year') is-invalid @enderror" placeholder="2026">
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label fw-semibold">Short Description</label>
                    <textarea name="short_description" rows="3" class="form-control @error('short_description') is-invalid @enderror" placeholder="A premium office transformation completed in 8 weeks.">{{ old('short_description') }}</textarea>
                </div>

                <div class="mt-3">
                    <label class="form-label fw-semibold">Project Details</label>
                    <textarea name="description" rows="6" class="form-control @error('description') is-invalid @enderror" placeholder="Tell the story of this project...">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <label class="form-label fw-semibold">Upload media</label>
                <div class="border border-2 border-dashed rounded-4 p-3 text-center upload-box" style="background:#f8fafc; cursor:pointer;">
                    <input id="projectMedia" type="file" name="media[]" accept="image/*,video/*" multiple class="d-none">
                    <div class="text-secondary">
                        <i class="bi bi-cloud-arrow-up fs-2 d-block mb-2"></i>
                        <div class="fw-semibold">Choose images or videos</div>
                        <small>Instant preview will show here</small>
                    </div>
                </div>

                <div id="mediaPreview" class="mt-3 d-grid gap-2"></div>
            </div>
        </div>
    </div>

    <div class="col-12 d-flex justify-content-end gap-2 mt-0">
        <a href="{{ route('admin.recent-projects.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-dark">Save Project</button>
    </div>
</form>

@push('scripts')
<script>
    const projectMediaInput = document.getElementById('projectMedia');
    const mediaPreview = document.getElementById('mediaPreview');
    const uploadBox = document.querySelector('.upload-box');

    uploadBox.addEventListener('click', () => projectMediaInput.click());

    projectMediaInput.addEventListener('change', function () {
        const files = Array.from(this.files || []);
        mediaPreview.innerHTML = '';

        files.forEach((file) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'border rounded-3 overflow-hidden bg-white';

            const preview = document.createElement(file.type.startsWith('video/') ? 'video' : 'img');
            preview.className = 'w-100';
            preview.style.height = '130px';
            preview.style.objectFit = 'cover';

            if (file.type.startsWith('video/')) {
                preview.src = URL.createObjectURL(file);
                preview.controls = true;
            } else {
                preview.src = URL.createObjectURL(file);
            }

            const label = document.createElement('div');
            label.className = 'small text-secondary px-2 py-2 border-top';
            label.textContent = file.name;

            wrapper.appendChild(preview);
            wrapper.appendChild(label);
            mediaPreview.appendChild(wrapper);
        });
    });
</script>
@endpush

@endsection
