<?php
require_once __DIR__ . '/includes/security.php';

$page = [
    'title'      => 'Welcome',
    'css'        => ['home'],
    'js'         => ['auth-modal'],
    'active'     => 'home',
    'navOverlay' => true,
    'bodyClass'  => 'page-home',
];
require __DIR__ . '/includes/layout/header.php';

// One-time messages set by process_login.php / register.php.
$flash = [];
foreach (['login_error', 'registration_success', 'registration_error'] as $key) {
    $flash[$key] = $_SESSION[$key] ?? null;
    unset($_SESSION[$key]);
}
?>
<main>
    <section class="home-hero" style="--hero-image: url('assets/img/home-hero.webp')">
        <div class="container home-hero__content">
            <p class="home-hero__subtitle">Welcome to GO SRILANKA</p>
            <h1 class="home-hero__title">Explore the Beauty of <br>Sri Lanka</h1>
            <p class="home-hero__description">
                Welcome to our travel website! We specialize in creating unforgettable journeys across the globe,
                with a special focus on the tropical paradise of Sri Lanka. From pristine beaches and lush forests
                to ancient heritage and vibrant cities, discover the magic of travel with us.
            </p>
            <?php if (is_logged_in()): ?>
                <a href="destination.php" class="glass-button">Start Your Journey <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <?php else: ?>
                <a href="start.php?login_required=true" class="glass-button js-open-login">Start Your Journey <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <?php endif; ?>
        </div>
    </section>
</main>

<div id="loginModal" class="modal" role="dialog" aria-modal="true" aria-label="Login or register">
    <div class="modal-content">
        <button type="button" class="close-button" aria-label="Close">&times;</button>

        <div class="modal-tabs" role="tablist">
            <button type="button" class="tab-button active" data-tab="login" role="tab" aria-selected="true">Login</button>
            <button type="button" class="tab-button" data-tab="register" role="tab" aria-selected="false">Register</button>
        </div>

        <div id="login-tab-content" class="tab-content active" role="tabpanel">
            <h2>Login to Your Account</h2>
            <?php if ($flash['login_error']): ?>
                <p class="error-message"><?= e($flash['login_error']) ?></p>
            <?php endif; ?>
            <?php if ($flash['registration_success']): ?>
                <p class="success-message"><?= e($flash['registration_success']) ?></p>
            <?php endif; ?>

            <form class="auth-form" action="process_login.php" method="POST">
                <?= csrf_field() ?>
                <label for="username">Username/Email</label>
                <input type="text" id="username" name="username" autocomplete="username" required>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
                <button type="submit">Login</button>
                <p class="auth-form__links">Don't have an account? <a href="#" data-show-tab="register">Register here</a></p>
            </form>
        </div>

        <div id="register-tab-content" class="tab-content" role="tabpanel">
            <h2>Register New Account</h2>
            <?php if ($flash['registration_error']): ?>
                <p class="error-message"><?= e($flash['registration_error']) ?></p>
            <?php endif; ?>

            <form class="auth-form" action="register.php" method="POST">
                <?= csrf_field() ?>
                <label for="reg_username">Username</label>
                <input type="text" id="reg_username" name="reg_username" autocomplete="username" minlength="3" maxlength="30" required>
                <label for="reg_email">Email</label>
                <input type="email" id="reg_email" name="reg_email" autocomplete="email" required>
                <label for="reg_password">Password</label>
                <input type="password" id="reg_password" name="reg_password" autocomplete="new-password" minlength="8" required>
                <label for="reg_confirm_password">Confirm Password</label>
                <input type="password" id="reg_confirm_password" name="reg_confirm_password" autocomplete="new-password" minlength="8" required>
                <button type="submit">Register</button>
                <p class="auth-form__links">Already have an account? <a href="#" data-show-tab="login">Login here</a></p>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
