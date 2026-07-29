@extends('layouts.app')

@section('title', 'Home')

@section('content')
{{-- ============================================
     HOME PAGE — Build your homepage here:

     1. HERO SECTION
        - Big headline + subtitle
        - CTA button (shop now, learn more, etc.)
        - Hero image or slider

     2. FEATURES / CATEGORIES
        - Grid of cards showing main features or product categories
        - Each card: icon/image + title + description + link

     3. POPULAR / FEATURED ITEMS
        - Display featured products, posts, or services
        - Use @foreach to loop through data passed from controller

     4. TESTIMONIALS / REVIEWS (optional)
        - Customer reviews or testimonials

     5. CALL TO ACTION
        - Final CTA section before footer

     DATA AVAILABLE:
     - Pass variables from controller: return view('welcome', ['items' => $items]);
     - Access them: @foreach($items as $item) ... @endforeach
============================================= --}}

<div class="container mx-auto px-4 py-8">
    <h1>Welcome to {{ config('app.name') }}</h1>
    {{-- Your homepage content here --}}
</div>
@endsection
