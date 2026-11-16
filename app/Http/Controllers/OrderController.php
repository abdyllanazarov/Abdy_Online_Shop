<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of user's orders.
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors([
                'auth' => __('Please log in or register to view your orders.'),
            ]);
        }

        $userId = Auth::id();

        $orders = Order::with('items.product')
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Process checkout and save the order.
     */
    public function checkout(Request $request)
    {
        // Enforce user must be logged in to order!
        if (!Auth::check()) {
            session(['url.intended' => route('cart.index')]);
            return redirect()->route('login', ['redirect' => 'cart'])->withErrors([
                'auth' => __('Please log in or register to place an order.'),
            ]);
        }

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->withErrors([
                'cart' => __('Cart is empty'),
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'string', 'in:cash,card'],
        ]);

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $order = DB::transaction(function () use ($validated, $cart, $subtotal) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'delivery_address' => $validated['delivery_address'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
                'total_amount' => $subtotal,
                'payment_method' => $validated['payment_method'],
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            return $order;
        });

        // Clear cart after checkout
        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('success', __('Order created successfully!'));
    }

    /**
     * Display order details / receipt.
     */
    public function show(Order $order)
    {
        $order->load('items.product');

        // Security check: only order owner or admin can view
        if (Auth::check() && !Auth::user()->is_admin && $order->user_id !== null && $order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('orders.show', compact('order'));
    }
}
