<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Display the wishlist.
     */
    public function index()
    {
        $wishlistItems = [];

        if (Auth::check()) {
            $wishlistItems = Wishlist::where('user_id', Auth::id())
                ->with('product.category')
                ->get();
        } else {
            $sessionId = session()->getId();
            $wishlistItems = Wishlist::where('session_id', $sessionId)
                ->with('product.category')
                ->get();
        }

        return view('wishlist.index', compact('wishlistItems'));
    }

    /**
     * Add product to wishlist.
     */
    public function add(Product $product)
    {
        if (!$product->is_active) {
            return back()->with('error', 'Product is not available.');
        }

        $userId = Auth::id();
        $sessionId = session()->getId();

        // Check if already in wishlist
        $existing = Wishlist::where('product_id', $product->id)
            ->where(function ($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })
            ->first();

        if ($existing) {
            return back()->with('error', 'Product is already in your wishlist.');
        }

        Wishlist::create([
            'user_id' => $userId,
            'session_id' => $userId ? null : $sessionId,
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Product added to wishlist!');
    }

    /**
     * Remove product from wishlist.
     */
    public function remove(Product $product)
    {
        $userId = Auth::id();
        $sessionId = session()->getId();

        Wishlist::where('product_id', $product->id)
            ->where(function ($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })
            ->delete();

        return back()->with('success', 'Product removed from wishlist!');
    }

    /**
     * Move wishlist item to cart.
     */
    public function moveToCart(Product $product)
    {
        $cart = session()->get('cart', []);
        
        if (!isset($cart[$product->id])) {
            $cart[$product->id] = [
                'quantity' => 1,
            ];
        } else {
            $cart[$product->id]['quantity'] += 1;
        }

        session()->put('cart', $cart);

        // Remove from wishlist
        $this->remove($product);

        return redirect()->route('cart.index')->with('success', 'Product moved to cart!');
    }
}
