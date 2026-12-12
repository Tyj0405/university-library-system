<?php

declare(strict_types=1);

namespace App\Application\Admin\Booking;

final readonly class BookingCancelledEvent
{
    public function __construct(public int $bookingId)
    {
    }
}
