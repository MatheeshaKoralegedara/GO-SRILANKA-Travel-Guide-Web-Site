<?php
/*
 * Sign in / create account.
 *   login.php?next=booknow.php              -> sign-in tab, returns to booknow.php afterwards
 *   login.php?tab=register&next=...         -> create-account tab
 */

require_once __DIR__ . '/includes/security.php';

$next = safe_return_path($_GET['next'] ?? null);

if (is_logged_in()) {
    header('Location: ' . $next);
    exit;
}

$tab = ($_GET['tab'] ?? '') === 'register' ? 'register' : 'login';

// One-time messages and previous input from process_login.php / register.php.
$flash = $_SESSION['auth_flash'] ?? [];
unset($_SESSION['auth_flash']);
$error = $flash['error'] ?? null;
$old   = ($flash['old'] ?? []) + ['username' => '', 'reg_username' => '', 'reg_email' => ''];

$tabUrl = fn (string $t) => 'login.php?' . http_build_query(['next' => $next] + ($t === 'register' ? ['tab' => 'register'] : []));

$page = [
    'title'     => $tab === 'register' ? 'Create an account' : 'Sign in',
    'css'       => ['auth'],
    'bodyClass' => 'page-auth',
    'noindex'   => true,
];
require __DIR__ . '/includes/layout/header.php';
?>
<main id="main" tabindex="-1" class="auth">
    <div class="auth__photo" aria-hidden="true">
        <img src="assets/img/ella.webp" alt="" width="1920" height="986">
        <p class="auth__photo-caption">Nine Arch Bridge, Ella</p>
    </div>

    <div class="auth__panel">
        <div class="auth__card card card--raised">
            <nav class="auth__tabs" aria-label="Account">
                <a href="<?= e($tabUrl('login')) ?>"<?= $tab === 'login' ? ' aria-current="page"' : '' ?>>Sign in</a>
                <a href="<?= e($tabUrl('register')) ?>"<?= $tab === 'register' ? ' aria-current="page"' : '' ?>>Create account</a>
            </nav>

            <?php if ($error): ?>
                <div class="notice notice--error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <?php if ($tab === 'login'): ?>
                <h1>Welcome back</h1>
                <p class="muted auth__intro">Sign in to book trips and see your bookings.</p>

                <form action="process_login.php" method="POST" class="auth__form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="next" value="<?= e($next) ?>">
                    <div class="field">
                        <label for="username">Username or email</label>
                        <input type="text" id="username" name="username" value="<?= e($old['username']) ?>" autocomplete="username" required autofocus>
                    </div>
                    <div class="field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" autocomplete="current-password" required>
                    </div>
                    <button type="submit" class="btn btn--primary btn--large btn--block">Sign in</button>
                </form>
                <p class="auth__switch">New here? <a href="<?= e($tabUrl('register')) ?>">Create an account</a></p>
            <?php else: ?>
                <h1>Create your account</h1>
                <p class="muted auth__intro">It takes a minute, and you can book straight away.</p>

                <form action="register.php" method="POST" class="auth__form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="next" value="<?= e($next) ?>">
                    <div class="field">
                        <label for="reg_username">Username</label>
                        <input type="text" id="reg_username" name="reg_username" value="<?= e($old['reg_username']) ?>" autocomplete="username" minlength="3" maxlength="30" pattern="[A-Za-z0-9_.\-]{3,30}" aria-describedby="reg_username_hint" required autofocus>
                        <span class="field__hint" id="reg_username_hint">3–30 letters, numbers, dots, dashes or underscores.</span>
                    </div>
                    <div class="field">
                        <label for="reg_email">Email</label>
                        <input type="email" id="reg_email" name="reg_email" value="<?= e($old['reg_email']) ?>" autocomplete="email" required>
                    </div>
                    <div class="field">
                        <label for="reg_password">Password</label>
                        <input type="password" id="reg_password" name="reg_password" autocomplete="new-password" minlength="8" aria-describedby="reg_password_hint" required>
                        <span class="field__hint" id="reg_password_hint">At least 8 characters.</span>
                    </div>
                    <div class="field">
                        <label for="reg_confirm_password">Confirm password</label>
                        <input type="password" id="reg_confirm_password" name="reg_confirm_password" autocomplete="new-password" minlength="8" required>
                    </div>
                    <button type="submit" class="btn btn--primary btn--large btn--block">Create account</button>
                </form>
                <p class="auth__switch">Already have an account? <a href="<?= e($tabUrl('login')) ?>">Sign in</a></p>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
