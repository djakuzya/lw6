<?php
declare(strict_types=1);

class Booking
{
    public \DateTimeImmutable $startDate;
    public \DateTimeImmutable $endDate;

    public function __construct(\DateTimeImmutable $startDate, \DateTimeImmutable $endDate)
    {
        if ($endDate <= $startDate) {
            throw new \InvalidArgumentException('Конец должен быть позже начала');
        }
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function getDays(): int
    {
        return (int) $this->startDate->diff($this->endDate)->days;
    }

    public function overlaps(Booking $other): bool
    {
        return $this->startDate < $other->endDate && $other->startDate < $this->endDate;
    }
}
