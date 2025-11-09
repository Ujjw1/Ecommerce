@extends('admin.layout')

@section('title', 'View Product')

@section('content')
<div class="max-w-4xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>
        <div class="space-x-2">
            <a href="{{ route('admin.products.edit', $product) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <a href="{{ route('admin.products.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to List
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover rounded-lg">
                    @else
                        <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Name</h3>
                        <p class="mt-1 text-lg text-gray-900">{{ $product->name }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Category</h3>
                        <p class="mt-1 text-lg text-gray-900">{{ $product->category->name }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Price</h3>
                        <p class="mt-1 text-lg font-bold text-gray-900">${{ number_format($product->price, 2) }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Stock</h3>
                        <p class="mt-1 text-lg text-gray-900">{{ $product->stock }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Status</h3>
                        @if($product->is_active)
                            <span class="mt-1 inline-flex px-2 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                        @else
                            <span class="mt-1 inline-flex px-2 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Slug</h3>
                        <p class="mt-1 text-sm text-gray-900">{{ $product->slug }}</p>
                    </div>
                </div>
            </div>
            <div class="mt-6">
                <h3 class="text-sm font-medium text-gray-500 mb-2">Description</h3>
                <p class="text-gray-900">{{ $product->description ?? 'No description provided.' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

