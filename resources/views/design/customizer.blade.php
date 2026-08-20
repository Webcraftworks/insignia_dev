@extends('layouts.app')

@section('title', 'Customize Product')

@section('content')

<div class="container-fluid py-4">

    <div class="row g-4">

        {{-- Left: Tools --}}
        <div class="col-lg-3">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-semibold mb-1">
                        Customize Design
                    </h5>

                    <p class="text-secondary small mb-0">
                        Upload your logo and position it on the product.
                    </p>
                </div>

                <div class="card-body p-4">

                    {{-- Logo Upload --}}
                    <div class="mb-4">

                        <label
                            for="logoUpload"
                            class="form-label fw-semibold"
                        >
                            Upload Logo
                        </label>

                        <input
                            type="file"
                            id="logoUpload"
                            class="form-control"
                            accept="image/png,image/jpeg,image/webp"
                        >

                        <div class="form-text">
                            PNG, JPG or WEBP.
                        </div>

                    </div>

                    {{-- Controls --}}
                    <div class="d-grid gap-2">

                        <button
                            type="button"
                            id="deleteObject"
                            class="btn btn-outline-danger"
                        >
                            <i class="bi bi-trash me-1"></i>
                            Remove Selected
                        </button>

                        <button
                            type="button"
                            id="clearCanvas"
                            class="btn btn-outline-secondary"
                        >
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset Design
                        </button>

                        <button
                            type="button"
                            id="saveDesign"
                            class="btn btn-dark"
                        >
                            <i class="bi bi-check-lg me-1"></i>
                            Save Design
                        </button>

                    </div>

                    <div
                        id="designMessage"
                        class="alert mt-3 d-none"
                    ></div>

                </div>

            </div>

        </div>

        {{-- Canvas --}}
        <div class="col-lg-9">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="fw-semibold mb-0">
                        Design Preview
                    </h5>

                </div>

                <div class="card-body p-4">

                    <div
                        class="d-flex justify-content-center align-items-center bg-light rounded-3 p-4"
                        style="min-height: 650px;"
                    >

                        <canvas
                            id="designCanvas"
                            width="800"
                            height="600"
                            style="max-width: 100%;"
                        ></canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

