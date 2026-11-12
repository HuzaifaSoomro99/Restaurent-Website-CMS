
@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h1>Contact Us</h1>
            <p>We would love to hear from you. Get in touch with our team.</p>
        </div>

        <div class="row g-5">

            <div class="col-lg-7">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="d-none" aria-hidden="true">
                        <label for="website">Leave this field empty</label>
                        <input
                            type="text"
                            name="website"
                            id="website"
                            tabindex="-1"
                            autocomplete="off"
                        >
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject"
                            class="form-control @error('subject') is-invalid @enderror"
                            value="{{ old('subject') }}">
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" rows="5"
                            class="form-control @error('message') is-invalid @enderror"
                            required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-dark px-4">
                        Send Message
                    </button>

                </form>
            </div>

            <div class="col-lg-5">
                <h4>Get in Touch</h4>
                <p>Have a question or need assistance? Contact our restaurant team.</p>

            <p><strong>Address:</strong> {{ $settings->address}}</p>
            <p><strong>Phone:</strong> {{ $settings->phone }}</p>
            <p><strong>Email:</strong> {{ $settings->email }}</p>            </div>

        </div>
    </div>
</section>

@endsection
