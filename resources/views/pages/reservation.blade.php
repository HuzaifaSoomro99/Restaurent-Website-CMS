@extends('layouts.app')

@section('title', 'Book a Table | Golden Website')

@section('meta_description', 'Reserve your table and enjoy authentic Indian cuisine.')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8 col-xl-7">

            <div class="text-center mb-5">

                <span class="text-warning fw-semibold">
                    TABLE RESERVATION
                </span>

                <h1 class="display-5 fw-bold mt-2">
                    Book Your Table
                </h1>

                <p class="text-secondary">
                    Complete the form below to request your reservation.
                </p>

            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please correct the following errors:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 shadow">

                <div class="card-body p-4 p-md-5">

                    <form action="{{ route('reservation.store') }}"
                          method="POST">

                        @csrf

                        {{-- Honeypot --}}
                        <div class="visually-hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text"
                                   name="website"
                                   id="website"
                                   tabindex="-1"
                                   autocomplete="off">
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label for="name" class="form-label">
                                    Full Name *
                                </label>

                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control"
                                       value="{{ old('name') }}"
                                       maxlength="100"
                                       autocomplete="name"
                                       required>

                            </div>

                            <div class="col-md-6">

                                <label for="phone" class="form-label">
                                    Phone Number *
                                </label>

                                <input type="tel"
                                       name="phone"
                                       id="phone"
                                       class="form-control"
                                       value="{{ old('phone') }}"
                                       maxlength="30"
                                       autocomplete="tel"
                                       required>

                            </div>

                            <div class="col-12">

                                <label for="email" class="form-label">
                                    Email Address *
                                </label>

                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="form-control"
                                       value="{{ old('email') }}"
                                       maxlength="150"
                                       autocomplete="email"
                                       required>

                            </div>

                            <div class="col-md-6">

                                <label for="reservation_date"
                                       class="form-label">
                                    Reservation Date *
                                </label>

                                <input type="date"
                                       name="reservation_date"
                                       id="reservation_date"
                                       class="form-control"
                                       min="{{ now()->toDateString() }}"
                                       value="{{ old('reservation_date') }}"
                                       required>

                            </div>

                            <div class="col-md-6">

                                <label for="reservation_time"
                                       class="form-label">
                                    Reservation Time *
                                </label>

                                <input type="time"
                                       name="reservation_time"
                                       id="reservation_time"
                                       class="form-control"
                                       value="{{ old('reservation_time') }}"
                                       required>

                            </div>

                            <div class="col-12">

                                <label for="guests" class="form-label">
                                    Number of Guests *
                                </label>

                                <select name="guests"
                                        id="guests"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        Select guests
                                    </option>

                                    @for($i = 1; $i <= 20; $i++)

                                        <option value="{{ $i }}"
                                            @selected(old('guests') == $i)>
                                            {{ $i }} {{ $i == 1 ? 'Guest' : 'Guests' }}
                                        </option>

                                    @endfor

                                </select>

                            </div>

                            <div class="col-12">

                                <label for="special_requests"
                                       class="form-label">
                                    Special Requests
                                </label>

                                <textarea name="special_requests"
                                          id="special_requests"
                                          class="form-control"
                                          rows="4"
                                          maxlength="1000"
                                          placeholder="Any dietary requirements or special requests?">{{ old('special_requests') }}</textarea>

                            </div>

                            <div class="col-12">

                                <button type="submit"
                                        class="btn btn-warning btn-lg w-100">

                                    Request Reservation

                                </button>

                            </div>

                        </div>

                    </form>

                    <p class="text-secondary small text-center mt-4 mb-0">
                        Your booking is a request and is not confirmed
                        until the restaurant contacts you.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection