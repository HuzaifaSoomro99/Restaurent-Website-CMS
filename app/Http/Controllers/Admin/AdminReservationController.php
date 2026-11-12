<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminReservationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Reservation::query();

        // Search by customer details
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by reservation date
        if ($request->filled('date')) {
            $query->whereDate(
                'reservation_date',
                $request->date
            );
        }

        $reservations = $query
            ->orderByDesc('reservation_date')
            ->orderByDesc('reservation_time')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'today' => Reservation::whereDate(
                'reservation_date',
                today()
            )->count(),

            'pending' => Reservation::where(
                'status',
                'pending'
            )->count(),

            'confirmed' => Reservation::where(
                'status',
                'confirmed'
            )->count(),

            'cancelled' => Reservation::where(
                'status',
                'cancelled'
            )->count(),
        ];

        return view(
            'admin.reservations.index',
            compact('reservations', 'stats')
        );
    }

    public function show(Reservation $reservation): View
    {
        return view(
            'admin.reservations.show',
            compact('reservation')
        );
    }

    public function updateStatus(
        Request $request,
        Reservation $reservation
    ): RedirectResponse {

        $validated = $request->validate([
            'status' => [
                'required',
                'in:confirmed,cancelled'
            ],
        ]);

        $reservation->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Reservation status updated successfully.'
            );
    }
}