<?php
// Destinations a booking can be made for: value stored in the database => label shown in the form.
// The server only accepts these values. Phase 2 moves this list into a `destinations` table.
const BOOKING_DESTINATIONS = [
    'Kandy'       => 'Kandy City Tour',
    'Colombo'     => 'Colombo City Tour',
    'Hambanthota' => 'Hambanthota Wildlife & Beaches',
    'Kurunagala'  => 'Kurunagala Heritage & Rocks',
    'Trincomalee' => 'Trincomalee Beaches & Temples',
    'Ella'        => 'Ella Hill Country Adventure',
    'custom'      => 'Custom Tour',
];
