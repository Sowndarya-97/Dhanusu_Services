<?php
$pageTitle = "Gallery | Dhanusu Facility Solutions";
$pageCss   = "gallery.css";
$pageJs    = "gallery.js";

include 'layouts/header.php';
?>

<!-- HERO -->
<section class="gallery-hero">

    <div class="hero-content reveal-up">
        <h1>Our Gallery</h1>

        <p>
            Explore our facility management services through real project
            photographs and operational excellence delivered across industries.
        </p>
    </div>

</section>

<?php

$services = [

[
'title' => 'House Keeping (Static & Events)',
'images' => [
['assets/images/housekeeping-1.jpg','Office Housekeeping'],
['assets/images/housekeeping-2.jpg','Commercial Cleaning'],
['assets/images/housekeeping-3.jpg','Event Housekeeping']
]
],

[
'title' => 'Security Guarding (Static & Events)',
'images' => [
['security-1.jpg','Corporate Security'],
['security-2.jpg','Event Security'],
['security-3.jpg','Industrial Security']
]
],

[
'title' => 'Contract Labours',
'images' => [
['labour-1.jpg','Skilled Workforce'],
['labour-2.jpg','Industrial Support'],
['labour-3.jpg','Operational Labour']
]
],

[
'title' => 'Deep Cleaning',
'images' => [
['deepclean-1.jpg','Office Deep Cleaning'],
['deepclean-2.jpg','Industrial Cleaning'],
['deepclean-3.jpg','Floor Restoration']
]
],

[
'title' => 'Pest Control & Fumigation',
'images' => [
['pest-1.jpg','Pest Inspection'],
['pest-2.jpg','Fumigation Service'],
['pest-3.jpg','Preventive Treatment']
]
],

[
'title' => 'Air Sterilization',
'images' => [
['air-1.jpg','Air Purification'],
['air-2.jpg','HVAC Sterilization'],
['air-3.jpg','Indoor Air Quality']
]
],

[
'title' => 'Cleaning Chemicals, Machines, Tools & Tackles Supply',
'images' => [
['supply-1.jpg','Cleaning Equipment'],
['supply-2.jpg','Industrial Chemicals'],
['supply-3.jpg','Professional Tools']
]
],

[
'title' => 'Statutory Compliance',
'images' => [
['compliance-1.jpg','Documentation'],
['compliance-2.jpg','Compliance Audits'],
['compliance-3.jpg','Regulatory Support']
]
],

[
'title' => 'Payroll Management',
'images' => [
['payroll-1.jpg','Payroll Processing'],
['payroll-2.jpg','Salary Management'],
['payroll-3.jpg','HR Administration']
]
]

];

foreach($services as $service):
?>

<section class="gallery-service">

    <div class="container">

        <h2 class="reveal-left">
            <?php echo $service['title']; ?>
        </h2>

        <div class="gallery-grid">

            <?php foreach($service['images'] as $image): ?>

            <div class="gallery-card reveal-up">

                <img src="<?php echo $image[0]; ?>" alt="<?php echo $image[1]; ?>">

                <div class="gallery-caption">
                    <?php echo $image[1]; ?>
                </div>

            </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php endforeach; ?>

<?php include 'layouts/footer.php'; ?>