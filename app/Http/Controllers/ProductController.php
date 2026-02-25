<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductDescriptionService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $descriptionService;

    public function __construct(ProductDescriptionService $descriptionService)
    {
        $this->descriptionService = $descriptionService;
    }

    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:100',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'generate_ai_description' => 'boolean',
            'language' => 'nullable|string|in:en,es,fr,de,fa',
        ]);

        $productData = $validated;
        $language = $validated['language'] ?? 'en';
        
        if ($request->boolean('generate_ai_description')) {
            $aiDescription = $this->descriptionService->generateDescription($productData, $language);
            $productData['ai_generated_description'] = $aiDescription;
        }

        $product = Product::create($productData);

        return redirect()->route('products.show', $product)
            ->with('success', 'Product created successfully!');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:100',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'generate_ai_description' => 'boolean',
            'language' => 'nullable|string|in:en,es,fr,de,fa',
        ]);

        $productData = $validated;
        $language = $validated['language'] ?? 'en';
        
        if ($request->boolean('generate_ai_description')) {
            $aiDescription = $this->descriptionService->generateDescription($productData, $language);
            $productData['ai_generated_description'] = $aiDescription;
        }

        $product->update($productData);

        return redirect()->route('products.show', $product)
            ->with('success', 'Product updated successfully!');
    }

    public function generateDescription(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:100',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'language' => 'nullable|string|in:en,es,fr,de,fa',
        ]);

        $language = $validated['language'] ?? 'en';
        $description = $this->descriptionService->generateDescription($validated, $language);

        return response()->json([
            'description' => $description
        ]);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
