@extends('Layouts.layout1')

@section('title', 'Add Product | Online Shop')

@section('content')
<section class="py-16 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-6 max-w-3xl">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Add New Product</h1>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-lg shadow-md">
            @csrf

            <!-- Category -->
            <div class="mb-6">
                <label for="category_id" class="block text-gray-700 font-semibold mb-2">Category</label>
                <select name="category_id" id="category_id" class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">Select Category</option>
                    @foreach($categories as $name => $id)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Name -->
            <div class="mb-6">
                <label for="name" class="block text-gray-700 font-semibold mb-2">Product Name</label>
                <input type="text" name="name" id="name" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ old('name') }}">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label for="description" class="block text-gray-700 font-semibold mb-2">Description</label>
                <textarea name="description" id="description" class="w-full border border-gray-300 rounded px-3 py-2" rows="4">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Price -->
            <div class="mb-6">
                <label for="price" class="block text-gray-700 font-semibold mb-2">Price</label>
                <input type="number" step="0.01" name="price" id="price" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ old('price') }}">
                @error('price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Stock Quantity -->
            <div class="mb-6">
                <label for="stock_quantity" class="block text-gray-700 font-semibold mb-2">Stock Quantity</label>
                <input type="number" name="stock_quantity" id="stock_quantity" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ old('stock_quantity', 0) }}">
                @error('stock_quantity') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Image -->
            <div class="mb-6">
                <label for="image_url" class="block text-gray-700 font-semibold mb-2">Product Image</label>
                <input type="file" name="image_url" id="image_url" class="w-full">
                @error('image_url') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Submit -->
            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-500">Add Product</button>
            </div>
        </form>
    </div>
</section>
@endsection
