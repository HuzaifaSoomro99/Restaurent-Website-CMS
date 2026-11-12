<?php

namespace App\Http\Controllers;

use App\Mail\OwnerReservationNotification;
use App\Mail\CustomerReservationConfirmation;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{
    public function create(): View
    {
        return view('pages.reservation');
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot spam protection
        if ($request->filled('website')) {
            abort(422);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],

            'reservation_date' => [
                'required',
                'date',
                'after_or_equal:today'
            ],

            'reservation_time' => [
                'required',
                'date_format:H:i'
            ],

            'guests' => [
                'required',
                'integer',
                'min:1',
                'max:20'
            ],

            'special_requests' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        $reservation = Reservation::create([
            ...$validated,
            'status' => 'pending',
        ]);

        $ownerEmail = config('restaurant.owner_email');

        if ($ownerEmail) {
            Mail::to($ownerEmail)->queue(
                new OwnerReservationNotification($reservation)
            );
        }

        Mail::to($reservation->email)->queue(
            new CustomerReservationConfirmation($reservation)
        );

        return redirect()
            ->route('reservation.create')
            ->with('success', 'Your reservation request has been received. We will contact you shortly to confirm your booking.');
    }
}