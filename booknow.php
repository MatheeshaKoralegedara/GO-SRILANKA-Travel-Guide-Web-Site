<?php
/*
 * Booking wizard: 1 Trip -> 2 Travellers -> 3 Stay & extras -> 4 Review.
 * Pre-fill from links: booknow.php?destination=Kandy&date=2027-03-14&adults=2
 */

require_once __DIR__ . '/includes/security.php';
require_login();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/booking_options.php';

$destinations = get_published_destinations($conn);

// Errors and previous input come back from process_booking.php when validation fails.
$errors = $_SESSION['booking_errors'] ?? [];
$old    = $_SESSION['booking_old'] ?? [];
unset($_SESSION['booking_errors'], $_SESSION['booking_old']);

$get = fn (string $key) => is_string($_GET[$key] ?? null) ? $_GET[$key] : '';
$old += [
    'destination'     => $get('destination'),
    'travelDate'      => $get('date'),
    'duration'        => '',
    'fullName'        => '',
    'email'           => $_SESSION['email'] ?? '',
    'phone'           => '',
    'adults'          => $get('adults') !== '' ? $get('adults') : '2',
    'children'        => '0',
    'accommodation'   => 'comfort',
    'extras'          => [],
    'specialRequests' => '',
    'terms'           => false,
];

// Which step each field is on, so the wizard opens at the first step with an error.
$fieldStep = [
    'destination' => 1, 'travelDate' => 1, 'duration' => 1,
    'fullName' => 2, 'email' => 2, 'phone' => 2, 'adults' => 2, 'children' => 2,
    'accommodation' => 3, 'extras' => 3, 'specialRequests' => 3,
    'terms' => 4,
];
$startStep = $errors ? min(array_map(fn ($field) => $fieldStep[$field] ?? 1, array_keys($errors))) : 1;

$steps = [1 => 'Trip', 2 => 'Travellers', 3 => 'Stay & extras', 4 => 'Review'];

/** Error message under a field, linked to it with aria-describedby="error-<field>". */
$fieldError = function (string $field) use ($errors): string {
    return isset($errors[$field])
        ? '<p class="field__error" id="error-' . e($field) . '">' . e($errors[$field]) . '</p>'
        : '';
};
$describedBy = fn (string $field) => isset($errors[$field]) ? ' aria-describedby="error-' . e($field) . '" aria-invalid="true"' : '';

$destinationImages = array_column($destinations, 'image', 'name');
$selectedImage = $destinationImages[$old['destination']] ?? null;

