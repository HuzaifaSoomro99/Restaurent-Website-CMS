@if(isset($announcement) && $announcement)
    <section class="announcement" aria-label="Announcement">
        <div class="container">
            <div class="announcement-inner">
                <span class="announcement-text">
                    @if($announcement->title)
                        <strong>{{ $announcement->title }}:</strong>
                    @endif

                    {{ $announcement->message }}
                </span>

                @if($announcement->button_text && $announcement->button_url)
                    <a href="{{ $announcement->button_url }}"
                       class="btn btn-sm btn-maroon announcement-btn">
                        {{ $announcement->button_text }}
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </section>
@endif