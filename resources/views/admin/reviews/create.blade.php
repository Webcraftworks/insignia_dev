@extends('admin.layouts.app')

@section('title', 'Add Review')
@section('page-title', 'Add Review')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4 p-lg-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Add Testimonial</h1>
                <p class="text-secondary mb-0">Create a product-linked review to show on the homepage.</p>
            </div>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>

        <form method="POST" action="{{ route('admin.reviews.store') }}">
            @csrf

            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Type</label>
                    <select name="type" class="form-select" id="reviewType" required>
                        <option value="product_review" selected>Product Review</option>
                        <option value="testimonial">Testimonial</option>
                    </select>
                    @error('type')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Customer / Company</label>
                    <select name="user_id" class="form-select" required>
                        <option value="">Select customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 product-field">
                    <label class="form-label fw-semibold">Product</label>
                    <select name="product_id" class="form-select">
                        <option value="">Select product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 d-none testimonial-field">
                    <label class="form-label fw-semibold">Company Name</label>
                    <input type="text" name="company_name" class="form-control" placeholder="Example: Acme Industries" value="{{ old('company_name') }}">
                    @error('company_name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Rating</label>
                    <select name="rating" class="form-select" required>
                        <option value="">Select rating</option>
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}">{{ $i }} / 5</option>
                        @endfor
                    </select>
                    @error('rating')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="approved">Approved</option>
                        <option value="pending" selected>Pending</option>
                        <option value="rejected">Rejected</option>
                    </select>
                    @error('status')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Review</label>
                    <textarea name="comment" rows="6" class="form-control" placeholder="Write customer feedback..." required>{{ old('comment') }}</textarea>
                    @error('comment')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-dark">Save Review</button>
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    const reviewType = document.getElementById('reviewType');
    const productField = document.querySelector('.product-field');
    const testimonialField = document.querySelector('.testimonial-field');

    function toggleReviewFields() {
        const isTestimonial = reviewType.value === 'testimonial';
        productField.classList.toggle('d-none', isTestimonial);
        testimonialField.classList.toggle('d-none', !isTestimonial);

        if (isTestimonial) {
            productField.querySelector('select').removeAttribute('required');
            testimonialField.querySelector('input').setAttribute('required', 'required');
        } else {
            productField.querySelector('select').setAttribute('required', 'required');
            testimonialField.querySelector('input').removeAttribute('required');
        }
    }

    reviewType.addEventListener('change', toggleReviewFields);
    toggleReviewFields();
</script>

@endsection
