<?php

namespace App\Http\Controllers;

use App\Models\Design;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DesignController extends Controller
{
    public function create(Request $request, int $productId): View
    {
        $product = Product::with([
            'images' => function ($query) {
                $query->where('is_mockup_base', true);
            },
            'variants',
        ])->findOrFail($productId);

        $variantId = $request->query('variant');

        $variant = $product->variants
            ->where('id', (int) $variantId)
            ->first();

        if (!$variant) {
            return redirect()
                ->route('product.show', $product->slug)
                ->with(
                    'error',
                    'Please select a valid size and color first.'
                );
        }

        $mockupImage = $product->images->first();

        return view('design.customizer', [
            'product' => $product,
            'variant' => $variant,
            'mockupImage' => $mockupImage,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'design_image' => [
                'required',
                'string',
            ],

            'logo_image' => [
                'nullable',
                'string',
            ],

            'canvas_json' => [
                'nullable',
            ],

            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'variant_id' => [
                'required',
                'integer',
                'exists:product_variants,id',
            ],
        ]);

        $variant = \App\Models\ProductVariant::where(
            'id',
            $validated['variant_id']
        )
        ->where(
            'product_id',
            $validated['product_id']
        )
        ->first();

        if (!$variant) {
            return response()->json([
                'message' => 'Invalid product variant.',
            ], 422);
        }

        $imageData = $validated['design_image'];

        if (!str_starts_with($imageData, 'data:image/')) {
            return response()->json([
                'message' => 'Invalid design image.',
            ], 422);
        }

        $image = preg_replace(
            '/^data:image\/\w+;base64,/',
            '',
            $imageData
        );

        $image = base64_decode($image, true);

        if ($image === false) {
            return response()->json([
                'message' => 'Invalid image data.',
            ], 422);
        }

        $filename = 'designs/' . uniqid('', true) . '.png';

        Storage::disk('public')->put(
            $filename,
            $image
        );

        $logoFilename = null;

        if (!empty($validated['logo_image']) && str_starts_with($validated['logo_image'], 'data:image/')) {
            $logoImageData = preg_replace(
                '/^data:image\/\w+;base64,/',
                '',
                $validated['logo_image']
            );

            $logoImage = base64_decode($logoImageData, true);

            if ($logoImage !== false) {
                $logoFilename = 'designs/logos/' . uniqid('', true) . '.png';

                Storage::disk('public')->put(
                    $logoFilename,
                    $logoImage
                );
            }
        }

        $design = Design::create([
            'user_id' => auth('web')->id(),
            'design_image_path' => $filename,
            'logo_image_path' => $logoFilename,
            'canvas_json' => $validated['canvas_json'] ?? null,
        ]);


        $savedDesigns = $request->session()->get(
            'saved_designs',
            []
        );

        $savedDesigns[] = $design->id;

        $request->session()->put(
            'saved_designs',
            array_values(array_unique($savedDesigns))
        );

        return response()->json([
            'success' => true,
            'message' => 'Design saved successfully.',
            'design_id' => $design->id,
            'product_id' => $validated['product_id'],
            'variant_id' => $validated['variant_id'],
            'image_path' => $filename,
        ]);
    }
}
