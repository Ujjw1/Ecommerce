@extends('admin.layout')

@section('title', 'View Category')

@section('content')
<div class="max-w-4xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h1>
        <div class="space-x-2">
            <a href="{{ route('admin.categories.edit', $category) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <a href="{{ route('admin.categories.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to List
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="p-6">
            <div class="space-y-4">
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Name</h3>
                    <p class="mt-1 text-lg text-gray-900">{{ $category->name }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Slug</h3>
                    <p class="mt-1 text-sm text-gray-900">{{ $category->slug }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Description</h3>
                    <p class="mt-1 text-gray-900">{{ $category->description ?? 'No description provided.' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Total Products</h3>
                    <p class="mt-1 text-lg font-bold text-gray-900">{{ $category->products->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($category->products->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Products in this Category</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($category->products as $product)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h3 class="font-medium text-gray-900">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">${{ number_format($product->price, 2) }}</p>
                            <p class="text-xs text-gray-400 mt-1">Stock: {{ $product->stock }}</p>
                            <a href="{{ route('admin.products.show', $product) }}" class="text-blue-600 hover:text-blue-900 text-sm mt-2 inline-block">View Product</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

