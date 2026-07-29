@extends('layouts.app')

@section('title', $category['name'] ?? 'Category')

@section('content')
{{-- ============================================
     SINGLE CATEGORY PAGE — Build your category detail page here:

     1. CATEGORY HEADER
        - Category name + icon + description

     2. PRODUCT GRID
        - Cards for each product in this category
        - Each card: image + name + price + "Add to Cart" button

     DATA AVAILABLE:
     - $category — current category info (name, icon, description, slug)
     - $products — collection of products in this category
     - Each product has: id, title, details, price, image, category
============================================= --}}

<div class="container mx-auto px-4 py-8">
    <h1>{{ $category['name'] ?? 'Category' }}</h1>
    {{-- Your category products here --}}
</div>
@endsection
