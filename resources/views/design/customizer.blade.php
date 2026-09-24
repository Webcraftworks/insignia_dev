@extends('layouts.app')

@section('title', 'Customize Product — INSIGNIA')

@section('content')

<style>
    body {
        background: #0b0f14 !important;
    }

    main {
        background: #0b0f14;
    }

    .insignia-customizer-page {
        background: #0b0f14;
        min-height: calc(100vh - 90px);
        color: var(--insignia-white);
        padding-left: 0;
        padding-right: 0;
    }

    .insignia-customizer-shell {
        background: #0d1117;
        border: 1px solid rgba(201, 161, 90, 0.2);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.22);
    }

    .insignia-customizer-sidebar {
        background: linear-gradient(180deg, #151b22 0%, #10161c 100%);
        border-right: 1px solid rgba(201, 161, 90, 0.12);
    }

    .insignia-customizer-step {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(201, 161, 90, 0.12);
        border: 1px solid rgba(201, 161, 90, 0.35);
        color: var(--insignia-gold);
        font-size: 12px;
        font-weight: 700;
    }

    .insignia-customizer-panel {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(201, 161, 90, 0.12);
        border-radius: 14px;
        padding: 1rem;
    }

    .insignia-customizer-preview {
        background: radial-gradient(circle at top, #1d2630 0%, #111820 60%, #0d1218 100%);
        border: 1px solid rgba(201, 161, 90, 0.15);
        border-radius: 18px;
        min-height: 700px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        overflow: hidden;
    }

    .insignia-customizer-canvas-wrap {
        width: min(100%, 860px);
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
    }

    #designCanvas {
        width: 100%;
        max-width: 100%;
        height: auto;
        aspect-ratio: 4 / 3;
        border-radius: 12px;
        background: linear-gradient(135deg, #f8f5f0 0%, #efeae2 100%);
        border: 1px solid rgba(201, 161, 90, 0.2);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.2);
        touch-action: none;
    }

    .insignia-customizer-btn {
        border-radius: 10px;
        padding: 0.8rem 1rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .insignia-customizer-btn:hover {
        transform: translateY(-1px);
    }

    .insignia-customizer-steps {
        color: var(--insignia-white) !important;
    }

    .insignia-customizer-steps span,
    .insignia-customizer-steps .step-text {
        color: var(--insignia-white) !important;
    }

    @media (max-width: 991.98px) {
        .insignia-customizer-preview {
            min-height: 420px;
            padding: 1rem;
        }
    }

    @media (max-width: 767.98px) {
        .insignia-customizer-preview {
            min-height: 300px;
            padding: 0.75rem;
        }

        .insignia-customizer-shell {
            border-radius: 12px;
        }

        .insignia-customizer-step {
            width: 24px;
            height: 24px;
            font-size: 11px;
        }
    }
</style>

<div class="container py-4 insignia-customizer-page">

    <div class="mb-4">
        <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">
            Custom Design Studio
        </div>
        <h1 class="insignia-serif display-5 mt-3 mb-2" style="color: var(--insignia-white);">
            {{ $product->name }}
        </h1>
        <div class="d-flex flex-wrap gap-3 small insignia-customizer-steps">
            <span class="d-inline-flex align-items-center gap-2">
                <span class="insignia-customizer-step">1</span>
                <span class="step-text">Pick variant</span>
            </span>
            <span class="d-inline-flex align-items-center gap-2">
                <span class="insignia-customizer-step">2</span>
                <span class="step-text">Upload logo</span>
            </span>
            <span class="d-inline-flex align-items-center gap-2">
                <span class="insignia-customizer-step">3</span>
                <span class="step-text">Save & add to cart</span>
            </span>
        </div>
    </div>

    <div class="insignia-customizer-shell row g-0">

        {{-- Left: Tools --}}
        <div class="col-lg-4 insignia-customizer-sidebar">

            <div class="p-4 p-xl-5">

                <div class="insignia-customizer-panel mb-4">
                    <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px;">
                        Selected Product
                    </div>
                    <h4 class="insignia-serif mt-2 mb-1" style="color: var(--insignia-white);">
                        {{ $product->name }}
                    </h4>
                    <div style="color: var(--insignia-muted);">
                        Variant: {{ $variant->size ?? 'Standard' }} / {{ $variant->color ?? 'Default' }}
                    </div>
                </div>

                <div class="insignia-customizer-panel">
                    <h5 class="fw-semibold mb-3" style="color: var(--insignia-white);">
                        Customize Design
                    </h5>

                    <p class="mb-4" style="color: var(--insignia-muted); line-height: 1.7;">
                        Upload your logo or artwork and place it on the product preview before saving.
                    </p>

                    {{-- Logo Upload --}}
                    <div class="mb-4">

                        <label
                            for="logoUpload"
                            class="form-label fw-semibold"
                            style="color: var(--insignia-white);"
                        >
                            Upload Logo
                        </label>

                        <input
                            type="file"
                            id="logoUpload"
                            class="form-control"
                            accept="image/png,image/jpeg,image/webp"
                            style="background: rgba(255,255,255,0.02); border-color: rgba(201,161,90,0.2); color: var(--insignia-white);"
                        >

                        <div class="form-text" style="color: var(--insignia-muted);">
                            PNG, JPG or WEBP.
                        </div>

                    </div>

                    {{-- Controls --}}
                    <div class="d-grid gap-2">

                        <div class="d-flex gap-2">
                            <button
                                type="button"
                                id="sizeDownLogo"
                                class="btn btn-outline-light flex-fill insignia-customizer-btn"
                            >
                                <i class="bi bi-zoom-out me-1"></i>
                                Smaller
                            </button>

                            <button
                                type="button"
                                id="sizeUpLogo"
                                class="btn btn-outline-light flex-fill insignia-customizer-btn"
                            >
                                <i class="bi bi-zoom-in me-1"></i>
                                Larger
                            </button>
                        </div>

                        <button
                            type="button"
                            id="deleteObject"
                            class="btn btn-outline-danger insignia-customizer-btn"
                        >
                            <i class="bi bi-trash me-1"></i>
                            Remove Selected
                        </button>

                        <button
                            type="button"
                            id="clearCanvas"
                            class="btn btn-outline-light insignia-customizer-btn"
                        >
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset Design
                        </button>

                        <button
                            type="button"
                            id="saveDesign"
                            class="btn insignia-customizer-btn"
                            style="background: var(--insignia-gold); color: #111; border: 1px solid var(--insignia-gold);"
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
        <div class="col-lg-8">

            <div class="p-4 p-xl-5">

                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-semibold mb-0" style="color: var(--insignia-white);">
                            Design Preview
                        </h5>
                    </div>
                    <div class="small" style="color: var(--insignia-muted);">
                        Drag to position logo • Use delete/backspace to remove selection
                    </div>
                </div>

                <div class="insignia-customizer-preview">
                    <div class="insignia-customizer-canvas-wrap">
                        <canvas
                            id="designCanvas"
                            width="800"
                            height="600"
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
        selection: true,
        backgroundColor: '#f7f3ee',
        centeredScaling: true,
        uniformScaling: false,
        allowTouchScrolling: true,
        imageSmoothingEnabled: true
    });

    function resizeCanvasToFit() {
        const wrap = document.querySelector('.insignia-customizer-canvas-wrap');

        if (!wrap) {
            return;
        }

        const maxWidth = Math.min(wrap.clientWidth, 860);
        const targetWidth = Math.max(280, Math.min(maxWidth, 860));
        const targetHeight = Math.max(260, targetWidth * 0.75);

        canvas.setDimensions({
            width: targetWidth,
            height: targetHeight
        });

        if (canvas.backgroundImage) {
            const bg = canvas.backgroundImage;
            const scale = Math.min(targetWidth / bg.width, targetHeight / bg.height);

            bg.scale(scale);
            bg.set({
                left: (targetWidth - bg.getScaledWidth()) / 2,
                top: (targetHeight - bg.getScaledHeight()) / 2
            });
        }

        canvas.renderAll();
    }

    resizeCanvasToFit();
    window.addEventListener('resize', resizeCanvasToFit);

    canvas.renderAll();

    const logoUpload = document.getElementById('logoUpload');
    const sizeDownLogo = document.getElementById('sizeDownLogo');
    const sizeUpLogo = document.getElementById('sizeUpLogo');
    const deleteObject = document.getElementById('deleteObject');
    const clearCanvas = document.getElementById('clearCanvas');
    const saveDesign = document.getElementById('saveDesign');
    const designMessage = document.getElementById('designMessage');
    let uploadedLogoImageData = null;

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

            canvas.backgroundImage = image;

            requestAnimationFrame(function () {
                resizeCanvasToFit();
            });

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

            uploadedLogoImageData = readerEvent.target.result;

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
                        Math.min(scaleX, scaleY)
                    );

                    canvas.add(image);

                    canvas.setActiveObject(image);

                    canvas.renderAll();

                });

        };

        reader.readAsDataURL(file);

    });

    function resizeSelectedObject(delta) {
        const activeObject = canvas.getActiveObject();

        if (!activeObject) {
            return;
        }

        const nextScale = Math.max(0.12, Math.min(4, (activeObject.scaleX || 1) + delta));

        activeObject.scale(nextScale);
        activeObject.setCoords();
        canvas.renderAll();
    }

    sizeDownLogo.addEventListener('click', function () {
        resizeSelectedObject(-0.08);
    });

    sizeUpLogo.addEventListener('click', function () {
        resizeSelectedObject(0.08);
    });

    canvas.on('mouse:wheel', function (opt) {
        const activeObject = canvas.getActiveObject();

        if (!activeObject) {
            return;
        }

        opt.e.preventDefault();

        const delta = opt.e.deltaY > 0 ? -0.08 : 0.08;
        resizeSelectedObject(delta);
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
                logo_image: uploadedLogoImageData,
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
