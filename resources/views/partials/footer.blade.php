<footer class="site-footer">
    <div class="container">

        <div class="row g-5">

            <div class="col-12 col-lg-4">

                <h4 class="footer-brand mb-3">
                    {{ $settings?->restaurant_name ?? 'Zaiqa-e-Pakistan' }}
                </h4>

                <p class="footer-tagline">
                    {{ $settings?->tagline ?? 'Restaurant & Take Away' }}
                </p>

                <div class="footer-social">
                    @if($settings?->facebook_url)
                        <a href="{{ $settings->facebook_url }}"
                        class="social-link"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Facebook">
                            <i class="bi bi-facebook" aria-hidden="true"></i>
                        </a>
                    @endif

                    @if($settings?->instagram_url)
                        <a href="{{ $settings->instagram_url }}"
                        class="social-link"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Instagram">
                            <i class="bi bi-instagram" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-2">

                <h5 class="footer-heading mb-4">Quick Links</h5>

                <nav aria-label="Footer quick links">
                    <ul class="list-unstyled footer-links">
                        <li class="mb-3"><a href="{{ url('/') }}">Home</a></li>
                        <li class="mb-3"><a href="{{ url('/restaurant-menu') }}">Restaurant Menu</a></li>
                        <li class="mb-3"><a href="{{ url('/takeaway-menu') }}">Take Away</a></li>
                        <li class="mb-3"><a href="{{ url('/gallery') }}">Gallery</a></li>
                        <li class="mb-3"><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </nav>

            </div>

            <div class="col-12 col-md-6 col-lg-3 order-last order-md-0">

                <h5 class="footer-heading mb-4">Contact Us</h5>

                <div class="footer-contact">
                    <p>
                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                        <span>{{ $settings?->address ?? 'Restaurant Address' }}</span>
                    </p>

                    <p>
                        <i class="bi bi-telephone" aria-hidden="true"></i>
                        <a href="tel:{{ $settings?->phone }}">
                            {{ $settings?->phone ?? 'Phone number not configured' }}
                        </a>
                    </p>

                    <p>
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <a href="mailto:{{ $settings?->email }}">
                            {{ $settings?->email ?? 'Email not configured' }}
                        </a>
                    </p>

                    @if($settings?->company_registration_number)
                        <p class="footer-reg">
                            <span>
                                Company Registration No:
                                {{ $settings->company_registration_number }}
                            </span>
                        </p>
                    @endif
                </div>
            </div>

        </div>

        <hr class="footer-divider">

        <div class="footer-bottom d-md-flex justify-content-between align-items-center text-center">

            <p class="mb-2 mb-md-0">
                &copy; {{ date('Y') }} {{ $settings?->restaurant_name ?? 'Zaiqa-e-Pakistan' }}.
            </p>

            <p class="mb-2 mb-md-0">
            {{ $settings?->tagline ?? 'Restaurant & Take Away' }}
            </p>

            <p class="mb-0">
                <a href="#main-content" class="footer-top-link">
                    Back to top <i class="bi bi-arrow-up-short" aria-hidden="true"></i>
                </a>
            </p>

        </div>

    </div>
</footer>