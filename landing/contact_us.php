<?php
session_start();
include '../header/landing_header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - FixPoint</title>
    <link rel="stylesheet" href="../style/contact.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>

    <div class="container">
        <main class="content">
            <header class="contact-header">
                <h1>Contact Us</h1>
            </header>

            <section class="contact-container">
                <div class="contact-info">
                    <h2>Get In Touch</h2>
                    <p>We’re here to help! Contact us for FixPoint: Smart Appliance Repair and Services Request Platform or any inquiries.</p>

                    <div class="contact-details">
                        <p><i class="fas fa-map-marker-alt"></i> Technological University of the Philippines - Taguig</p>
                        <p><i class="fas fa-phone"></i> +1 234 567 890</p>
                        <p><i class="fas fa-envelope"></i> group6@fixpoint.com</p>
                        <p><i class="fas fa-clock"></i> Mon - Sat: 9 AM - 6 PM</p>
                    </div>
                </div>

                <div class="contact-form">
                    <h2>Send Us a Message</h2>
                    <form action="#" method="POST">
                        <input type="text" name="name" placeholder="Your Name" required>
                        <input type="email" name="email" placeholder="Your Email" required>
                        <textarea name="message" placeholder="Your Message" required></textarea>
                        <button type="submit">Send Message</button>
                    </form>
                </div>
            </section>

            <section class="map-container">
                <h2>Find Us</h2>
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3861.785036744786!2d121.032068!3d14.5095888!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397cf00664007db%3A0x7785013f15f7f45e!2sTechnological%20University%20of%20the%20Philippines%20-%20Taguig%20Campus!5e0!3m2!1sen!2sph!4v1713456789012!5m2!1sen!2sph" 
                    width="100%" 
                    height="300" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </section>
        </main>
    </div>

    <footer class="contact-footer">
        <p>&copy; 2025 FixPoint: Smart Appliance Repair and Services Request Platform. All Rights Reserved.</p>
    </footer>

</body>
</html>
