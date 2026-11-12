<h2>New Reservation Request</h2>

<p>A customer has submitted a new reservation request.</p>

<hr>

<p><strong>Name:</strong> {{ $reservation->name }}</p>
<p><strong>Phone:</strong> {{ $reservation->phone }}</p>
<p><strong>Email:</strong> {{ $reservation->email }}</p>

<p>
    <strong>Date:</strong>
    {{ $reservation->reservation_date->format('d M Y') }}
</p>

<p>
    <strong>Time:</strong>
    {{ \Carbon\Carbon::parse($reservation->reservation_time)->format('h:i A') }}
</p>

<p><strong>Guests:</strong> {{ $reservation->guests }}</p>

<p>
    <strong>Special Requests:</strong>
    {{ $reservation->special_requests ?? 'None' }}
</p>

<p><strong>Status:</strong> Pending</p>