<?php
require_once __DIR__ . '/includes/security.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - GO SRILANKA</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif; 
            line-height: 1.6;
            color: #333; 
            background-color: #f4f4f4; 
        }

        
        .container {
            max-width: 1200px; 
            margin: 0 auto;
            padding: 0 20px;
        }

        
        .navbar {
            background-color: #2a2c3a; 
            color: #fff;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo a {
            color: #fff;
            text-decoration: none;
            font-size: 24px;
            font-weight: bold;
        }

        .nav-links ul {
            list-style: none;
            display: flex;
            align-items: center;
        }

        .nav-links ul li {
            margin-left: 30px;
        }

        .nav-links ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            padding: 5px 0;
            transition: color 0.3s ease;
        }

        .nav-links ul li a:hover,
        .nav-links ul li a.active {
            color: #ffd700;
        }

        .book-now-btn-nav {
            background-color: #ffd700;
            color: #2a2c3a; 
            border: none; 
            padding: 10px 18px; 
            border-radius: 20px; 
            cursor: pointer; 
            font-size: 16px; 
            margin-left: 15px; 
            transition: background-color 0.3s ease, transform 0.2s ease; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.2); 
            white-space: nowrap; 
            font-weight: 500; 
            text-decoration: none;
        }

        .book-now-btn-nav a {
            text-decoration: none;
            color: inherit; 
        }

        .book-now-btn-nav:hover {
            background-color: #e6c200;
            transform: translateY(-1px);
        }

        
        .contact-hero {
            background-image: url('contact.jpeg'); 
            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 0;
        }

        .contact-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5); 
            z-index: 1;
        }

        .contact-hero-content {
            text-align: center;
            color: #fff;
            z-index: 2;
        }

        .contact-hero-content h1 {
            font-size: 48px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .contact-hero-content p {
            font-size: 18px;
            opacity: 0.9;
        }

        
        .contact-content-section {
            background-color: #fff;
            padding: 60px 0;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-top: -50px; 
            position: relative;
            z-index: 1;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .content-wrapper {
            display: flex;
            justify-content: space-between;
            gap: 40px; 
            flex-wrap: wrap; 
        }

        .get-in-touch,
        .send-message {
            flex: 1; 
            min-width: 300px; 
            padding: 30px;
            background-color: #fefefe; 
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); 
        }

        .get-in-touch h2,
        .send-message h2 {
            font-size: 32px;
            margin-bottom: 15px;
            color: #2a2c3a;
            text-align: center; 
        }

        .section-description {
            font-size: 15px;
            color: #666;
            margin-bottom: 30px;
            text-align: center; 
        }

        
        .contact-item {
            display: flex;
            align-items: flex-start; 
            margin-bottom: 25px;
        }

        .contact-item i {
            font-size: 24px;
            color: #ffd700; 
            margin-right: 15px;
            width: 30px; 
            text-align: center;
        }

        .contact-item h3 {
            font-size: 18px;
            margin-bottom: 5px;
            color: #2a2c3a;
        }

        .contact-item p {
            font-size: 15px;
            color: #555;
        }

        
        .follow-us {
            margin-top: 30px;
            text-align: center;
        }
        .follow-us h3 {
            margin-bottom: 15px;
            font-size: 18px;
            color: #2a2c3a;
        }

        .social-icons a {
            display: inline-block;
            font-size: 20px;
            color: #fff;
            background-color: #555; 
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin: 0 5px; 
            transition: background-color 0.3s ease;
        }

        
        .social-icons .fa-facebook-f { background-color: #3b5998; }
        .social-icons .fa-twitter { background-color: #00acee; }
        .social-icons .fa-instagram { background-color: #C13584; }
        .social-icons .fa-youtube { background-color: #FF0000; }

        .social-icons a:hover {
            opacity: 0.8;
        }

        
        .contact-form {
            display: flex;
            flex-wrap: wrap; 
            gap: 20px; 
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.half-width {
            flex: 1 1 calc(50% - 10px); 
            min-width: 200px; 
        }

        .form-group.full-width {
            flex: 1 1 100%; 
        }

        .form-group label {
            font-size: 14px;
            color: #555;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group input[type="date"],
        .form-group input[type="number"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            background-color: #f9f9f9;
            color: #333;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #ffd700;
            box-shadow: 0 0 5px rgba(255, 215, 0, 0.5);
            outline: none;
        }

        .form-group textarea {
            resize: vertical; 
            min-height: 100px;
        }

        .submit-btn-container {
            flex: 1 1 100%;
            text-align: center; 
            margin-top: 20px;
        }

        .submit-contact-btn {
            background-color: #28a745;
            color: #fff;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .submit-contact-btn:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }

        
        .footer {
            background-color: #2a2c3a;
            color: #fff;
            text-align: center;
            padding: 30px 20px;
            margin-top: 50px;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .footer p {
            font-size: 14px;
            opacity: 0.8;
        }

        
        @media (max-width: 768px) {
            .nav-links {
                display: none; 
            }

            .contact-hero {
                height: 250px;
            }
            .contact-hero-content h1 {
                font-size: 38px;
            }

            .content-wrapper {
                flex-direction: column; 
            }

            .get-in-touch,
            .send-message {
                min-width: unset; 
                width: 100%;
            }

            .form-group.half-width {
                flex: 1 1 100%; 
            }

            .book-now-btn-nav {
                margin-left: 0;
                margin-top: 10px; 
            }
        }

        @media (max-width: 480px) {
            .navbar .container {
                flex-direction: column;
                align-items: flex-start;
            }

            .logo {
                margin-bottom: 10px;
            }

            .contact-hero {
                padding: 60px 20px;
            }

            .contact-hero-content h1 {
                font-size: 32px;
            }

            .contact-hero-content p {
                font-size: 16px;
            }

            .contact-content-section {
                padding: 30px 0;
                margin-top: -30px;
            }
            
            .get-in-touch,
            .send-message {
                padding: 20px;
            }

            .get-in-touch h2,
            .send-message h2 {
                font-size: 28px;
            }
            .submit-contact-btn {
                font-size: 16px;
                padding: 12px 25px;
            }
        }
    </style>
</head>
<body>

    
    <header class="navbar">
        <div class="container nav-content">
            <div class="logo">
                <a href="start.php">GO SRILANKA</a>
            </div>
            <nav class="nav-links">
                <ul>
                    <li><a href="start.php">Home</a></li>
                    <li><a href="destination.php">Destinations</a></li>
                    <li><a href="contact.php" class="active">Contact Us</a></li>
                    <button class="book-now-btn-nav"><a href="booknow.php">Book Now</a></button>
                </ul>
                
            </nav>
        </div>
    </header>

    
    <section class="contact-hero">
        <div class="contact-hero-content">
            <h1>Contact Us</h1>
            <p>Let's plan your perfect Sri Lankan adventure</p>
        </div>
    </section>

    
    <section class="contact-content-section">
        <div class="container content-wrapper">
            
            <div class="get-in-touch">
                <h2>Get In Touch</h2>
                <p class="section-description">Whether you have questions about our tours, need more info about your trip, or just want to say hi, feel free to contact us.</p>

                <div class="contact-item">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <h3>Phone</h3>
                        <p>Pre-sales Inquiries:<br>+94 77 400 0022</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h3>Email</h3>
                        <p>Send us your question:<br>info@gosrilanka.com</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h3>Office Location</h3>
                        <p>University of Kelaniya,<br>Kelaniya,<br>Sri Lanka</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h3>Business Hours</h3>
                        <p>Mon - Fri: 9 AM - 5 PM<br>Sat - Sun: Closed</p>
                    </div>
                </div>

                <div class="follow-us">
                    <h3>Follow Us</h3>
                    <div class="social-icons">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            
            <div class="send-message">
                <h2>Send A Message</h2>
                <p class="section-description">Fill out the form below and we'll get back to you as soon as possible.</p>

                <form class="contact-form" id="contactForm" action="process_contact.php" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group half-width">
                        <label for="contactFullName">Full Name</label>
                        <input type="text" id="contactFullName" name="contactFullName" placeholder="Full Name" required>
                    </div>
                    <div class="form-group half-width">
                        <label for="contactEmail">Email Address</label>
                        <input type="email" id="contactEmail" name="contactEmail" placeholder="Email Address" required>
                    </div>
                    <div class="form-group full-width">
                        <label for="contactSubject">Subject</label>
                        <input type="text" id="contactSubject" name="contactSubject" placeholder="Subject of your message" required>
                    </div>
                    <div class="form-group full-width">
                        <label for="contactMessage">Your Message</label>
                        <textarea id="contactMessage" name="contactMessage" rows="6" placeholder="Type your message here..." required></textarea>
                    </div>
                    <div class="submit-btn-container">
                        <button type="submit" class="submit-contact-btn">
                            Send Message <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    
    <footer class="footer">
        <p>&copy; 2025 GO SRILANKA. All rights reserved.</p>
    </footer>

    <script>
document.getElementById("contactForm").addEventListener("submit", function (e) {
    const name = document.getElementById("contactFullName").value.trim();
    const email = document.getElementById("contactEmail").value.trim();
    const subject = document.getElementById("contactSubject").value.trim();
    const message = document.getElementById("contactMessage").value.trim();

    let errors = [];

    
    // Any name of 2+ characters (allows single names, middle names, accents, dots and dashes).
    if (name.length < 2) {
        errors.push("Full Name is required.");
    }


    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    if (!emailPattern.test(email)) {
        errors.push("Please enter a valid email address.");
    }

    
    if (subject === "") {
        errors.push("Subject is required.");
    }

    
    if (message === "") {
        errors.push("Message field cannot be empty.");
    }

    
    if (errors.length > 0) {
        e.preventDefault();
        alert("Please correct the following:\n\n" + errors.join("\n"));
    }
});
</script>

</body>
</html>