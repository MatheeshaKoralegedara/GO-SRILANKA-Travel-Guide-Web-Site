<?php
/*
 * "Cancel request" button for a pending booking. Needs: $booking.
 * Asks for confirmation first (main.js); without JavaScript it cancels straight away.
 */
?>
<form action="cancel_booking.php" method="POST" class="cancel-form"
      data-confirm="Cancel booking <?= e(booking_reference($booking)) ?>? This can’t be undone.">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $booking['id'] ?>">
    <input type="hidden" name="return" value="<?= e(current_page()) ?>">
    <button type="submit" class="btn btn--danger-outline">Cancel request</button>
</form>
