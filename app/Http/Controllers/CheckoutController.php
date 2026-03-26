<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'security:auth']);
    }

    public function index()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    public function processStripe(Request $request)
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $lineItems = [];
        foreach ($cart as $id => $details) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $details['name'],
                    ],
                    'unit_amount' => $details['price'] * 100, // Stripe expects cents
                ],
                'quantity' => $details['quantity'],
            ];
        }

        // Add dummy shipping cost or modify as needed
        
        try {
            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('checkout.success'),
                'cancel_url' => route('checkout.cancel'),
            ]);

            return redirect()->away($session->url);
        } catch (\Exception $e) {
            return back()->with('error', 'Error processing Stripe payment: ' . $e->getMessage());
        }
    }

    public function processPayPal(Request $request)
    {
        // For PayPal standard integration using JS SDK in the frontend,
        // we usually handle the capture from the frontend or an API route.
        // Assuming the JS SDK handles the checkout flow directly on the page, 
        // we can optionally receive an order ID here to verify.
        
        // This is a placeholder for server-side PayPal execution if needed.
        // To keep it simple, we will mainly use the PayPal JS SDK on the frontend
        // and redirect to success from the JS callback.
        
        // If the JS SDK redirects here upon success, we can clear the cart.
        
        return $this->success();
    }

    public function success()
    {
        if (Session::has('cart') && count(Session::get('cart')) > 0) {
            $cart = Session::get('cart');
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            // Create Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'total' => $total,
                'status' => 'completed',
            ]);

            // Create OrderItems
            foreach ($cart as $id => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            Session::put('receipt', $cart);
            Session::put('receipt_total', $total);
            Session::put('receipt_date', now()->format('d/m/Y H:i:s'));
            Session::forget('cart');
        }

        $receipt = Session::get('receipt');
        if (!$receipt) {
            return redirect()->route('tienda')->with('success', '¡Pago procesado exitosamente!');
        }

        return view('checkout.success', [
            'receipt' => $receipt,
            'total' => Session::get('receipt_total'),
            'date' => Session::get('receipt_date')
        ]);
    }

    public function printReceipt()
    {
        $receipt = Session::get('receipt');
        if (!$receipt) {
            return redirect()->route('tienda');
        }

        return view('checkout.print', [
            'receipt' => $receipt,
            'total' => Session::get('receipt_total'),
            'date' => Session::get('receipt_date')
        ]);
    }

    public function cancel()
    {
        return redirect()->route('checkout.index')->with('error', 'Pago cancelado. Puedes intentarlo de nuevo.');
    }
}
