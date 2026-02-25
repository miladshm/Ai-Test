<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - {{ $product->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Edit Product</h1>
            <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-gray-900">← Back to Products</a>
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST" class="bg-white shadow-lg rounded-lg p-6">
            @csrf
            @method('PUT')
            
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Manual Description</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Price *</label>
                <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('price')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                <input type="text" id="category" name="category" value="{{ old('category', $product->category) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Features</label>
                <div id="features-container" class="space-y-2">
                    @if($product->features && count($product->features) > 0)
                        @foreach($product->features as $index => $feature)
                            <div class="flex gap-2">
                                <input type="text" name="features[]" value="{{ $feature }}"
                                    class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @if($index === 0)
                                    <button type="button" onclick="addFeature()" class="px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">+</button>
                                @else
                                    <button type="button" onclick="removeFeature(this)" class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">−</button>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="flex gap-2">
                            <input type="text" name="features[]" value="{{ old('features.0') }}"
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <button type="button" onclick="addFeature()" class="px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">+</button>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mb-6">
                <label for="language" class="block text-sm font-medium text-gray-700 mb-2">Description Language</label>
                <select id="language" name="language" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="en">English</option>
                    <option value="es">Español</option>
                    <option value="fr">Français</option>
                    <option value="de">Deutsch</option>
                    <option value="fa">فارسی (Persian)</option>
                </select>
            </div>

            @if($product->ai_generated_description)
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-2 flex items-center">
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded mr-2">Current AI Description</span>
                    </h3>
                    <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-4 rounded-lg border border-blue-200 mb-3">
                        <p class="text-gray-800">{{ $product->ai_generated_description }}</p>
                    </div>
                </div>
            @endif

            <div class="mb-6">
                <div class="flex items-center">
                    <input type="checkbox" id="generate_ai_description" name="generate_ai_description" value="1"
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="generate_ai_description" class="ml-2 block text-sm text-gray-900">
                        Generate new AI-powered description (will replace existing)
                    </label>
                </div>
            </div>

            <div class="mb-6">
                <button type="button" onclick="previewDescription()" 
                    class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition mb-3">
                    Preview AI Description
                </button>
                <div id="description-preview" class="hidden p-4 bg-gray-50 rounded-lg border border-gray-200"></div>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    Update Product
                </button>
                <a href="{{ route('products.show', $product) }}" class="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <script>
        function addFeature() {
            const container = document.getElementById('features-container');
            const div = document.createElement('div');
            div.className = 'flex gap-2';
            div.innerHTML = `
                <input type="text" name="features[]" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <button type="button" onclick="removeFeature(this)" class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">−</button>
            `;
            container.appendChild(div);
        }

        function removeFeature(button) {
            button.parentElement.remove();
        }

        async function previewDescription() {
            const formData = new FormData();
            formData.append('name', document.getElementById('name').value);
            formData.append('price', document.getElementById('price').value);
            formData.append('category', document.getElementById('category').value);
            formData.append('language', document.getElementById('language').value);
            
            const features = document.querySelectorAll('input[name="features[]"]');
            features.forEach(input => {
                if (input.value.trim()) {
                    formData.append('features[]', input.value);
                }
            });

            try {
                const response = await fetch('{{ route("products.generate-description") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const data = await response.json();
                const preview = document.getElementById('description-preview');
                preview.textContent = data.description;
                preview.classList.remove('hidden');
            } catch (error) {
                alert('Error generating description. Please try again.');
            }
        }
    </script>

    <meta name="csrf-token" content="{{ csrf_token() }}">
</body>
</html>
