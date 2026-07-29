@extends('layouts.app')

@section('title', 'Categories')

@section('content')
{{-- ============================================
     CATEGORIES PAGE — Build your categories listing here:

     1. PAGE HEADER
        - Title + description

     2. CATEGORY GRID
        - Cards for each category
        - Each card: icon/image + name + description + product count
        - Link to /category/{slug}

     DATA AVAILABLE:
     - $categories — array/collection of categories (passed from controller)
     - Each category has: icon, name, slug, description
============================================= --}}

<div class="container mx-auto px-4 py-8">
    <h1>Categories</h1>
    {{-- Your categories content here --}}
</div>
@endsection
