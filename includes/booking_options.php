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

/** "airport_pickup,safari_jeep" -> ['Airport pickup', 'Safari jeep (Yala / Bundala)'] */
function extras_labels(?string $stored): array
{
    $labels = [];
    foreach (array_filter(explode(',', (string) $stored)) as $key) {
        $labels[] = EXTRA_OPTIONS[$key] ?? $key;
    }
    return $labels;
}
