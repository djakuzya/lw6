<?php
declare(strict_types=1);

require __DIR__ . '/Booking.php';
require __DIR__ . '/Car.php';

$start1 = new \DateTimeImmutable('2026-01-01');
$end1 = new \DateTimeImmutable('2026-01-05');
$booking1 = new Booking($start1, $end1);
echo 'Дней: ' . $booking1->getDays() . "\n";

$start2 = new \DateTimeImmutable('2026-01-04');
$end2 = new \DateTimeImmutable('2026-01-06');
$booking2 = new Booking($start2, $end2);
echo 'Пересечение: ' . var_export($booking1->overlaps($booking2), true) . "\n";

$car = new Car();
$car->bookings[] = $booking1;
$free = new \DateTimeImmutable('2026-01-06');
$freeEnd = new \DateTimeImmutable('2026-01-08');
echo 'Свободно: ' . var_export($car->isAvailable($free, $freeEnd), true) . "\n";

$busy = new \DateTimeImmutable('2026-01-03');
$busyEnd = new \DateTimeImmutable('2026-01-04');
echo 'Свободно: ' . var_export($car->isAvailable($busy, $busyEnd), true) . "\n";