{{-- Fabric.js --}}
<script src="https://cdn.jsdelivr.net/npm/fabric@6.9.0/dist/index.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvasElement = document.getElementById('designCanvas');

    const canvas = new fabric.Canvas(canvasElement, {
        preserveObjectStacking: true,
        selection: true
    });

    const logoUpload = document.getElementById('logoUpload');
    const deleteObject = document.getElementById('deleteObject');
    const clearCanvas = document.getElementById('clearCanvas');
    const saveDesign = document.getElementById('saveDesign');
    const designMessage = document.getElementById('designMessage');

    /*
    |--------------------------------------------------------------------------
    | Product Mockup
    |--------------------------------------------------------------------------
    |
    | Product mockup image admin se later dynamically aayegi.
    | Abhi canvas blank initialize ho raha hai.
    |
    */

    const mockupImage = @json(
        $mockupImage
            ? asset('storage/' . $mockupImage->image_path)
            : null
    );

    const printArea = @json(
        $mockupImage?->print_area_coordinates ?? null
    );

    if (mockupImage) {

        fabric.FabricImage.fromURL(mockupImage, {
            crossOrigin: 'anonymous'
        }).then(function (image) {

            image.set({
                selectable: false,
                evented: false,
                left: 0,
                top: 0
            });

            const scaleX = canvas.width / image.width;
            const scaleY = canvas.height / image.height;

            const scale = Math.min(scaleX, scaleY);

            image.scale(scale);

            image.set({
                left: (canvas.width - image.getScaledWidth()) / 2,
                top: (canvas.height - image.getScaledHeight()) / 2
            });

            canvas.backgroundImage = image;

            canvas.renderAll();

        }).catch(function (error) {

            console.error(
                'Unable to load mockup image:',
                error
            );

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Logo Upload
    |--------------------------------------------------------------------------
    */

    logoUpload.addEventListener('change', function (event) {

        const file = event.target.files[0];

        if (!file) {
            return;
        }

        const reader = new FileReader();

        reader.onload = function (readerEvent) {

            fabric.FabricImage.fromURL(readerEvent.target.result)
                .then(function (image) {

                    image.set({
                        left: canvas.width / 2,
                        top: canvas.height / 2,
                        originX: 'center',
                        originY: 'center',
                        selectable: true,
                        evented: true
                    });

                    const maxWidth = 250;
                    const maxHeight = 250;

                    const scaleX = maxWidth / image.width;
                    const scaleY = maxHeight / image.height;

                    image.scale(
                        Math.min(scaleX, scaleY, 1)
                    );

                    canvas.add(image);

                    canvas.setActiveObject(image);

                    canvas.renderAll();

                });

        };

        reader.readAsDataURL(file);

    });

    /*
    |--------------------------------------------------------------------------
    | Delete Selected Object
    |--------------------------------------------------------------------------
    */

    deleteObject.addEventListener('click', function () {

        const activeObject = canvas.getActiveObject();

        if (!activeObject) {
            return;
        }

        canvas.remove(activeObject);
        canvas.discardActiveObject();

        canvas.renderAll();

    });

    /*
    |--------------------------------------------------------------------------
    | Delete Keyboard
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Delete' ||
            event.key === 'Backspace'
        ) {

            const activeObject = canvas.getActiveObject();

            if (!activeObject) {
                return;
            }

            canvas.remove(activeObject);
            canvas.discardActiveObject();

            canvas.renderAll();

        }

    });

    /*
    |--------------------------------------------------------------------------
    | Reset Canvas
    |--------------------------------------------------------------------------
    */

    clearCanvas.addEventListener('click', function () {

        canvas.getObjects().forEach(function (object) {
            canvas.remove(object);
        });

        canvas.renderAll();

    });

    /*
    |--------------------------------------------------------------------------
    | Save Design
    |--------------------------------------------------------------------------
    */

    saveDesign.addEventListener('click', function () {

        const designImage = canvas.toDataURL({
            format: 'png',
            multiplier: 2
        });

        const canvasJson = JSON.stringify(
            canvas.toJSON()
        );

        saveDesign.disabled = true;

        designMessage.className =
            'alert alert-info mt-3';

        designMessage.textContent =
            'Saving design...';

        fetch('{{ route('designs.save') }}', {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN':
                    document.querySelector(
                        'meta[name="csrf-token"]'
                    ).getAttribute('content')
            },

            body: JSON.stringify({
                design_image: designImage,
                canvas_json: canvasJson,
                product_id: {{ $product->id }},
                variant_id: {{ $variant->id }}
            })

        })

        .then(async function (response) {

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message ||
                    'Unable to save design.'
                );
            }

            return data;

        })

        .then(function (data) {

            designMessage.className =
                'alert alert-success mt-3';

            designMessage.innerHTML = `
                Design saved successfully.

                <div class="mt-3">
                    <button
                        type="button"
                        id="addDesignToCart"
                        class="btn-insignia"
                    >
                        Add to Cart →
                    </button>
                </div>
            `;

            document
                .getElementById('addDesignToCart')
                .addEventListener('click', function () {

                    const form = document.createElement('form');

                    form.method = 'POST';
                    form.action = '{{ route('cart.add') }}';

                    form.innerHTML = `
                        <input
                            type="hidden"
                            name="_token"
                            value="{{ csrf_token() }}"
                        >

                        <input
                            type="hidden"
                            name="product_id"
                            value="{{ $product->id }}"
                        >

                        <input
                            type="hidden"
                            name="variant_id"
                            value="{{ $variant->id }}"
                        >

                        <input
                            type="hidden"
                            name="design_id"
                            value="${data.design_id}"
                        >

                        <input
                            type="hidden"
                            name="quantity"
                            value="1"
                        >
                    `;

                    document.body.appendChild(form);

                    form.submit();
                });

        })

        .catch(function (error) {

            console.error(error);

            designMessage.className =
                'alert alert-danger mt-3';

            designMessage.textContent =
                error.message ||
                'Something went wrong while saving the design.';

        })

        .finally(function () {

            saveDesign.disabled = false;

        });

    });

});
</script>

@endpush
