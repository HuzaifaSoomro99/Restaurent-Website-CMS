<h2>Thank You for Your Reservation Request!</h2>

<p>Dear {{ $reservation->name }},</p>

<p>
    We have received your reservation request.
    Our restaurant team will contact you shortly to confirm your booking.
</p>

<hr>

<p>
    <strong>Date:</strong>
    {{ $reservation->reservation_date->format('d M Y') }}
</p>

<p>
    <strong>Time:</strong>
    {{ \Carbon\Carbon::parse($reservation->reservation_time)->format('h:i A') }}
</p>

<p><strong>Guests:</strong> {{ $reservation->guests }}</p>

<p>We look forward to welcoming you!</p>

<p>Kind regards,<br>Restaurant Team</p>