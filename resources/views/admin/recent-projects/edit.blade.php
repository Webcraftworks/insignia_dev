@extends('admin.layouts.app')

@section('title', 'Edit Recent Project')
@section('page-title', 'Edit Recent Project')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Recent Project</h1>
        <p class="text-secondary mb-0">Update the project details and uploaded media.</p>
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

<form method="POST" action="{{ route('admin.recent-projects.update', $recentProject) }}" enctype="multipart/form-data" class="row g-4">
    @csrf
    @method('PUT')

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Project Name</label>
                        <input type="text" name="title" value="{{ old('title', $recentProject->title) }}" class="form-control @error('title') is-invalid @enderror">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="draft" @selected(old('status', $recentProject->status) === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', $recentProject->status) === 'published')>Published</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Client Name</label>
                        <input type="text" name="client_name" value="{{ old('client_name', $recentProject->client_name) }}" class="form-control @error('client_name') is-invalid @enderror">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category</label>
                        <input type="text" name="category" value="{{ old('category', $recentProject->category) }}" class="form-control @error('category') is-invalid @enderror">
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Location</label>
                        <input type="text" name="location" value="{{ old('location', $recentProject->location) }}" class="form-control @error('location') is-invalid @enderror">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Year</label>
                        <input type="number" name="project_year" value="{{ old('project_year', $recentProject->project_year) }}" min="1900" max="2100" class="form-control @error('project_year') is-invalid @enderror">
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label fw-semibold">Short Description</label>
                    <textarea name="short_description" rows="3" class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $recentProject->short_description) }}</textarea>
                </div>

                <div class="mt-3">
                    <label class="form-label fw-semibold">Project Details</label>
                    <textarea name="description" rows="6" class="form-control @error('description') is-invalid @enderror">{{ old('description', $recentProject->description) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <label class="form-label fw-semibold">Add more media</label>
                <div class="border border-2 border-dashed rounded-4 p-3 text-center upload-box" style="background:#f8fafc; cursor:pointer;">
                    <input id="projectMedia" type="file" name="media[]" accept="image/*,video/*" multiple class="d-none">
                    <div class="text-secondary">
                        <i class="bi bi-cloud-arrow-up fs-2 d-block mb-2"></i>
                        <div class="fw-semibold">Choose images or videos</div>
                        <small>It will preview instantly</small>
                    </div>
                </div>

                <div id="mediaPreview" class="mt-3 d-grid gap-2"></div>

                @if($recentProject->media->isNotEmpty())
                    <div class="mt-4">
                        <div class="small fw-semibold text-secondary mb-2">Uploaded media</div>
                        <div class="d-grid gap-2">
                            @foreach($recentProject->media as $media)
                                <div class="border rounded-3 overflow-hidden bg-light">
                                    @if($media->file_type === 'video')
                                        <video src="{{ asset('storage/' . $media->file_path) }}" class="w-100" style="height:110px; object-fit:cover;" controls></video>
                                    @else
                                        <img src="{{ asset('storage/' . $media->file_path) }}" class="w-100" style="height:110px; object-fit:cover;" alt="{{ $media->original_name ?? 'Project media' }}">
                                    @endif
                                    <div class="d-flex justify-content-between align-items-center p-2 small text-secondary border-top">
                                        <span>{{ $media->file_type }}</span>
                                        <button type="submit" form="delete-media-{{ $media->id }}" class="btn btn-link btn-sm p-0 text-danger">Remove</button>
                                    </div>
                                </div>

                                <form id="delete-media-{{ $media->id }}" method="POST" action="{{ route('admin.recent-projects.media.destroy', ['recentProject' => $recentProject, 'media' => $media]) }}" onsubmit="return confirm('Remove this media file?');" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 d-flex justify-content-end gap-2 mt-0">
        <a href="{{ route('admin.recent-projects.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-dark">Update Project</button>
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
            preview.src = URL.createObjectURL(file);

            if (file.type.startsWith('video/')) {
                preview.controls = true;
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
