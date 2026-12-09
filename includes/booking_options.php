<?php
/*
 * Destinations a booking can be made for, read from the `destinations` table.
 * Returns value stored on the booking => label shown in the form.
 * The server only accepts these values (see process_booking.php).
 */

require_once __DIR__ . '/destinations.php';

function booking_destination_options(mysqli $conn): array
{
    $options = [];
    foreach (get_published_destinations($conn) as $destination) {
        $options[$destination['name']] = $destination['tour_name'];
    }
    $options['custom'] = 'Custom Tour';
    return $options;
}
