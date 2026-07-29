@extends('layouts.app')

@section('title', 'Cart')

@section('content')
{{-- ============================================
     CART PAGE — Build your shopping cart here:

     1. CART ITEMS TABLE
        - Product image + name + price
        - Quantity selector (+ / - buttons)
        - Subtotal per item
        - Remove button

     2. CART SUMMARY
        - Subtotal
        - Discount code input + apply button
        - Shipping cost
        - Total
        - Checkout button

     3. EMPTY CART MESSAGE
        - Show when cart is empty with "Continue Shopping" link

     DATA AVAILABLE:
     - $cartItems — collection of cart items (passed from controller)
     - Each item has: id, title, price, quantity, image, details

     JS INTERACTIONS:
     - Quantity change → POST /update-cart/{id}
     - Remove item → POST /remove-cart/{id}
     - Checkout → POST /confirm-order
============================================= --}}

<div class="container mx-auto px-4 py-8">
    <h1>Shopping Cart</h1>
    {{-- Your cart content here --}}
</div>
@endsection
