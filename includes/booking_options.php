<?php
/*
 * Choices offered in the booking wizard. The server only accepts these values (see process_booking.php).
 */

require_once __DIR__ . '/destinations.php';

/** Destinations: value stored on the booking => label shown in the form. */
function booking_destination_options(mysqli $conn): array
{
    $options = [];
    foreach (get_published_destinations($conn) as $destination) {
        $options[$destination['name']] = $destination['tour_name'];
    }
    $options['custom'] = 'Custom Tour';
    return $options;
}

/** Where to stay: key => [label, description]. */
const ACCOMMODATION_OPTIONS = [
    'budget'  => ['Budget', 'Guesthouses & homestays'],
    'comfort' => ['Comfort', '3–4★ hotels'],
    'luxury'  => ['Luxury', 'Boutique & 5★ hotels'],
];

/** Optional extras: key => label. */
const EXTRA_OPTIONS = [
    'airport_pickup' => 'Airport pickup',
    'private_driver' => 'Private driver for the whole trip',
    'safari_jeep'    => 'Safari jeep (Yala / Bundala)',
    'train_tickets'  => 'Reserved train tickets (e.g. Kandy – Ella)',
];

const BOOKING_STATUS_LABELS = [
    'pending'   => 'Waiting for confirmation',
    'confirmed' => 'Confirmed',
    'cancelled' => 'Cancelled',
];

/** One booking by id (any user), or null. */
function fetch_booking(mysqli $conn, int $id): ?array
{
    $stmt = $conn->prepare('SELECT * FROM bookings WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $booking ?: null;
}

/** "GSL-00012" */
function booking_reference(array $booking): string
{
    return 'GSL-' . str_pad((string) $booking['id'], 5, '0', STR_PAD_LEFT);
}

/** "2 adults, 1 child" */
function travellers_text(array $booking): string
{
    $adults   = (int) $booking['adults'];
    $children = (int) $booking['children'];
    return $adults . ' ' . ($adults === 1 ? 'adult' : 'adults')
        . ($children > 0 ? ', ' . $children . ' ' . ($children === 1 ? 'child' : 'children') : '');
}

/** "10 – 14 March 2027" (first to last day of the trip) */
function trip_dates(array $booking): string
{
    $start = new DateTimeImmutable($booking['travel_date']);
    $end   = $start->modify('+' . max(0, (int) $booking['duration'] - 1) . ' days');

    if ($start == $end) {
        return $start->format('j F Y');
    }
    if ($start->format('Y-m') === $end->format('Y-m')) {
        return $start->format('j') . ' – ' . $end->format('j F Y');
    }
    if ($start->format('Y') === $end->format('Y')) {
        return $start->format('j M') . ' – ' . $end->format('j M Y');
    }
    return $start->format('j M Y') . ' – ' . $end->format('j M Y');
}

/** Travellers can cancel a request themselves until it is confirmed, and only before the trip. */
function booking_can_be_cancelled(array $booking): bool
{
    return ($booking['status'] ?? '') === 'pending' && $booking['travel_date'] >= date('Y-m-d');
}

/** "airport_pickup,safari_jeep" -> ['Airport pickup', 'Safari jeep (Yala / Bundala)'] */
function extras_labels(?string $stored): array
{
    $labels = [];
    foreach (array_filter(explode(',', (string) $stored)) as $key) {
        $labels[] = EXTRA_OPTIONS[$key] ?? $key;
    }
    return $labels;
}
