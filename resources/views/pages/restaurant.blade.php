
@extends('layouts.app')

@section('title', 'Restaurant Menu | Golden Website')

@section('content')

<div class="container py-5">

    {{-- Page Heading --}}
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold">Restaurant Menu</h1>

        <p class="text-muted">
            Discover our authentic Indian dishes, freshly prepared with passion.
        </p>
    </div>

    {{-- Menu Categories --}}
    @forelse($categories as $category)

        <section class="mb-5">

            <div class="text-center mb-4">
                <h2 class="fw-bold">{{ $category->name }}</h2>

                @if($category->description)
                    <p class="text-muted">
                        {{ $category->description }}
                    </p>
                @endif
            </div>

            <div class="row g-4">

                @forelse($category->items as $item)

                    <div class="col-md-6 col-lg-4">

                        <div class="card h-100 border-0 shadow-sm">

                            {{-- Dish Image --}}
                            @if($item->image)
                                <div class="ratio ratio-4x3">
                                    <img
                                        src="{{ asset('storage/' . $item->image) }}"
                                        alt="{{ $item->name }}"
                                        class="card-img-top object-fit-cover"
                                        loading="lazy"
                                    >
                                </div>
                            @endif

                            <div class="card-body">

                                <div class="d-flex justify-content-between gap-3">

                                    <h5 class="fw-bold mb-2">
                                        {{ $item->name }}
                                    </h5>

                                    <span class="fw-bold text-nowrap">
                                        DKK {{ number_format((float) $item->price, 2) }}
                                    </span>

                                </div>

                                @if($item->description)
                                    <p class="text-muted">
                                        {{ $item->description }}
                                    </p>
                                @endif

                                {{-- Dietary Tags --}}
                                <div class="d-flex flex-wrap gap-2 mt-3">

                                    @if($item->is_vegetarian)
                                        <span class="badge bg-success">
                                            🌱 Vegetarian
                                        </span>
                                    @endif

                                    @if($item->is_vegan)
                                        <span class="badge bg-success">
                                            🌿 Vegan
                                        </span>
                                    @endif

                                    @if($item->is_spicy)
                                        <span class="badge bg-danger">
                                            🌶️ Spicy
                                        </span>
                                    @endif

                                    @if($item->is_gluten_free)
                                        <span class="badge bg-info text-dark">
                                            Gluten Free
                                        </span>
                                    @endif

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12 text-center">
                        <p class="text-muted">
                            No dishes available in this category.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

    @empty

        <div class="text-center py-5">
            <h4>No menu available</h4>
            <p class="text-muted">Please check back later.</p>
        </div>

    @endforelse

</div>

@endsection
