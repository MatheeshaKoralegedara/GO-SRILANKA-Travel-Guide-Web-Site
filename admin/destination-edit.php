<?php
require_once __DIR__ . '/../includes/admin.php';
require_once __DIR__ . '/../includes/destinations.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$destination = null;
if ($id !== false) {
    $stmt = $conn->prepare('SELECT * FROM destinations WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $destination = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
if (!$destination) {
    admin_flash('That destination does not exist.', 'error');
    admin_redirect('destinations.php');
}

/*
 * Editable text fields: column => [label, max length (null = long text), required, help].
 * The slug and name are not editable: links and existing bookings use them.
 */
$textFields = [
    'title'            => ['Page heading', 120, true, 'e.g. “Kandy City”'],
    'province'         => ['Province', 80, true, ''],
    'tagline'          => ['Tagline', 255, true, 'One line under the heading.'],
    'card_summary'     => ['Card summary', 255, true, 'Shown on the destination cards.'],
    'card_highlights'  => ['Card highlights', null, true, 'One per line.'],
    'tags'             => ['Interests', 255, false, 'Comma-separated, e.g. “Heritage, Hill country”. Used by the filters.'],
    'best_time'        => ['Best time (text)', 80, true, 'e.g. “January to April”'],
    'about'            => ['About', null, true, 'Leave a blank line between paragraphs.'],
    'about_highlights' => ['About: bullet points', null, false, 'One per line.'],
    'nearby'           => ['Nearby', 255, false, ''],
    'map_query'        => ['Map search text', 120, true, 'What the embedded map searches for, e.g. “Kandy, Sri Lanka”.'],
    'tour_name'        => ['Tour name', 120, true, 'Label in the booking form.'],
];

$values = $destination;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_require_post();

    foreach ($textFields as $column => [$label, $max, $required]) {
        $value = trim(str_replace("\r\n", "\n", (string) ($_POST[$column] ?? '')));
        if ($required && $value === '') {
            $errors[$column] = $label . ' is required.';
        } elseif ($max !== null && mb_strlen($value) > $max) {
            $errors[$column] = $label . ' can be up to ' . $max . ' characters.';
        } elseif ($max === null && strlen($value) > 65000) {
            $errors[$column] = $label . ' is too long.';
        }
        $values[$column] = $value;
    }
    // Tidy the interests: "heritage ,  Hill country," -> "heritage,Hill country"
    $values['tags'] = implode(',', array_filter(array_map('trim', explode(',', $values['tags'])), 'strlen'));

    $months = array_map('intval', (array) ($_POST['best_months'] ?? []));
    $values['best_months'] = implode(',', array_values(array_filter($months, fn ($m) => $m >= 1 && $m <= 12)));

    foreach (['latitude' => [-90, 90], 'longitude' => [-180, 180]] as $column => [$min, $max]) {
        $raw = trim((string) ($_POST[$column] ?? ''));
        if ($raw === '') {
            $values[$column] = null;
        } elseif (!is_numeric($raw) || (float) $raw < $min || (float) $raw > $max) {
            $errors[$column] = ucfirst($column) . ' must be a number from ' . $min . ' to ' . $max . '.';
            $values[$column] = $raw;
        } else {
            $values[$column] = round((float) $raw, 5);
        }
    }

    $sortOrder = filter_var($_POST['sort_order'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => -32768, 'max_range' => 32767]]);
    if ($sortOrder === false) {
        $errors['sort_order'] = 'Order must be a whole number.';
    }
    $values['sort_order']   = $sortOrder === false ? ($_POST['sort_order'] ?? '') : $sortOrder;
    $values['is_published'] = isset($_POST['is_published']) ? 1 : 0;

    if (!$errors) {
        $stmt = $conn->prepare(
            'UPDATE destinations SET
                title = ?, province = ?, tagline = ?, card_summary = ?, card_highlights = ?, tags = ?,
                best_time = ?, best_months = ?, about = ?, about_highlights = ?, nearby = ?, map_query = ?,
                latitude = ?, longitude = ?, tour_name = ?, sort_order = ?, is_published = ?
             WHERE id = ?'
        );
        $nullable = fn (string $v): ?string => $v === '' ? null : $v;
        $aboutHighlights = $nullable($values['about_highlights']);
        $nearby          = $nullable($values['nearby']);
        $stmt->bind_param(
            'ssssssssssssddsiii',
            $values['title'], $values['province'], $values['tagline'], $values['card_summary'], $values['card_highlights'], $values['tags'],
            $values['best_time'], $values['best_months'], $values['about'], $aboutHighlights, $nearby, $values['map_query'],
            $values['latitude'], $values['longitude'], $values['tour_name'], $values['sort_order'], $values['is_published'],
            $id
        );
        $stmt->execute();
        $stmt->close();

        admin_flash($destination['name'] . ' is saved.');
        admin_redirect('destinations.php');
    }
}

