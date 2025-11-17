<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Products - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php
        $currencyService = new \App\Services\CurrencyService();
    @endphp
    <style>
        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 2000px 100%;
            animation: shimmer 2s infinite;
        }
        .product-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-4px);
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <!-- Modern Header -->
    <header class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('products.index') }}" class="flex items-center space-x-2 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center transform group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Shop</span>
                </a>
                <nav class="flex items-center space-x-4">
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-600 hover:text-gray-900 transition-colors group">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        @php
                            $cartCount = count(session('cart', []));
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center transform group-hover:scale-110 transition-transform shadow-lg">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                    @auth
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="text-sm font-medium text-gray-700 hidden sm:block">{{ Auth::user()->name }}</span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Logout</button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Login</a>
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white text-sm font-medium rounded-lg hover:shadow-lg transform hover:scale-105 transition-all">
                                Register
                            </a>
                        </div>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <!-- Hero Section -->
        <div class="mb-8 text-center">
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-3">
                Discover Amazing <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Products</span>
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">Find the perfect products for your needs</p>
        </div>

        <!-- Mobile Filter Toggle Button -->
        <button onclick="toggleFilters()" class="lg:hidden w-full mb-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold py-3.5 px-4 rounded-xl shadow-lg flex items-center justify-center gap-2 transition-all hover:shadow-xl transform hover:scale-[1.02]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
            </svg>
            <span>Show Filters</span>
        </button>

        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            <!-- Redesigned Modern Sidebar Filters -->
            <aside id="filters-sidebar" class="hidden lg:block w-full lg:w-80 flex-shrink-0">
                <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-2xl p-6 lg:p-8 lg:sticky lg:top-24 border border-gray-200/50">
                    <!-- Header with Icon -->
                    <div class="flex items-center justify-between mb-8 pb-6 border-b border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl flex items-center justify-center shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Filters</h2>
                                <p class="text-xs text-gray-500 mt-0.5">Refine your search</p>
                            </div>
                        </div>
                        <button onclick="clearFilters()" class="px-3 py-1.5 text-sm font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Clear
                        </button>
                    </div>
                    
                    <!-- Search Section -->
                    <div class="mb-6">
                        <label for="search" class="flex items-center gap-2 text-sm font-bold text-gray-700 mb-3">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Search Products
                        </label>
                        <div class="relative group">
                            <input type="text" 
                                   id="search" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Type to search..."
                                   class="w-full pl-12 pr-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all shadow-sm hover:shadow-md group-hover:border-gray-300"
                                   onkeyup="handleSearch(this.value)">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                <svg class="w-5 h-5 text-gray-400 group-focus-within:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div class="mb-6">
                        <label for="category" class="flex items-center gap-2 text-sm font-bold text-gray-700 mb-3">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            Category
                        </label>
                        <div class="relative">
                            <select id="category" 
                                    name="category"
                                    onchange="applyFilters()"
                                    class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all shadow-sm hover:shadow-md appearance-none cursor-pointer">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Price Range Filter -->
                    <div class="mb-6">
                        <label class="flex items-center gap-2 text-sm font-bold text-gray-700 mb-3">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Price Range
                        </label>
                        <div class="space-y-3">
                            <div class="flex gap-3">
                                <div class="flex-1">
                                    <label for="min_price" class="block text-xs text-gray-500 mb-1.5">Min Price</label>
                                    <div class="relative">
                                        <input type="number" 
                                               id="min_price" 
                                               name="min_price" 
                                               value="{{ request('min_price', $minPrice) }}"
                                               placeholder="0.00"
                                               step="0.01"
                                               min="0"
                                               onchange="applyFilters()"
                                               class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all shadow-sm hover:shadow-md">
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <label for="max_price" class="block text-xs text-gray-500 mb-1.5">Max Price</label>
                                    <div class="relative">
                                        <input type="number" 
                                               id="max_price" 
                                               name="max_price" 
                                               value="{{ request('max_price', $maxPrice) }}"
                                               placeholder="0.00"
                                               step="0.01"
                                               min="0"
                                               onchange="applyFilters()"
                                               class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all shadow-sm hover:shadow-md">
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-gray-500 bg-gray-50 px-3 py-2 rounded-lg">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Range: {{ $currencyService->format($minPrice, session()->get('currency', 'USD')) }} - {{ $currencyService->format($maxPrice, session()->get('currency', 'USD')) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Active Filters Badge -->
                    @if(request('search') || request('category') || request('min_price') || request('max_price'))
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <p class="text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wide">Active Filters</p>
                            <div class="flex flex-wrap gap-2">
                                @if(request('search'))
                                    <span class="px-3 py-1.5 bg-blue-100 text-blue-700 text-xs font-medium rounded-full flex items-center gap-1.5">
                                        Search: {{ request('search') }}
                                        <button onclick="clearSearch()" class="hover:text-blue-900">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </span>
                                @endif
                                @if(request('category'))
                                    <span class="px-3 py-1.5 bg-purple-100 text-purple-700 text-xs font-medium rounded-full flex items-center gap-1.5">
                                        {{ $categories->firstWhere('id', request('category'))->name ?? 'Category' }}
                                        <button onclick="clearCategory()" class="hover:text-purple-900">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 min-w-0">
                <!-- Redesigned Sort and Results Count -->
                <div class="bg-white/90 backdrop-blur-md rounded-2xl shadow-xl p-5 sm:p-6 mb-6 border border-gray-200/50">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl flex items-center justify-center shadow-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">
                                    Showing <span class="font-bold text-gray-900">{{ $products->firstItem() ?? 0 }}</span> to 
                                    <span class="font-bold text-gray-900">{{ $products->lastItem() ?? 0 }}</span> of 
                                    <span class="font-bold text-gray-900">{{ $products->total() }}</span> products
                                </p>
                                <p class="text-xs text-gray-500 mt-0.5">Found matching results</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            <label for="sort" class="flex items-center gap-2 text-sm font-bold text-gray-700 whitespace-nowrap">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"></path>
                                </svg>
                                Sort:
                            </label>
                            <div class="relative flex-1 sm:flex-initial">
                                <select id="sort" 
                                        name="sort"
                                        onchange="applyFilters()"
                                        class="w-full sm:w-auto px-4 py-2.5 pr-10 rounded-xl border-2 border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all shadow-sm hover:shadow-md appearance-none cursor-pointer">
                                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                </select>
                                <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loading Skeleton -->
                <div id="skeleton-loader" class="hidden">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @for($i = 0; $i < 8; $i++)
                            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                                <div class="skeleton w-full h-64"></div>
                                <div class="p-5 space-y-3">
                                    <div class="skeleton h-4 w-20 rounded"></div>
                                    <div class="skeleton h-6 w-full rounded"></div>
                                    <div class="skeleton h-4 w-3/4 rounded"></div>
                                    <div class="flex justify-between items-center pt-2">
                                        <div class="skeleton h-6 w-24 rounded"></div>
                                        <div class="skeleton h-4 w-16 rounded"></div>
                                    </div>
                                    <div class="skeleton h-10 w-full rounded-xl mt-4"></div>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Products Grid -->
                <div id="products-container">
                    @if($products->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 items-stretch">
                            @foreach($products as $product)
                                <div class="product-card bg-white rounded-3xl shadow-xl hover:shadow-2xl overflow-hidden border border-gray-200/50 flex flex-col group transition-all duration-300 hover:-translate-y-2">
                                    <!-- Image Section with Overlay -->
                                    <div class="relative overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100">
                                        <a href="{{ route('products.show', $product) }}" class="block relative">
                                            @if($product->image)
                                                <div class="aspect-square w-full overflow-hidden">
                                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                                         alt="{{ $product->name }}" 
                                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out"
                                                         loading="lazy">
                                                </div>
                                            @else
                                                <div class="aspect-square w-full bg-gradient-to-br from-gray-100 via-gray-200 to-gray-300 flex items-center justify-center">
                                                    <svg class="w-24 h-24 text-gray-400 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                            <!-- Gradient Overlay on Hover -->
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                        </a>
                                        
                                        <!-- Category Badge -->
                                        <div class="absolute top-4 left-4 z-10 max-w-[calc(100%-8rem)]">
                                            <span class="px-3 py-1.5 text-xs font-bold text-white bg-gradient-to-r from-blue-600/90 to-purple-600/90 backdrop-blur-md rounded-full shadow-lg border border-white/20 block truncate">
                                                {{ $product->category->name ?? 'Uncategorized' }}
                                            </span>
                                        </div>
                                        
                                        <!-- Stock Badge -->
                                        @if($product->stock <= 0)
                                            <div class="absolute top-4 right-4 z-10">
                                                <span class="px-3 py-1.5 text-xs font-bold text-white bg-gradient-to-r from-red-500/90 to-pink-500/90 backdrop-blur-md rounded-full shadow-lg border border-white/20">
                                                    Out of Stock
                                                </span>
                                            </div>
                                        @elseif($product->stock < 10)
                                            <div class="absolute top-4 right-4 z-10">
                                                <span class="px-3 py-1.5 text-xs font-bold text-white bg-gradient-to-r from-orange-500/90 to-red-500/90 backdrop-blur-md rounded-full shadow-lg border border-white/20">
                                                    Only {{ $product->stock }} left
                                                </span>
                                            </div>
                                        @else
                                            <!-- Wishlist Button (only show when stock badge is not shown) -->
                                            <div class="absolute top-4 right-4 z-10">
                                                @php
                                                    $inWishlist = in_array($product->id, $wishlistProductIds ?? []);
                                                @endphp
                                                <form action="{{ $inWishlist ? route('wishlist.remove', $product) : route('wishlist.add', $product) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="p-2 bg-white/90 backdrop-blur-sm rounded-full shadow-lg hover:bg-white transition-all transform hover:scale-110">
                                                        <svg class="w-5 h-5 {{ $inWishlist ? 'text-red-500 fill-current' : 'text-gray-600' }}" fill="{{ $inWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                        
                                        <!-- Quick View Overlay -->
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                            <a href="{{ route('products.show', $product) }}" class="px-6 py-3 bg-white/90 backdrop-blur-sm text-gray-900 font-semibold rounded-xl transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 hover:bg-white hover:scale-105">
                                                Quick View
                                            </a>
                                        </div>
                                    </div>
                                    
                                    <!-- Content Section -->
                                    <div class="p-5 flex-1 flex flex-col bg-white min-h-0">
                                        <a href="{{ route('products.show', $product) }}" class="flex-1 mb-4 min-h-0">
                                            <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors leading-tight min-h-[3rem]">
                                                {{ $product->name }}
                                            </h3>
                                            @if($product->description)
                                                <p class="text-sm text-gray-500 mb-4 line-clamp-2 leading-relaxed min-h-[2.5rem]">
                                                    {{ \Illuminate\Support\Str::limit($product->description, 70) }}
                                                </p>
                                            @else
                                                <p class="text-sm text-gray-400 mb-4 italic min-h-[2.5rem]">
                                                    No description available
                                                </p>
                                            @endif
                                            
                                            <!-- Price and Stock Info -->
                                            <div class="flex items-end justify-between mb-4 pb-4 border-b border-gray-100 gap-2">
                                                <div class="flex-1 min-w-0">
                                                    <span class="text-2xl sm:text-3xl font-extrabold bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent block truncate">
                                                        ${{ number_format($product->price, 2) }}
                                                    </span>
                                                </div>
                                                @if($product->stock > 0)
                                                    <div class="flex items-center gap-1 text-xs text-gray-500 flex-shrink-0">
                                                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        <span class="font-medium whitespace-nowrap">{{ $product->stock }} left</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </a>
                                        
                                        <!-- Action Buttons -->
                                        @if($product->stock > 0)
                                            <div class="flex gap-2 mt-auto">
                                                <form action="{{ route('cart.buyNow', $product) }}" method="POST" class="flex-1 min-w-0">
                                                    @csrf
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="w-full bg-gradient-to-r from-green-500 via-emerald-500 to-teal-500 hover:from-green-600 hover:via-emerald-600 hover:to-teal-600 text-white font-bold py-2.5 px-3 sm:px-4 rounded-xl transition-all transform hover:scale-105 hover:shadow-xl flex items-center justify-center gap-1.5 shadow-lg shadow-green-500/30 text-sm sm:text-base">
                                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                                        </svg>
                                                        <span class="truncate">Buy Now</span>
                                                    </button>
                                                </form>
                                                <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1 min-w-0">
                                                    @csrf
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="w-full bg-white border-2 border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white font-bold py-2.5 px-3 sm:px-4 rounded-xl transition-all transform hover:scale-105 hover:shadow-lg flex items-center justify-center gap-1.5 group text-sm sm:text-base">
                                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 group-hover:rotate-12 transition-transform flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                        </svg>
                                                        <span class="truncate">Add</span>
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <button disabled class="w-full bg-gray-200 text-gray-400 font-bold py-2.5 px-4 rounded-xl cursor-not-allowed flex items-center justify-center gap-2 text-sm sm:text-base mt-auto">
                                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                                <span>Out of Stock</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Modern Pagination -->
                        <div class="mt-8 flex justify-center">
                            {{ $products->links() }}
                        </div>
                    @else
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg p-12 text-center border border-gray-100">
                            <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center">
                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">No products found</h3>
                            <p class="text-gray-600 mb-6">Try adjusting your search or filter criteria.</p>
                            <button onclick="clearFilters()" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:shadow-lg transform hover:scale-105 transition-all">
                                Clear Filters
                            </button>
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>

    <script>
        let searchTimeout;
        let isLoading = false;
        
        function showSkeleton() {
            document.getElementById('skeleton-loader').classList.remove('hidden');
            document.getElementById('products-container').classList.add('opacity-50', 'pointer-events-none');
            isLoading = true;
        }
        
        function hideSkeleton() {
            document.getElementById('skeleton-loader').classList.add('hidden');
            document.getElementById('products-container').classList.remove('opacity-50', 'pointer-events-none');
            isLoading = false;
        }
        
        function handleSearch(value) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                applyFilters();
            }, 500);
        }

        function applyFilters() {
            if (isLoading) return;
            
            showSkeleton();
            
            const params = new URLSearchParams();
            
            const search = document.getElementById('search').value.trim();
            if (search) params.set('search', search);
            
            const category = document.getElementById('category').value;
            if (category) params.set('category', category);
            
            const minPrice = document.getElementById('min_price').value;
            const maxPrice = document.getElementById('max_price').value;
            if (minPrice && minPrice > 0) params.set('min_price', minPrice);
            if (maxPrice && maxPrice > 0) params.set('max_price', maxPrice);
            
            const sort = document.getElementById('sort').value;
            if (sort && sort !== 'newest') params.set('sort', sort);
            
            const queryString = params.toString();
            window.location.href = '{{ route("products.index") }}' + (queryString ? '?' + queryString : '');
        }

        function clearFilters() {
            document.getElementById('search').value = '';
            document.getElementById('category').value = '';
            document.getElementById('min_price').value = '{{ $minPrice }}';
            document.getElementById('max_price').value = '{{ $maxPrice }}';
            document.getElementById('sort').value = 'newest';
            
            window.location.href = '{{ route("products.index") }}';
        }

        function clearSearch() {
            document.getElementById('search').value = '';
            applyFilters();
        }

        function clearCategory() {
            document.getElementById('category').value = '';
            applyFilters();
        }

        function toggleFilters() {
            const sidebar = document.getElementById('filters-sidebar');
            sidebar.classList.toggle('hidden');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search');
            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        clearTimeout(searchTimeout);
                        applyFilters();
                    }
                });
            }
            
            // Show skeleton on page load if there's a delay
            const productsContainer = document.getElementById('products-container');
            if (productsContainer) {
                const images = productsContainer.querySelectorAll('img');
                let loadedImages = 0;
                
                images.forEach(img => {
                    if (img.complete) {
                        loadedImages++;
                    } else {
                        img.addEventListener('load', () => {
                            loadedImages++;
                            if (loadedImages === images.length) {
                                hideSkeleton();
                            }
                        });
                    }
                });
                
                if (images.length === 0 || loadedImages === images.length) {
                    hideSkeleton();
                }
            }
        });
    </script>
</body>
</html>
