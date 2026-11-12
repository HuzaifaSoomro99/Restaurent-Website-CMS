@props([
    'categories',
    'menuTitle',
    'menuDescription'
])

@extends('layouts.app')

@section('title', $menuTitle . ' | Golden Website')

@section('content')

<section class="menu-hero">
    <div class="container text-center">
        <span class="section-label">Authentic Indian Cuisine</span>
        <h1>{{ $menuTitle }}</h1>
        <p>{{ $menuDescription }}</p>
    </div>
</section>

<section class="menu-section section-padding">
    <div class="container">

        {{-- Category Navigation --}}
        <div class="menu-category-nav mb-5">
            @foreach($categories as $category)
                <a href="#category-{{ $category->id }}"
                   class="menu-category-link">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        {{-- Categories --}}
        @forelse($categories as $category)

            <div class="menu-category-block"
                 id="category-{{ $category->id }}">

                <div class="text-center mb-4">
                    <h2>{{ $category->name }}</h2>

                    @if($category->description)
                        <p>{{ $category->description }}</p>
                    @endif
                </div>

                <div class="row g-4">

                    @forelse($category->items as $dish)

                        <div class="col-md-6 col-lg-4">

                            <div class="dish-card h-100">

                                @if($dish->image)
                                    <img
                                        src="{{ asset('storage/'.$dish->image) }}"
                                        alt="{{ $dish->name }}"
                                        loading="lazy">
                                @else
                                    <div class="dish-placeholder">
                                        <span>Indian Cuisine</span>
                                    </div>
                                @endif

                                <div class="dish-card-content">

                                    <h4>{{ $dish->name }}</h4>

                                    <p>{{ $dish->description }}</p>

                                    <div class="dietary-tags">

                                        @if($dish->is_vegetarian)
                                            <span class="dietary veg">Vegetarian</span>
                                        @endif

                                        @if($dish->is_vegan)
                                            <span class="dietary vegan">Vegan</span>
                                        @endif

                                        @if($dish->is_spicy)
                                            <span class="dietary spicy">Spicy</span>
                                        @endif

                                        @if($dish->is_gluten_free)
                                            <span class="dietary gluten">Gluten Free</span>
                                        @endif

                                    </div>

                                    <div class="dish-footer">
                                        <span class="dish-price">
                                            DKK {{ number_format((float)$dish->price, 2) }}
                                        </span>
                                    </div>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12 text-center">
                            <p>No dishes available in this category.</p>
                        </div>

                    @endforelse

                </div>

            </div>

        @empty

            <div class="text-center py-5">
                <h3>Menu Coming Soon</h3>
                <p>Our delicious menu will be available shortly.</p>
            </div>

        @endforelse

    </div>
</section>

@endsection