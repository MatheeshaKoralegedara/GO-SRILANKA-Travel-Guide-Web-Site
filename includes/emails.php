<?php
/*
 * The emails the site sends. Each function returns ['subject', 'html', 'text'] for send_mail().
 * All text passed in is plain text: it is escaped here, so visitors' input can't add HTML.
 */

require_once __DIR__ . '/mailer.php';
require_once __DIR__ . '/booking_options.php';

/**
 * Build an email from plain-text parts.
 * $rows: label => value (a details table); $button: [label, full URL].
 */
function email_message(string $subject, string $heading, array $paragraphs, array $rows = [], ?array $button = null, ?string $note = null): array
{
    // ---- HTML version (inline styles: many email apps ignore <style>) ----
    $html  = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>' . e($subject) . '</title></head>';
    $html .= '<body style="margin:0;padding:24px;background:#f6f3ec;font-family:Arial,Helvetica,sans-serif;color:#13231f;">';
    $html .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;">';
    $html .= '<tr><td style="padding:20px 28px;background:#0e4a3f;border-radius:12px 12px 0 0;color:#f2a93b;font-size:20px;font-weight:bold;">GO SRILANKA</td></tr>';
    $html .= '<tr><td style="padding:28px;">';
    $html .= '<h1 style="margin:0 0 16px;font-size:22px;color:#13231f;">' . e($heading) . '</h1>';
    foreach ($paragraphs as $paragraph) {
        $html .= '<p style="margin:0 0 14px;font-size:15px;line-height:1.6;color:#3e4b47;">' . nl2br(e($paragraph)) . '</p>';
    }
    if ($rows) {
        $html .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:8px 0 20px;border-collapse:collapse;font-size:15px;">';
        foreach ($rows as $label => $value) {
            $html .= '<tr><td style="padding:8px 12px 8px 0;border-bottom:1px solid #e4dfd4;color:#55635f;width:38%;vertical-align:top;">' . e($label) . '</td>'
                   . '<td style="padding:8px 0;border-bottom:1px solid #e4dfd4;vertical-align:top;">' . nl2br(e($value)) . '</td></tr>';
        }
        $html .= '</table>';
    }
    if ($button) {
        $html .= '<p style="margin:8px 0 20px;"><a href="' . e($button[1]) . '" style="display:inline-block;padding:12px 22px;border-radius:8px;background:#0e4a3f;color:#ffffff;font-weight:bold;text-decoration:none;">' . e($button[0]) . '</a></p>';
    }
    if ($note !== null) {
        $html .= '<p style="margin:0;font-size:13px;line-height:1.5;color:#55635f;">' . nl2br(e($note)) . '</p>';
    }
    $html .= '</td></tr>';
    $html .= '<tr><td style="padding:16px 28px;border-top:1px solid #e4dfd4;font-size:12px;color:#55635f;">' . e(email_signature()) . '</td></tr>';
    $html .= '</table></body></html>';

    // ---- Plain-text version ----
    $text = $heading . "\n" . str_repeat('=', mb_strlen($heading)) . "\n\n" . implode("\n\n", $paragraphs) . "\n";
    if ($rows) {
        $text .= "\n";
        foreach ($rows as $label => $value) {
            $text .= $label . ': ' . str_replace("\n", "\n    ", $value) . "\n";
        }
    }
    if ($button) {
        $text .= "\n" . $button[0] . ': ' . $button[1] . "\n";
    }
    if ($note !== null) {
        $text .= "\n" . $note . "\n";
    }
    $text .= "\n--\n" . email_signature() . "\n";

    return ['subject' => $subject, 'html' => $html, 'text' => $text];
}

/** "GO SRILANKA · phone · email" (from contact_info() in config.php). */
function email_signature(): string
{
    $contact = contact_info();
    return implode(' · ', array_filter(['GO SRILANKA', $contact['phone'], $contact['email']], 'strlen'));
}

