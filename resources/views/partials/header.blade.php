<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-dark" aria-label="Main navigation">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                @if(!empty($settings?->logo))
                    <img
                        class="brand-logo"
                        src="{{ asset('storage/' . $settings->logo) }}"
                        alt="{{ $settings->restaurant_name ?? 'Restaurant' }}"
                        height="50"
                        decoding="async"
                    >
                @endif

                <span class="brand-name">
                    {{ $settings?->restaurant_name ?? 'Zaiqa-e-Pakistan' }}<span class="brand-dot">.</span>
                </span>
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/restaurant-menu') }}">
                            Restaurant Menu
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/takeaway-menu') }}">
                            Take Away
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/gallery') }}">
                            Gallery
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/contact') }}">
                            Contact
                        </a>
                    </li>

                    <li class="nav-item nav-cta ms-lg-3">
                        <a href="{{ url('/reservation') }}" class="btn btn-gold">
                            <i class="bi bi-calendar2-check" aria-hidden="true"></i>
                            Book a Table
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    {{-- Visual-only JS: highlights the nav link that matches the current URL --}}
    <script>
        (function () {
            var links = document.querySelectorAll('#mainNavbar .nav-link');
            if (!links.length) return;

            var clean = function (p) { return p.replace(/\/+$/, '') || '/'; };
            var current = clean(window.location.pathname);
            var homePath = clean(new URL(links[0].href, window.location.origin).pathname);

            links.forEach(function (a, i) {
                var p = clean(new URL(a.href, window.location.origin).pathname);
                var isActive = (i === 0)
                    ? current === homePath
                    : (current === p || current.indexOf(p + '/') === 0);

                a.classList.toggle('active', isActive);
                if (isActive) {
                    a.setAttribute('aria-current', 'page');
                } else {
                    a.removeAttribute('aria-current');
                }
            });
        })();
    </script>
</header>