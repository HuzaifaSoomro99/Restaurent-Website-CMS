
@extends('layouts.app')

@section('title', 'Gallery | Golden Restaurant')

@section('content')

{{-- Page Header --}}
<section class="py-5 text-center bg-light">
    <div class="container">
        <h1 class="display-4 fw-bold">Our Gallery</h1>
        <p class="text-muted mb-0">
            Explore our restaurant, delicious food and memorable moments.
        </p>
    </div>
</section>

{{-- Gallery Section --}}
<section class="py-5">
    <div class="container">

        @if($galleries->isNotEmpty())

            <div class="row g-4">

                @foreach($galleries as $gallery)

                    <div class="col-12 col-sm-6 col-lg-4">

                        <div class="gallery-item h-100">

                            <a href="{{ asset('storage/' . $gallery->image) }}"
                               class="gallery-link"
                               data-bs-toggle="modal"
                               data-bs-target="#galleryModal"
                               data-image="{{ asset('storage/' . $gallery->image) }}"
                               data-title="{{ $gallery->title }}">

                                <img
                                    src="{{ asset('storage/' . $gallery->image) }}"
                                    alt="{{ $gallery->title ?? 'Restaurant gallery image' }}"
                                    class="img-fluid w-100 gallery-image"
                                    loading="lazy"
                                >

                            </a>

                            @if($gallery->title || $gallery->description)
                                <div class="p-3">
                                    @if($gallery->title)
                                        <h5 class="fw-semibold mb-2">
                                            {{ $gallery->title }}
                                        </h5>
                                    @endif

                                    @if($gallery->description)
                                        <p class="text-muted mb-0">
                                            {{ $gallery->description }}
                                        </p>
                                    @endif
                                </div>
                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="text-center py-5">
                <h4>No Gallery Images Available</h4>
                <p class="text-muted">
                    Please check back later to explore our restaurant.
                </p>
            </div>

        @endif

    </div>
</section>

{{-- Image Preview Modal --}}
<div class="modal fade" id="galleryModal" tabindex="-1"
     aria-labelledby="galleryModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content bg-dark border-0">

            <div class="modal-header border-0">
                <h5 class="modal-title text-white" id="galleryModalLabel">
                    Gallery Image
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>

            <div class="modal-body text-center p-2">
                <img src=""
                     id="galleryPreviewImage"
                     class="img-fluid rounded"
                     alt="Gallery preview">
            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')
<style>
    .gallery-item {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0,0,0,0.07);
        transition: transform 0.3s ease;
    }

    .gallery-item:hover {
        transform: translateY(-5px);
    }

    .gallery-link {
        display: block;
        overflow: hidden;
    }

    .gallery-image {
        height: 280px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .gallery-item:hover .gallery-image {
        transform: scale(1.05);
    }
</style>
@endpush

@push('scripts')
<script>
    document.querySelectorAll('.gallery-link').forEach(link => {
        link.addEventListener('click', function () {
            const image = this.dataset.image;
            const title = this.dataset.title;

            document.getElementById('galleryPreviewImage').src = image;

            document.getElementById('galleryModalLabel').textContent =
                title || 'Gallery Image';
        });
    });
</script>
@endpush
