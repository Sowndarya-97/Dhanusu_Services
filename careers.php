<?php
$pageTitle = "Dhanusu Facility Solutions";
$pageCss = "career.css";
$pageJs = "career.js";
include 'layouts/header.php';
?>

<!-- HERO -->
<section class="hero">

    <div class="hero-left reveal-left">
        <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d" alt="Join Team">
    </div>

    <div class="hero-right reveal-right">
        <h1>Join Our Team</h1>
        <p>
            Be part of Dhanusu Solutions where innovation meets opportunity.
            We build modern digital experiences and grow together as a team.
        </p>

        <button class="cta">Explore Services</button>
    </div>

</section>

<!-- APPLICATION FORM -->
<section class="application-section">

    <div class="form-card reveal-right">

        <h2>Job Application</h2>
        <p>Apply now and be part of our team</p>

        <form>

            <input type="text" placeholder="Full Name" required>
            <input type="email" placeholder="Email Address" required>
            <input type="tel" placeholder="Phone Number" required>

            <select required>
                <option value="">Select Service Interest</option>
                <option>House Keeping (Static & Events)</option>
                <option>Security Guarding (Static & Events)</option>
                <option>Contract Labours</option>
                <option>Deep Cleaning</option>
                <option>Pest Control & Fumigation</option>
                <option>Air Sterilization</option>
                <option>Cleaning Chemicals & Equipment Supply</option>
                <option>Statutory Compliance</option>
                <option>Payroll Management</option>
            </select>

            <input type="text" placeholder="Experience (Years)">
            <input type="text" placeholder="Current Location">

            <textarea placeholder="Why should we hire you?"></textarea>

            <button type="submit">Submit Application</button>

        </form>

    </div>

</section>

<?php include 'layouts/footer.php'; ?>