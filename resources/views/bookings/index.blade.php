<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<div class="bookings-container">

    <h2 class="page-title">My Bookings</h2>

    @forelse($bookings as $booking)
        <div class="booking-card">

            <p><strong>Garage:</strong>
                {{ $booking->service->garage->name }}
            </p>

            <p><strong>Service:</strong>
                {{ $booking->service->service_name }}
            </p>

            <p><strong>Date:</strong>
                {{ $booking->booking_date }}
            </p>

            <p><strong>Time:</strong>
                {{ $booking->booking_time }}
            </p>

            <p><strong>Status:</strong>
                {{ ucfirst($booking->status) }}
            </p>

            {{-- DELETE BUTTON (ONLY FOR GARAGE OWNER) --}}
            @if($booking->service->garage->user_id === auth()->id())
                <form method="POST" action="{{ route('bookings.destroy', $booking->id) }}">
                    @csrf
                    @method('DELETE')

                    <button class="delete-btn"
                        onclick="return confirm('Delete this booking?')">
                        Delete
                    </button>
                </form>
            @endif

        </div>
    @empty
        <p class="empty">No bookings found</p>
    @endforelse

</div>

</body>
</html>
