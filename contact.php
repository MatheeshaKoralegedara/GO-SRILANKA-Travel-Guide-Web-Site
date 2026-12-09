<?php
require_once __DIR__ . '/includes/security.php';

$page = [
    'title'       => 'Contact us',
    'description' => 'Questions about a tour or your trip? Call, email or send the Go Sri Lanka team a message.',
    'css'         => ['contact'],
    'active'      => 'contact',
];
require __DIR__ . '/includes/layout/header.php';
?>
<main id="main" tabindex="-1">
    <header class="page-header container">
        <p class="breadcrumb"><a href="start.php">Home</a> / Contact</p>
        <h1>Contact us</h1>
        <p class="lead">Questions about a tour, or help planning your trip? We usually reply within one working day.</p>
    </header>

    <div class="container contact">
        <aside class="contact-info" aria-labelledby="get-in-touch">
            <img class="contact-info__photo" src="assets/img/contact-hero.webp" alt="" width="1600" height="1067" loading="lazy">
            <div class="contact-info__body">
                <h2 id="get-in-touch">Get in touch</h2>
                <ul class="contact-list">
                    <li>
                        <span class="contact-list__icon" aria-hidden="true"><i class="fas fa-phone-alt"></i></span>
                        <div><strong>Phone</strong><a href="tel:+94774000022">+94 77 400 0022</a></div>
                    </li>
                    <li>
                        <span class="contact-list__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                        <div><strong>Email</strong><a href="mailto:info@gosrilanka.com">info@gosrilanka.com</a></div>
                    </li>
                    <li>
                        <span class="contact-list__icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
                        <div><strong>Office</strong><span>University of Kelaniya, Kelaniya, Sri Lanka</span></div>
                    </li>
                    <li>
                        <span class="contact-list__icon" aria-hidden="true"><i class="fas fa-clock"></i></span>
                        <div><strong>Hours</strong><span>Mon–Fri, 9 AM – 5 PM</span></div>
                    </li>
                </ul>
            </div>
        </aside>

        <section class="card card--raised contact-form-card" aria-labelledby="send-message">
            <h2 id="send-message">Send a message</h2>
            <form class="form-grid" action="process_contact.php" method="POST">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="contactFullName">Full name</label>
                    <input type="text" id="contactFullName" name="contactFullName" minlength="2" maxlength="100" autocomplete="name" required>
                </div>
                <div class="field">
                    <label for="contactEmail">Email</label>
                    <input type="email" id="contactEmail" name="contactEmail" autocomplete="email" required>
                </div>
                <div class="field field--full">
                    <label for="contactSubject">Subject</label>
                    <input type="text" id="contactSubject" name="contactSubject" maxlength="150" required>
                </div>
                <div class="field field--full">
                    <label for="contactMessage">Message</label>
                    <textarea id="contactMessage" name="contactMessage" rows="6" maxlength="5000" required></textarea>
                </div>
                <div class="field--full">
                    <button type="submit" class="btn btn--primary btn--large">Send message</button>
                </div>
            </form>
        </section>
    </div>
</main>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
