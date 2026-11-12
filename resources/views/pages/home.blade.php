
@extends('layouts.app')

@section('title', 'Zaiqa-e-Pakistan | Restaurant & Take Away')

@section('meta_description', 'Discover authentic Pakistani cuisine, traditional flavours and delicious freshly prepared dishes at Zaiqa-e-Pakistan.')

@section('content')

    {{-- Hero Section --}}
    <section class="hero"
        style="background-image:
            linear-gradient(90deg, rgba(0,0,0,.78), rgba(0,0,0,.25)),
            url('{{ $settings?->hero_image
                ? asset('storage/'.$settings->hero_image)
                : 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?auto=format&fit=crop&w=2000&q=85' }}');">

        <div class="container">
            <div class="hero-content">

                <span class="hero-label">
                    {{ $settings?->hero_subtitle ?? 'Authentic Pakistani Cuisine' }}
                </span>

                <h1>
                    {{ $settings?->hero_heading ?? 'A Taste of Pakistan, Crafted with Love.' }}
                </h1>

                <p>
                    {{ $settings?->hero_description ?? 'Experience the rich flavours of Pakistan with traditional recipes, fresh ingredients, and a passion for exceptional food.' }}
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">

                    <a href="{{ url('/restaurant-menu') }}" class="btn btn-gold">
                        Explore Our Menu
                    </a>

                    <a href="{{ url('/reservation') }}" class="btn btn-outline-gold">
                        Book a Table
                    </a>

                </div>

            </div>
        </div>
    </section>


    {{-- Welcome Section --}}
    <section class="section-padding">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <div class="row g-3">

                        <div class="col-7">

                            <img
                                src="{{ $settings?->welcome_image
                                    ? asset('storage/'.$settings->welcome_image)
                                    : 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?auto=format&fit=crop&w=900&q=85' }}"
                                alt="Authentic Pakistani cuisine"
                                class="welcome-image"
                                loading="lazy">

                        </div>

                        <div class="col-5 d-flex flex-column gap-3">

                            <img
                                src="{{ $settings?->welcome_image_2
                                    ? asset('storage/'.$settings->welcome_image_2)
                                    : 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?auto=format&fit=crop&w=600&q=85' }}"
                                alt="Traditional Pakistani food"
                                class="welcome-small-image"
                                loading="lazy">

                            <img
                                src="{{ $settings?->welcome_image_3
                                    ? asset('storage/'.$settings->welcome_image_3)
                                    : 'https://images.unsplash.com/photo-1603894584373-5ac82b2ae398?auto=format&fit=crop&w=600&q=85' }}"
                                alt="Pakistani food specialities"
                                class="welcome-small-image"
                                loading="lazy">

                        </div>

                    </div>

                </div>

                <div class="col-lg-6">

                    <span class="section-label">
                        Welcome to {{ $settings?->restaurant_name ?? 'Zaiqa-e-Pakistan' }}
                    </span>

                    <h2 class="section-title">
                        {{ $settings?->welcome_heading ?? 'Bringing Authentic Pakistani Flavours to Your Table' }}
                    </h2>

                    <p class="lh-lg">
                        {{ $settings?->welcome_description ?? 'Welcome to Zaiqa-e-Pakistan, where traditional Pakistani recipes meet fresh ingredients, rich flavours and exceptional hospitality.' }}
                    </p>

                    <a href="{{ url('/restaurant-menu') }}" class="btn btn-gold mt-3">
                        Discover Our Menu
                    </a>

                </div>

            </div>

        </div>

    </section>


    {{-- Our Specialities / Popular Dishes --}}
    <section class="section-padding" style="background:var(--cream)">

        <div class="container">

            <div class="text-center mb-5">

                <span class="section-label">
                    {{ $settings?->specialities_heading ?? 'Our Specialities' }}
                </span>

                <h2 class="section-title">
                    {{ $settings?->popular_dishes_heading ?? 'Popular Dishes' }}
                </h2>

                <p>
                    {{ $settings?->popular_dishes_description ?? 'Discover our signature Pakistani dishes, prepared with authentic spices and fresh ingredients.' }}
                </p>

            </div>

            <div class="row g-4">

                @forelse($featuredDishes as $dish)

                    <div class="col-md-6 col-lg-4">

                        <div class="dish-card h-100">

                            @if($dish->image)
                                <img
                                    src="{{ asset('storage/'.$dish->image) }}"
                                    alt="{{ $dish->name }}"
                                    loading="lazy">
                            @else
                                <img
                                    src="https://images.unsplash.com/photo-1603894584373-5ac82b2ae398?auto=format&fit=crop&w=800&q=85"
                                    alt="{{ $dish->name }}"
                                    loading="lazy">
                            @endif

                            <div class="dish-card-content">

                                <h4>{{ $dish->name }}</h4>

                                <p>
                                    {{ $dish->description }}
                                </p>

                                <div class="d-flex flex-wrap gap-2 mb-3">

                                    @if($dish->is_vegetarian)
                                        <span class="badge bg-success">Vegetarian</span>
                                    @endif

                                    @if($dish->is_vegan)
                                        <span class="badge bg-success">Vegan</span>
                                    @endif

                                    @if($dish->is_spicy)
                                        <span class="badge bg-danger">Spicy</span>
                                    @endif

                                    @if($dish->is_gluten_free)
                                        <span class="badge bg-secondary">Gluten Free</span>
                                    @endif

                                </div>

                                <span class="dish-price">
                                    PKR {{ number_format((float) $dish->price, 2) }}
                                </span>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12 text-center">

                        <p class="text-muted">
                            Our featured dishes will be available here soon.
                        </p>

                    </div>

                @endforelse

            </div>

            <div class="text-center mt-5">

                <a href="{{ url('/restaurant-menu') }}" class="btn btn-gold">
                    View Full Menu
                </a>

            </div>

        </div>

    </section>


    {{-- Our Story --}}
    <section class="section-padding story-section">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <span class="section-label">Our Story</span>

                    <h2 class="section-title">
                        {{ $settings?->story_heading ?? 'Tradition, Taste & Hospitality' }}
                    </h2>

                    <p class="lh-lg">
                        {{ $settings?->story_description ?? 'Our passion for Pakistani food comes from generations of culinary traditions, authentic spices and recipes prepared with love and care.' }}
                    </p>

                    <a href="{{ url('/contact') }}" class="btn btn-gold mt-3">
                        Get in Touch
                    </a>

                </div>

                <div class="col-lg-6">

                    <img
                        src="{{ $settings?->story_image
                            ? asset('storage/'.$settings->story_image)
                            : 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1100&q=85' }}"
                        alt="Zaiqa-e-Pakistan restaurant interior"
                        class="story-image"
                        loading="lazy">

                </div>

            </div>

        </div>

    </section>


    {{-- Visit Us / Opening Hours --}}
    <section class="section-padding hours-section">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <span class="section-label">
                        {{ $settings?->visit_us_heading ?? 'Visit Us' }}
                    </span>

                    <h2 class="section-title">
                        Opening Hours
                    </h2>

                    <p class="text-white-50 lh-lg">
                        {{ $settings?->visit_us_description ?? 'Join us for authentic Pakistani flavours and a wonderful dining experience. We look forward to welcoming you.' }}
                    </p>

                    <a href="{{ url('/reservation') }}" class="btn btn-gold mt-3">
                        Reserve Your Table
                    </a>

                </div>

                <div class="col-lg-6">

                    {{-- Today's Special Hours --}}
                    @if($todaySpecialHours)

                        <div class="alert alert-warning mb-4">

                            <strong>
                                {{ $todaySpecialHours->label ?? 'Special Opening Hours' }}
                            </strong>

                            <div class="mt-1">

                                @if($todaySpecialHours->is_closed)
                                    We are closed today.
                                @else
                                    Open:
                                    {{ \Carbon\Carbon::parse($todaySpecialHours->opening_time)->format('h:i A') }}
                                    –
                                    {{ \Carbon\Carbon::parse($todaySpecialHours->closing_time)->format('h:i A') }}
                                @endif

                            </div>

                        </div>

                    @endif

                    {{-- Weekly Schedule --}}
                    @forelse($openingHours as $hour)

                        @php
                            $isToday = $hour->day_of_week === now()->format('l');

                            $useSpecialHours = $isToday && $todaySpecialHours;

                            $isClosed = $useSpecialHours
                                ? $todaySpecialHours->is_closed
                                : $hour->is_closed;

                            $openingTime = $useSpecialHours
                                ? $todaySpecialHours->opening_time
                                : $hour->opening_time;

                            $closingTime = $useSpecialHours
                                ? $todaySpecialHours->closing_time
                                : $hour->closing_time;
                        @endphp

                        <div class="hours-row {{ $isToday ? 'fw-bold' : '' }}">

                            <span>
                                {{ $hour->day_of_week }}

                                @if($isToday)
                                    <small>(Today)</small>
                                @endif
                            </span>

                            <span>

                                @if($isClosed)
                                    Closed
                                @else
                                    {{ \Carbon\Carbon::parse($openingTime)->format('h:i A') }}
                                    –
                                    {{ \Carbon\Carbon::parse($closingTime)->format('h:i A') }}
                                @endif

                            </span>

                        </div>

                    @empty

                        <div class="hours-row">
                            <span>Opening hours</span>
                            <span>Coming Soon</span>
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </section>


    {{-- Reservation CTA --}}
    <section class="reservation-banner">

        <div class="container">

            <span class="section-label">
                Your Table is Waiting
            </span>

            <h2 class="my-4">
                {{ $settings?->reservation_heading ?? 'Make Your Dining Experience Special' }}
            </h2>

            <p class="text-white-50 mb-4">
                {{ $settings?->reservation_description ?? 'Reserve your table and enjoy the authentic taste of Pakistani cuisine.' }}
            </p>

            <a href="{{ url('/reservation') }}" class="btn btn-gold">
                Book Your Table Now
            </a>

        </div>

    </section>

@endsection
