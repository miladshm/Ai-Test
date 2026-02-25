<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>
            <div class="flex gap-3">
                <a href="{{ route('products.edit', $product) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    Edit Product
                </a>
                <a href="{{ route('products.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition">
                    Back to Products
                </a>
            </div>
        </div>

        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2">Category</h3>
                        <p class="text-lg text-gray-900">{{ $product->category ?? 'Not specified' }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2">Price</h3>
                        <p class="text-2xl font-bold text-green-600">${{ number_format($product->price, 2) }}</p>
                    </div>
                </div>

                @if($product->features && count($product->features) > 0)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Key Features</h3>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($product->features as $feature)
                                <li class="text-gray-700">{{ $feature }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($product->description)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Manual Description</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-700">{{ $product->description }}</p>
                        </div>
                    </div>
                @endif

                @if($product->ai_generated_description)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded mr-2">AI Generated</span>
                            Product Description
                        </h3>
                        <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-6 rounded-lg border border-blue-200">
                            <p class="text-gray-800 leading-relaxed">{{ $product->ai_generated_description }}</p>
                        </div>
                    </div>
                @endif

                <div class="border-t pt-6">
                    <div class="flex justify-between text-sm text-gray-500">
                        <span>Created: {{ $product->created_at->format('M d, Y') }}</span>
                        <span>Updated: {{ $product->updated_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
