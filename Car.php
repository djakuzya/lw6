<?php
declare(strict_types=1);

class Car
{
    public array $bookings = [];

    public function isAvailable(\DateTimeInterface $start, \DateTimeInterface $end): bool
    {
        if ($end <= $start) {
            return false;
        }
        $requestStart = new \DateTimeImmutable($start->format('Y-m-d H:i:s'));
        $requestEnd = new \DateTimeImmutable($end->format('Y-m-d H:i:s'));
        foreach ($this->bookings as $booking) {
            $probe = new Booking($requestStart, $requestEnd);
            if ($probe->overlaps($booking)) {
                return false;
            }
        }
        return true;
    }
}
