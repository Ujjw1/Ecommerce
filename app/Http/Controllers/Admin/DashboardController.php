<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Statistics
        $stats = [
            'total_users' => User::where('is_admin', false)->count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue' => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
        ];

        // Recent users with last login
        $recent_users = User::where('is_admin', false)
            ->orderBy('last_login', 'desc')
            ->limit(10)
            ->get();

        // Active users (logged in within last 30 days)
        $active_users = User::where('is_admin', false)
            ->where('last_login', '>=', now()->subDays(30))
            ->count();

        // Recent orders
        $recent_orders = Order::with('user')
            ->latest()
            ->limit(10)
            ->get();

        // Products by category
        $products_by_category = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recent_users',
            'active_users',
            'recent_orders',
            'products_by_category'
        ));
    }
}
