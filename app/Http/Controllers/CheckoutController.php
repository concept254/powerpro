<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\Product;
use App\Support\Cart;
use App\Support\EnquiryService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show()
    {
        $lines = Cart::lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('shop.checkout', [
            'page' => $this->page('checkout', 'Checkout'),
            'lines' => $lines,
            'total' => $lines->sum('subtotal'),
        ]);
    }

    public function store(Request $request, EnquiryService $service)
    {
        $action = $request->input('action') === 'whatsapp' ? 'whatsapp' : 'quote';
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [$action === 'quote' ? 'required' : 'nullable', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:160'],
            'location' => ['nullable', 'string', 'max:160'],
            'message' => ['nullable', 'string', 'max:3000'],
        ]);

        $lines = Cart::lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $enquiry = $service->create($action, $data, $lines);
        Cart::clear();
        session(['last_enquiry' => $enquiry->id]);

        if ($action === 'whatsapp') {
            return redirect()->away($service->whatsappLink($enquiry));
        }

        return redirect()->route('checkout.done');
    }

    public function done(EnquiryService $service)
    {
        $enquiry = Enquiry::with('items')->find(session('last_enquiry'));
        if (! $enquiry) {
            return redirect()->route('shop.index');
        }

        return view('shop.done', [
            'page' => $this->page('checkout', 'Request received'),
            'enquiry' => $enquiry,
            'whatsapp' => $service->whatsappLink($enquiry),
        ]);
    }
}
