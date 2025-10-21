@extends('Layouts.layout1')

@section('title', 'Products | Online Shop')

@section('content')
<section class="py-16 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Products</h1>
            @auth
                <a href="{{ route('products.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow">
                    + Add Product
                </a>
            @endauth
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 text-green-800 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- Product Cards -->
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($products as $product)
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <!-- Image -->
                        <div class="h-48 bg-gray-100 flex items-center justify-center">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-gray-400 italic">No Image</span>
                            @endif
                        </div>

                        <!-- Details -->
                        <div class="p-5">
                            <h2 class="text-lg font-bold text-gray-800 truncate">{{ $product->name }}</h2>
                            <p class="text-sm text-gray-500 mb-2">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </p>

                            <div class="flex justify-between items-center mt-4">
                                <p class="text-indigo-600 font-semibold text-lg">${{ number_format($product->price, 2) }}</p>
                                <span class="text-gray-600 text-sm">Stock: {{ $product->stock_quantity }}</span>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-between items-center mt-5">
                                @auth
                                <a href="{{ route('products.show', $product->id) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium text-sm">View</a>

                                    <div class="flex space-x-3">
                                        <a href="{{ route('products.edit', $product->id) }}"
                                           class="text-yellow-600 hover:text-yellow-800 font-medium text-sm">Edit</a>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-800 font-medium text-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-gray-500 py-16">
                No products found.
            </div>
        @endif
    </div>
</section>
@endsection