$page = [
    'title'  => 'Book your trip',
    'noindex' => true,
    'css'    => ['booking'],
    'js'     => ['booking'],
    'active' => 'book',
];
require __DIR__ . '/includes/layout/header.php';
?>
<main id="main" tabindex="-1" class="container booking-page">
    <header class="page-header">
        <p class="breadcrumb"><a href="start.php">Home</a> / Book a trip</p>
        <h1>Book your trip</h1>
        <p class="lead">Four short steps. Nothing is charged now — our team confirms availability and price by email.</p>
        <?php if (is_demo()): ?>
            <p class="demo-note">This is a portfolio demo: try the booking steps freely, but use made-up details. No trip is booked and nobody will contact you.</p>
        <?php endif; ?>
    </header>

    <ol class="wizard-progress" aria-label="Booking steps">
        <?php foreach ($steps as $number => $label): ?>
            <li data-progress-step="<?= $number ?>"<?= $number === $startStep ? ' aria-current="step"' : '' ?>>
                <span class="wizard-progress__bar" aria-hidden="true"></span>
                <span class="wizard-progress__label"><?= $number ?>. <?= e($label) ?></span>
            </li>
        <?php endforeach; ?>
    </ol>

    <?php if ($errors): ?>
        <div class="form-errors" role="alert">
            <p><strong>Please check the following:</strong></p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="booking-layout">
        <form class="wizard card" id="bookingForm" action="process_booking.php" method="POST" data-start-step="<?= $startStep ?>">
            <?= csrf_field() ?>

            <!-- STEP 1: TRIP -->
            <fieldset class="wizard-step" data-step="1">
                <legend><h2>Where and when?</h2></legend>

                <div class="field">
                    <span class="field__label" id="destination-label">Destination</span>
                    <div class="dest-options" role="radiogroup" aria-labelledby="destination-label"<?= $describedBy('destination') ?>>
                        <?php foreach ($destinations as $destination): ?>
                            <label class="dest-option">
                                <input type="radio" name="destination" value="<?= e($destination['name']) ?>"
                                       data-image="assets/img/<?= e($destination['image']) ?>"
                                       <?= $old['destination'] === $destination['name'] ? 'checked' : '' ?> required>
                                <img src="assets/img/<?= e($destination['image']) ?>" alt="" loading="lazy" width="320" height="200">
                                <span><?= e($destination['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                        <label class="dest-option dest-option--custom">
                            <input type="radio" name="destination" value="custom" data-image="" <?= $old['destination'] === 'custom' ? 'checked' : '' ?> required>
                            <span class="dest-option__icon" aria-hidden="true">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4 3 6v14l6-2 6 2 6-2V4l-6 2-6-2z"/><path d="M9 4v14M15 6v14"/></svg>
                            </span>
                            <span>Custom tour</span>
                        </label>
                    </div>
                    <?= $fieldError('destination') ?>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="travelDate">Start date</label>
                        <input type="date" id="travelDate" name="travelDate" min="<?= e(date('Y-m-d')) ?>" value="<?= e($old['travelDate']) ?>" required<?= $describedBy('travelDate') ?>>
                        <?= $fieldError('travelDate') ?>
                    </div>
                    <div class="field">
                        <label for="duration">Trip length (days)</label>
                        <input type="number" id="duration" name="duration" min="1" max="90" placeholder="e.g. 7" value="<?= e($old['duration']) ?>" required<?= $describedBy('duration') ?>>
                        <?= $fieldError('duration') ?>
                    </div>
                </div>
            </fieldset>

            <!-- STEP 2: TRAVELLERS -->
            <fieldset class="wizard-step" data-step="2">
                <legend><h2>Who’s travelling?</h2></legend>

                <div class="form-grid">
                    <div class="field">
                        <label for="fullName">Full name</label>
                        <input type="text" id="fullName" name="fullName" maxlength="100" autocomplete="name" value="<?= e($old['fullName']) ?>" required<?= $describedBy('fullName') ?>>
                        <?= $fieldError('fullName') ?>
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" autocomplete="email" value="<?= e($old['email']) ?>" required<?= $describedBy('email') ?>>
                        <?= $fieldError('email') ?>
                    </div>
                    <div class="field">
                        <label for="phone">Phone <span class="field__optional">(optional)</span></label>
                        <input type="tel" id="phone" name="phone" maxlength="20" autocomplete="tel" placeholder="+94 77 123 4567"
                               pattern="\+?[0-9 \(\)\-]{7,20}" value="<?= e($old['phone']) ?>"<?= $describedBy('phone') ?>>
                        <?= $fieldError('phone') ?>
                    </div>
                </div>

                <?php foreach ([['adults', 'Adults', '13 years and over', 1], ['children', 'Children', '0–12 years', 0]] as [$field, $label, $hint, $min]): ?>
                    <div class="counter">
                        <label for="<?= $field ?>" class="counter__label"><?= $label ?> <span><?= $hint ?></span></label>
                        <div class="counter__controls">
                            <button type="button" class="counter__button" data-counter-step="-1" aria-label="Fewer <?= strtolower($label) ?>" hidden>−</button>
                            <input type="number" id="<?= $field ?>" name="<?= $field ?>" min="<?= $min ?>" max="50" value="<?= e($old[$field]) ?>" required<?= $describedBy($field) ?>>
                            <button type="button" class="counter__button" data-counter-step="1" aria-label="More <?= strtolower($label) ?>" hidden>+</button>
                        </div>
                        <?= $fieldError($field) ?>
                    </div>
                <?php endforeach; ?>
            </fieldset>

            <!-- STEP 3: STAY & EXTRAS -->
            <fieldset class="wizard-step" data-step="3">
                <legend><h2>Stay &amp; extras</h2></legend>

                <div class="field">
                    <span class="field__label" id="stay-label">Where would you like to stay?</span>
                    <div class="choice-grid" role="radiogroup" aria-labelledby="stay-label"<?= $describedBy('accommodation') ?>>
                        <?php foreach (ACCOMMODATION_OPTIONS as $value => [$label, $description]): ?>
                            <label class="choice">
                                <input type="radio" name="accommodation" value="<?= e($value) ?>"<?= $old['accommodation'] === $value ? ' checked' : '' ?> required>
                                <strong><?= e($label) ?></strong>
                                <span><?= e($description) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?= $fieldError('accommodation') ?>
                </div>

                <fieldset class="field">
                    <legend>Extras <span class="field__optional">(optional)</span></legend>
                    <div class="extras-list">
                        <?php foreach (EXTRA_OPTIONS as $value => $label): ?>
                            <label class="extra">
                                <input type="checkbox" name="extras[]" value="<?= e($value) ?>"<?= in_array($value, (array) $old['extras'], true) ? ' checked' : '' ?>>
                                <span><?= e($label) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <div class="field">
                    <label for="specialRequests">Special requests <span class="field__optional">(optional)</span></label>
                    <textarea id="specialRequests" name="specialRequests" rows="4" maxlength="2000" placeholder="Dietary needs, accessibility, interests…"<?= $describedBy('specialRequests') ?>><?= e($old['specialRequests']) ?></textarea>
                    <?= $fieldError('specialRequests') ?>
                </div>
            </fieldset>

            <!-- STEP 4: REVIEW -->
            <fieldset class="wizard-step" data-step="4">
                <legend><h2>Review &amp; send</h2></legend>
                <p class="muted">Check your trip in the summary. Sending creates a booking request; our team confirms availability and price by email. No payment is taken now.</p>

                <label class="extra extra--terms">
                    <input type="checkbox" name="terms" value="1"<?= $old['terms'] ? ' checked' : '' ?> required<?= $describedBy('terms') ?>>
                    <span>I agree to the booking terms and privacy policy.</span>
                </label>
                <?= $fieldError('terms') ?>
            </fieldset>

            <div class="wizard-nav">
                <button type="button" class="btn btn--outline btn--large" data-wizard-back hidden>Back</button>
                <button type="button" class="btn btn--primary btn--large" data-wizard-next hidden>Continue</button>
                <button type="submit" class="btn btn--primary btn--large" data-wizard-submit>Send booking request</button>
            </div>
        </form>

        <aside class="trip-summary" aria-labelledby="summary-title">
            <h2 id="summary-title">Your trip</h2>
            <img <?= $selectedImage ? 'src="assets/img/' . e($selectedImage) . '"' : 'hidden' ?> alt="" class="trip-summary__image" data-summary-image width="640" height="360">
            <dl class="trip-summary__list">
                <div><dt>Destination</dt><dd data-summary="destination"><?= e($old['destination'] === 'custom' ? 'Custom tour' : ($old['destination'] ?: '—')) ?></dd></div>
                <div><dt>Start date</dt><dd data-summary="travelDate"><?= e($old['travelDate'] ?: '—') ?></dd></div>
                <div><dt>Length</dt><dd data-summary="duration"><?= $old['duration'] !== '' ? e($old['duration']) . ' days' : '—' ?></dd></div>
                <div><dt>Travellers</dt><dd data-summary="travellers"><?= e($old['adults']) ?> adults, <?= e($old['children']) ?> children</dd></div>
                <div><dt>Stay</dt><dd data-summary="accommodation"><?= e(ACCOMMODATION_OPTIONS[$old['accommodation']][0] ?? '—') ?></dd></div>
                <div><dt>Extras</dt><dd data-summary="extras"><?= e(implode(', ', extras_labels(implode(',', (array) $old['extras']))) ?: 'None') ?></dd></div>
            </dl>
            <p class="trip-summary__note">Price is confirmed by our team after you send the request.</p>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