/** The trip details shown in booking emails. */
function booking_email_rows(array $booking): array
{
    $extras = extras_labels($booking['extras'] ?? null);
    $rows = [
        'Reference'      => booking_reference($booking),
        'Destination'    => $booking['destination'] === 'custom' ? 'Custom tour' : $booking['destination'],
        'Dates'          => trip_dates($booking) . ' (' . $booking['duration'] . ' days)',
        'Travellers'     => travellers_text($booking),
        'Stay'           => ACCOMMODATION_OPTIONS[$booking['accommodation'] ?? ''][0] ?? '—',
        'Extras'         => $extras ? implode(', ', $extras) : 'None',
        'Lead traveller' => $booking['full_name'],
        'Phone'          => $booking['phone'] ?: '—',
    ];
    if (trim((string) ($booking['special_requests'] ?? '')) !== '') {
        $rows['Special requests'] = $booking['special_requests'];
    }
    return $rows;
}

/** To the traveller, right after they send a booking request. */
function booking_received_email(array $booking): array
{
    return email_message(
        'We received your trip request ' . booking_reference($booking),
        'Thanks, ' . $booking['full_name'] . '!',
        ['We’ve received your trip request. Our team will check availability and email you the price and details within one working day.'],
        booking_email_rows($booking),
        ['View your booking', site_url('view.php?id=' . (int) $booking['id'])],
        'Nothing to pay yet. Reply to this email if you want to change anything.'
    );
}

/** To the traveller, when staff confirm or cancel their booking. */
function booking_status_email(array $booking): array
{
    $reference = booking_reference($booking);
    if ($booking['status'] === 'confirmed') {
        return email_message(
            'Your trip ' . $reference . ' is confirmed',
            'Your trip is confirmed',
            ['Good news, ' . $booking['full_name'] . ': your trip is confirmed. We’ll be in touch with the final itinerary and payment details.'],
            booking_email_rows($booking),
            ['View your booking', site_url('view.php?id=' . (int) $booking['id'])],
            'After your trip, you can leave a review of the destination on our website.'
        );
    }
    return email_message(
        'Your trip ' . $reference . ' was cancelled',
        'Your trip was cancelled',
        ['Hello ' . $booking['full_name'] . ', booking ' . $reference . ' has been cancelled. If this is a surprise, or you would like to plan another date, just reply to this email.'],
        booking_email_rows($booking),
        ['Plan another trip', site_url('booknow.php')]
    );
}

/** To staff: a new booking request (reply goes to the traveller). */
function staff_new_booking_email(array $booking): array
{
    return email_message(
        'New trip request ' . booking_reference($booking) . ' – ' . ($booking['destination'] === 'custom' ? 'Custom tour' : $booking['destination']),
        'New trip request',
        ['From ' . $booking['full_name'] . ' (' . $booking['email'] . '). Reply to this email to answer them.'],
        booking_email_rows($booking),
        ['Open in admin', site_url('admin/bookings.php?status=pending#booking-' . (int) $booking['id'])]
    );
}

/** To staff: a traveller cancelled their own request. */
function staff_booking_cancelled_email(array $booking): array
{
    return email_message(
        'Cancelled by traveller: ' . booking_reference($booking),
        'A traveller cancelled their request',
        [$booking['full_name'] . ' (' . $booking['email'] . ') cancelled this request on the website.'],
        booking_email_rows($booking),
        ['Open in admin', site_url('admin/bookings.php?status=cancelled#booking-' . (int) $booking['id'])]
    );
}

/** To the visitor, after they use the contact form. */
function contact_auto_reply_email(string $name, string $subject, string $message): array
{
    return email_message(
        'We got your message: ' . $subject,
        'Thanks for getting in touch, ' . $name . '!',
        ['We’ve received your message and will reply within one working day (Mon–Fri, 9 AM – 5 PM Sri Lanka time).', 'Your message:', $message],
        [],
        ['Explore destinations', site_url('destination.php')]
    );
}

/** To staff: a new contact-form message (reply goes to the visitor). */
function staff_contact_email(string $name, string $email, string $subject, string $message): array
{
    return email_message(
        'Contact form: ' . $subject,
        'New message from the website',
        [$message],
        ['From' => $name, 'Email' => $email, 'Subject' => $subject],
        ['Open messages in admin', site_url('admin/messages.php')],
        'Reply to this email to answer ' . $name . ' directly.'
    );
}
