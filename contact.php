<?php
$pageTitle = "Contact Us | Dhanusu Facility Solutions";
$pageCss = "contact.css";
$pageJs = "contact.js";
include 'layouts/header.php';
?>

<!-- CONTACT SECTION -->
<section class="contact-section">

    <!-- LEFT SIDE -->
    <div class="contact-left reveal-left">

        <h2>Contact Us</h2>
        <p>We are here to help you. Reach out anytime.</p>

        <!-- CONTACT INFO -->
<div class="info-box">
    <p>
        <i class="bi bi-telephone"></i>
        +91 98765 43210
    </p>

    <p>
        <i class="bi bi-envelope"></i>
        info@dhanusufacilitysolutions.com
    </p>

    <p>
        <i class="bi bi-geo-alt"></i>
        No. 123, Anna Salai,<br>
        Teynampet,<br>
        Chennai - 600018,<br>
        Tamil Nadu, India
    </p>
</div>

        <!-- WORKING HOURS -->
        <div class="info-box">
            <h4>Working Hours</h4>
            <p>Mon - Sat: 9:00 AM - 6:00 PM</p>
            <p>Sunday: Closed</p>
        </div>

        <!-- MAP -->
        <div class="map">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18..."
                loading="lazy">
            </iframe>
        </div>

        

    </div>

    <!-- RIGHT SIDE FORM -->
    <div class="contact-right reveal-right">

        <h2>Get in Touch</h2>

        <form>

            <input type="text" placeholder="Your Name" required>
            <input type="email" placeholder="Your Email" required>
            <input type="tel" placeholder="Phone Number" required>

            <textarea placeholder="Your Message"></textarea>

            <button type="submit">Send Message</button>

        </form>

        <div class="contact-features">

    <div class="feature-item">
        <i class="bi bi-lightning-charge-fill"></i>
        <div>
            <h4>Quick Response</h4>
            <p>Our team responds to inquiries within 24 hours.</p>
        </div>
    </div>

    <div class="feature-item">
        <i class="bi bi-shield-check"></i>
        <div>
            <h4>Trusted Service</h4>
            <p>Professional facility management solutions tailored to your needs.</p>
        </div>
    </div>

    <div class="feature-item">
        <i class="bi bi-headset"></i>
        <div>
            <h4>Dedicated Support</h4>
            <p>Experienced support team available throughout business hours.</p>
        </div>
    </div>

</div>
<div class="social">
    <a href="#"><i class="bi bi-facebook"></i></a>
    <a href="#"><i class="bi bi-instagram"></i></a>
    <a href="#"><i class="bi bi-linkedin"></i></a>
    <a href="#"><i class="bi bi-whatsapp"></i></a>
</div>

    </div>

</section>

<?php include 'layouts/footer.php'; ?>