$bestMonths = destination_months($values);

$page = ['title' => 'Edit ' . $destination['name'], 'section' => 'destinations'];
require __DIR__ . '/../includes/layout/admin-header.php';

/** Error message under a field, if any. */
$fieldError = function (string $column) use ($errors): string {
    return isset($errors[$column]) ? '<p class="field__error" id="' . e($column) . '-error">' . e($errors[$column]) . '</p>' : '';
};
$invalid = fn (string $column): string => isset($errors[$column]) ? ' aria-invalid="true" aria-describedby="' . e($column) . '-error"' : '';
?>
<p class="admin-intro">
    <a href="destinations.php">← All destinations</a> ·
    Address: <code>destination.php?slug=<?= e($destination['slug']) ?></code>
</p>

<?php if ($errors): ?>
    <div class="notice notice--error" role="alert">Please fix the <?= count($errors) === 1 ? 'field' : count($errors) . ' fields' ?> marked below.</div>
<?php endif; ?>

<form class="admin-form card" method="POST" action="destination-edit.php?id=<?= (int) $id ?>">
    <?= csrf_field() ?>

    <div class="form-grid">
        <?php foreach ($textFields as $column => [$label, $max, $required, $help]): ?>
            <div class="field<?= $max === null || $max > 120 ? ' field--full' : '' ?>">
                <label for="<?= e($column) ?>"><?= e($label) ?><?= $required ? '' : ' <span class="muted">(optional)</span>' ?></label>
                <?php if ($max === null): ?>
                    <textarea id="<?= e($column) ?>" name="<?= e($column) ?>" rows="<?= $column === 'about' ? 8 : 4 ?>"<?= $required ? ' required' : '' ?><?= $invalid($column) ?>><?= e($values[$column]) ?></textarea>
                <?php else: ?>
                    <input type="text" id="<?= e($column) ?>" name="<?= e($column) ?>" value="<?= e($values[$column]) ?>" maxlength="<?= $max ?>"<?= $required ? ' required' : '' ?><?= $invalid($column) ?>>
                <?php endif; ?>
                <?php if ($help !== ''): ?><p class="field__hint"><?= e($help) ?></p><?php endif; ?>
                <?= $fieldError($column) ?>
            </div>
        <?php endforeach; ?>

        <fieldset class="field field--full admin-months">
            <legend>Best months to visit</legend>
            <div class="pill-group">
                <?php foreach (MONTH_NAMES as $number => $monthName): ?>
                    <label class="admin-check">
                        <input type="checkbox" name="best_months[]" value="<?= $number ?>"<?= in_array($number, $bestMonths, true) ? ' checked' : '' ?>>
                        <?= e(substr($monthName, 0, 3)) ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <p class="field__hint">Used for the “Ideal in …” badges and the season bar.</p>
        </fieldset>

        <div class="field">
            <label for="latitude">Latitude <span class="muted">(optional)</span></label>
            <input type="text" inputmode="decimal" id="latitude" name="latitude" value="<?= e($values['latitude']) ?>"<?= $invalid('latitude') ?>>
            <p class="field__hint">Map pin position, e.g. 7.29060</p>
            <?= $fieldError('latitude') ?>
        </div>
        <div class="field">
            <label for="longitude">Longitude <span class="muted">(optional)</span></label>
            <input type="text" inputmode="decimal" id="longitude" name="longitude" value="<?= e($values['longitude']) ?>"<?= $invalid('longitude') ?>>
            <p class="field__hint">e.g. 80.63370</p>
            <?= $fieldError('longitude') ?>
        </div>

        <div class="field">
            <label for="sort_order">Order on the site</label>
            <input type="number" id="sort_order" name="sort_order" value="<?= e($values['sort_order']) ?>" step="1" required<?= $invalid('sort_order') ?>>
            <p class="field__hint">Lower numbers come first.</p>
            <?= $fieldError('sort_order') ?>
        </div>
        <div class="field">
            <span class="field__label">Visibility</span>
            <label class="admin-check">
                <input type="checkbox" name="is_published" value="1"<?= $values['is_published'] ? ' checked' : '' ?>>
                Show on the site
            </label>
        </div>
    </div>

    <div class="admin-form__actions">
        <button type="submit" class="btn btn--primary btn--large">Save changes</button>
        <a href="destinations.php" class="btn btn--outline btn--large">Cancel</a>
    </div>
</form>
<?php require __DIR__ . '/../includes/layout/admin-footer.php'; ?>
