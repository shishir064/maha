@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-slate-50 p-4 sm:p-6">

        {{-- Header --}}
        <div class="mb-6">
            <p class="text-sm text-slate-500">Catalog / Products</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-800">Create Product</h1>
            <p class="mt-1 text-sm text-slate-500">
                Add a new product to your inventory.
            </p>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
            class="mx-auto max-w-6xl space-y-6">
            @csrf

            {{-- Basic Information --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="mb-5 border-b border-slate-100 pb-3 text-lg font-semibold text-slate-800">
                    Basic Information
                </h2>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">


                    {{-- Product Name --}}
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Product Name <span class="text-red-500">*</span>
                        </label>

                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            placeholder="Enter product name" required minlength="2" maxlength="255"
                            class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100 @error('name') border-red-500 @else border-slate-300 @enderror">

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- SKU / Product Code --}}
                    <div>
                        <label for="sku" class="mb-1.5 block text-sm font-medium text-slate-700">
                            SKU / Product Code
                        </label>

                        <input type="text" name="sku" id="sku" value="{{ old('sku') }}"
                            placeholder="e.g. PROD-001" maxlength="100"
                            class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100 @error('sku') border-red-500 @else border-slate-300 @enderror">

                        @error('sku')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="md:col-span-2">
                        <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Description<span class="text-red-500">*</span>
                        </label>

                        <textarea name="description" id="description" rows="3" maxlength="5000" placeholder="Describe the product..."
                            class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100 @error('description') border-red-500 @else border-slate-300 @enderror">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category_id" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Category <span class="text-red-500">*</span>
                        </label>


                        <select name="category_id" id="category_id" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none @error('category_id') border-red-500 @enderror">

                            <option value="">Select category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                    </div>

                    <div>
                        <label for="brand_id" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Brand <span class="text-red-500">*</span>
                        </label>

                        <select name="brand_id" id="brand_id" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none @error('brand_id') border-red-500 @enderror">

                            <option value="">Select Brand</option>

                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" @selected(old('brand_id') == $brand->id)>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('brand_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Type of Audience <span class="text-red-500">*</span>
                        </label>

                        <div class="space-y-2 rounded-lg border border-slate-300 bg-white p-3">
                            @foreach ($types as $type)
                                <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" name="types_of_audiance[]" value="{{ $type->id }}"
                                        @checked(in_array($type->id, old('types_of_audiance', [])))
                                        class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500">

                                    {{ $type->name }}
                                </label>
                            @endforeach
                        </div>

                        @error('types_of_audiance')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        @error('types_of_audiance.*')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                            <option value="1" @selected(old('status', '1') == '1')>Available</option>
                            <option value="0" @selected(old('status') === '0')>Unavailable</option>
                        </select>
                    </div>

                </div>
            </div>


            {{-- Pricing --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="mb-5 border-b border-slate-100 pb-3 text-lg font-semibold text-slate-800">
                    Pricing Information
                </h2>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                    {{-- Purchase Price --}}
                    <div>
                        <label for="purchase_price" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Purchase Price
                        </label>

                        <input type="number" name="purchase_price" id="purchase_price" value="{{ old('purchase_price') }}"
                            min="0" step="0.01" placeholder="0.00"
                            class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100 @error('purchase_price') border-red-500 @else border-slate-300 @enderror">

                        @error('purchase_price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Selling Price --}}
                    <div>
                        <label for="price" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Selling Price <span class="text-red-500">*</span>
                        </label>

                        <input type="number" name="price" id="price" value="{{ old('price') }}" min="0"
                            step="0.01" placeholder="0.00" required
                            class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100 @error('price') border-red-500 @else border-slate-300 @enderror">

                        @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Discount --}}
                    <div>
                        <label for="discount" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Discount (%)
                        </label>

                        <input type="number" name="discount" id="discount" value="{{ old('discount') }}"
                            min="0" max="100" step="0.01" placeholder="Optional"
                            class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100 @error('discount') border-red-500 @else border-slate-300 @enderror">

                        @error('discount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="hidden" name="hide_price" value="0">

                        <input type="checkbox" name="hide_price" value="1" id="hide_price"
                            @checked(old('hide_price', $product->hide_price ?? false)) class="h-4 w-4 rounded border-gray-300 text-teal-600">

                        <label for="hide_price" class="text-sm font-medium text-gray-700">
                            Hide Product Price
                        </label>
                    </div>

                </div>
            </div>



            {{-- Inventory --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="mb-5 border-b border-slate-100 pb-3 text-lg font-semibold text-slate-800">
                    Inventory & Shipping
                </h2>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                    {{-- Stock Quantity --}}
                    <div>
                        <label for="stock" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Stock Quantity <span class="text-red-500">*</span>
                        </label>

                        <input type="number" name="stock" id="stock" value="{{ old('stock', 0) }}"
                            min="0" step="1" required
                            class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100 @error('stock') border-red-500 @else border-slate-300 @enderror">

                        @error('stock')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Weight --}}
                    <div>
                        <label for="weight" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Weight (kg)
                        </label>

                        <input type="number" name="weight" id="weight" value="{{ old('weight') }}" min="0"
                            step="0.01" placeholder="e.g. 0.50"
                            class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100 @error('weight') border-red-500 @else border-slate-300 @enderror">

                        @error('weight')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>




            {{-- Product Images --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="mb-5 border-b border-slate-100 pb-3 text-lg font-semibold text-slate-800">
                    Product Media
                </h2>

                <div>
                    <label for="images" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Product Images <span class="text-red-500">*</span>
                    </label>

                    <input type="file" name="images[]" id="images" accept=".jpg,.jpeg,.png,.webp" multiple
                        onchange="previewImages(event)"
                        class="block w-full rounded-lg border border-slate-300 text-sm text-slate-600 file:mr-4 file:border-0 file:bg-teal-50 file:px-4 file:py-2.5 file:font-medium file:text-teal-700 hover:file:bg-teal-100">

                    <p class="mt-1.5 text-xs text-slate-500">
                        You can select multiple images. Allowed formats: JPG, JPEG, PNG, WEBP.
                    </p>

                    @error('images')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    @error('images.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    {{-- Image Preview --}}

                    {{-- Image Preview --}}
                    <div id="preview-container" class="mt-5 hidden">
                        <h3 class="mb-3 text-sm font-semibold text-slate-700">
                            Selected Images
                        </h3>

                        <div id="image-previews" class="flex flex-wrap gap-4"></div>

                        <input type="hidden" name="primary_image_index" id="primary_image_index" value="0">

                        <p class="mt-3 text-xs text-slate-500">
                            Select which image should be displayed as the main product image.
                        </p>
                    </div>

                </div>
            </div>

            <script>
                let selectedFiles = [];
                let primaryFile = null;

                function previewImages(event) {
                    const newFiles = Array.from(event.target.files);

                    newFiles.forEach(file => {
                        if (!file.type.startsWith('image/')) {
                            alert('Please select valid image files.');
                            return;
                        }

                        selectedFiles.push(file);
                    });

                    // First uploaded image becomes primary by default
                    if (!primaryFile && selectedFiles.length > 0) {
                        primaryFile = selectedFiles[0];
                    }

                    updateImagePreview();
                }

                function updateImagePreview() {
                    const container = document.getElementById('preview-container');
                    const previews = document.getElementById('image-previews');
                    const input = document.getElementById('images');
                    const primaryInput = document.getElementById('primary_image_index');

                    previews.innerHTML = '';

                    const dataTransfer = new DataTransfer();

                    selectedFiles.forEach((file, index) => {
                        dataTransfer.items.add(file);

                        const div = document.createElement('div');
                        div.className = 'relative rounded-xl border p-2 ' +
                            (file === primaryFile ?
                                'border-teal-500 bg-teal-50' :
                                'border-slate-200 bg-white');

                        const img = document.createElement('img');
                        img.className = 'h-32 w-32 rounded-lg object-contain bg-slate-50 p-1';

                        const reader = new FileReader();

                        reader.onload = function(e) {
                            img.src = e.target.result;
                        };

                        reader.readAsDataURL(file);

                        // Primary badge
                        if (file === primaryFile) {
                            const badge = document.createElement('span');
                            badge.textContent = 'Primary';
                            badge.className =
                                'absolute left-3 top-3 rounded-md bg-teal-600 px-2 py-1 text-xs font-semibold text-white';

                            div.appendChild(badge);
                        }

                        // Set Primary button
                        const primaryButton = document.createElement('button');
                        primaryButton.type = 'button';
                        primaryButton.textContent =
                            file === primaryFile ? 'Primary Image' : 'Set as Primary';

                        primaryButton.className =
                            'mt-2 w-full rounded-lg px-2 py-2 text-xs font-semibold ' +
                            (file === primaryFile ?
                                'bg-teal-600 text-white' :
                                'bg-slate-100 text-slate-700 hover:bg-teal-100');

                        primaryButton.onclick = function() {
                            primaryFile = file;
                            updateImagePreview();
                        };

                        // Remove button
                        const removeButton = document.createElement('button');
                        removeButton.type = 'button';
                        removeButton.innerHTML = '&times;';
                        removeButton.className =
                            'absolute -right-2 -top-2 flex h-7 w-7 items-center justify-center rounded-full bg-red-500 text-white shadow hover:bg-red-600';

                        removeButton.onclick = function() {
                            selectedFiles = selectedFiles.filter(f => f !== file);

                            if (primaryFile === file) {
                                primaryFile = selectedFiles[0] || null;
                            }

                            updateImagePreview();
                        };

                        div.appendChild(img);
                        div.appendChild(primaryButton);
                        div.appendChild(removeButton);

                        previews.appendChild(div);
                    });

                    // Update actual file input
                    input.files = dataTransfer.files;

                    // Send selected primary image index to Laravel
                    primaryInput.value = selectedFiles.indexOf(primaryFile);

                    container.classList.toggle('hidden', selectedFiles.length === 0);
                }
            </script>




            {{-- Actions --}}
            <div class="flex flex-wrap items-center justify-end gap-3 pb-6">
                <a href="#"
                    class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                    class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                    Create Product
                </button>
            </div>

        </form>
    </div>
@endsection
