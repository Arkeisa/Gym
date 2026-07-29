@extends('layouts.app')

@section('title', 'Products')

@section('content')
{{-- ============================================
     PRODUCTS PAGE — Build your products listing here:

     1. PAGE HEADER
        - Title + search bar + category filter

     2. PRODUCTS BY CATEGORY
        - Section for each category
        - Category heading
        - Product grid: image + name + price + add-to-cart

     DATA AVAILABLE:
     - $categoryProducts — array of [info, products] pairs
     - Each info: icon, name, slug
     - Each product: id, title, details, price, image, category
============================================= --}}

<div class="container mx-auto px-4 py-8">
    <h1>Products</h1>
    {{-- Your products content here --}}
</div>
@endsection
