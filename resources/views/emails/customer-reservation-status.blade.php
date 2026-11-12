
<h2>
    {{ $reservation->status === 'confirmed'
        ? 'Your Reservation Is Confirmed!'
        : 'Your Reservation Has Been Cancelled' }}
</h2>

<p>Dear {{ $reservation->name }},</p>

@if ($reservation->status === 'confirmed')
    <p>
        Great news! Your reservation has been confirmed.
        We look forward to welcoming you.
    </p>
@else
    <p>
        Your reservation has been cancelled.
        If you have any questions or would like to make another reservation,
        please contact our restaurant team.
    </p>
@endif

<hr>

<p><strong>Date:</strong> {{ $reservation->reservation_date->format('d M Y') }}</p>

<p>
    <strong>Time:</strong>
    {{ \Carbon\Carbon::parse($reservation->reservation_time)->format('h:i A') }}
</p>

<p><strong>Guests:</strong> {{ $reservation->guests }}</p>

<p>Kind regards,<br>Restaurant Team</p>
