<?php
require_once __DIR__ . '/includes/security.php';

$page = [
    'title'  => 'Contact Us',
    'css'    => ['contact'],
    'js'     => ['contact'],
    'active' => 'contact',
];
require __DIR__ . '/includes/layout/header.php';
?>
<section class="page-hero" style="--hero-image: url('assets/img/contact-hero.webp')">
    <div class="page-hero__content">
        <h1>Contact Us</h1>
        <p>Let's plan your perfect Sri Lankan adventure</p>
    </div>
</section>

<main class="contact-content-section">
    <div class="container content-wrapper">
        <section class="contact-panel" aria-labelledby="get-in-touch">
            <h2 id="get-in-touch">Get In Touch</h2>
            <p class="section-description">Whether you have questions about our tours, need more info about your trip, or just want to say hi, feel free to contact us.</p>

            <div class="contact-item">
                <i class="fas fa-phone-alt" aria-hidden="true"></i>
                <div>
                    <h3>Phone</h3>
                    <p>Pre-sales Inquiries:<br>+94 77 400 0022</p>
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-envelope" aria-hidden="true"></i>
                <div>
                    <h3>Email</h3>
                    <p>Send us your question:<br>info@gosrilanka.com</p>
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                <div>
                    <h3>Office Location</h3>
                    <p>University of Kelaniya,<br>Kelaniya,<br>Sri Lanka</p>
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-clock" aria-hidden="true"></i>
                <div>
                    <h3>Business Hours</h3>
                    <p>Mon - Fri: 9 AM - 5 PM<br>Sat - Sun: Closed</p>
                </div>
            </div>

            <div class="follow-us">
                <h3>Follow Us</h3>
                <div class="social-icons">
                    <a href="#" aria-label="Facebook" class="social-facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                    <a href="#" aria-label="Twitter" class="social-twitter"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                    <a href="#" aria-label="Instagram" class="social-instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                    <a href="#" aria-label="YouTube" class="social-youtube"><i class="fab fa-youtube" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

        <section class="contact-panel" aria-labelledby="send-message">
            <h2 id="send-message">Send A Message</h2>
            <p class="section-description">Fill out the form below and we'll get back to you as soon as possible.</p>

            <form class="contact-form" id="contactForm" action="process_contact.php" method="POST">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="contactFullName">Full Name</label>
                    <input type="text" id="contactFullName" name="contactFullName" placeholder="Full Name" maxlength="100" autocomplete="name" required>
                </div>
                <div class="form-group">
                    <label for="contactEmail">Email Address</label>
                    <input type="email" id="contactEmail" name="contactEmail" placeholder="Email Address" autocomplete="email" required>
                </div>
                <div class="form-group full-width">
                    <label for="contactSubject">Subject</label>
                    <input type="text" id="contactSubject" name="contactSubject" placeholder="Subject of your message" maxlength="150" required>
                </div>
                <div class="form-group full-width">
                    <label for="contactMessage">Your Message</label>
                    <textarea id="contactMessage" name="contactMessage" rows="6" maxlength="5000" placeholder="Type your message here..." required></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn--success btn--large">
                        Send Message <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
            </form>
        </section>
    </div>
</main>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
