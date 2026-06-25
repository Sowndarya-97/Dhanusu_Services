<?php
$pageTitle = "Contract Services";
$pageCss   = "contract.css";
$pageJs    = "contract.js";

include 'layouts/header.php';
?>

<!-- HERO SECTION -->

<section class="cl-hero">

    <div class="container">

        <div class="cl-hero-wrapper">

            <!-- LEFT CONTENT -->

            <div class="cl-hero-content reveal-left">

                <span class="cl-tag">
                    Contract Labour Solutions
                </span>

                <h1>
                    Skilled Workforce.
                    Ready When You Need.
                </h1>

                <p>
                    We provide reliable, background-verified,
                    and professionally managed contract labour
                    for industries, offices, factories, IT parks,
                    and project-based operations.
                </p>

                
            </div>

            <!-- RIGHT IMAGE -->

            <div class="cl-hero-image reveal-right">

                <img src="assets/images/house.jpg"
                     alt="Contract Labour">

            </div>

        </div>

    </div>

</section>

<!-- section 1 -->
 <!-- WORK PROCESS -->

<section class="cl-process-section">

    <div class="container">

        <!-- HEADING -->

        <div class="cl-process-heading reveal-up">

            <span class="cl-process-tag">
                How We Work
            </span>

            <h2>
                Simple, Fast & Reliable
                Labour Deployment Process
            </h2>

        </div>

        <!-- TIMELINE -->

        <div class="cl-timeline">

            <!-- STEP 1 -->

            <div class="cl-step reveal-left">

                <div class="cl-step-icon">
                    <i class="bi bi-clipboard-check"></i>
                </div>

                <div class="cl-step-content">

                    <h4>Requirement Analysis</h4>

                    <p>
                        We understand your manpower needs,
                        shift timings, and skill requirements.
                    </p>

                </div>

            </div>

            <!-- STEP 2 -->

            <div class="cl-step reveal-right">

                <div class="cl-step-icon">
                    <i class="bi bi-person-badge"></i>
                </div>

                <div class="cl-step-content">

                    <h4>Skill Matching</h4>

                    <p>
                        We select verified and trained
                        contract workers based on your requirement.
                    </p>

                </div>

            </div>

            <!-- STEP 3 -->

            <div class="cl-step reveal-left">

                <div class="cl-step-icon">
                    <i class="bi bi-truck"></i>
                </div>

                <div class="cl-step-content">

                    <h4>Quick Deployment</h4>

                    <p>
                        Immediate workforce allocation
                        and on-site placement without delay.
                    </p>

                </div>

            </div>

            <!-- STEP 4 -->

            <div class="cl-step reveal-right">

                <div class="cl-step-icon">
                    <i class="bi bi-shield-check"></i>
                </div>

                <div class="cl-step-content">

                    <h4>Supervision & Support</h4>

                    <p>
                        Continuous monitoring, reporting,
                        and replacement support if required.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- section 2 -->

<!-- INDUSTRIES SECTION -->

<section class="cl-industries-section">

    <div class="container">

        <!-- HEADING -->

        <div class="cl-industries-heading reveal-up">

            <span class="cl-industries-tag">
                Industries We Serve
            </span>

            <h2>
                Reliable Contract Labour
                Across Key Industries
            </h2>

            <p>
                We provide skilled and semi-skilled manpower
                solutions tailored for different working environments
                with full supervision and compliance support.
            </p>

        </div>

        <!-- GRID -->

        <div class="cl-industries-grid">

            <!-- ITEM -->

            <div class="cl-industry-card reveal-up">

                <div class="cl-industry-icon">
                    <i class="bi bi-pc-display"></i>
                </div>

                <h4>IT Parks</h4>

                <p>
                    Support staff, housekeeping,
                    and facility manpower for IT operations.
                </p>

            </div>

            <!-- ITEM -->

            <div class="cl-industry-card reveal-up">

                <div class="cl-industry-icon">
                    <i class="bi bi-building"></i>
                </div>

                <h4>Corporate Offices</h4>

                <p>
                    Office assistants, admin support,
                    and maintenance manpower.
                </p>

            </div>

            <!-- ITEM -->

            <div class="cl-industry-card reveal-up">

                <div class="cl-industry-icon">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>

                <h4>Factories</h4>

                <p>
                    Skilled and unskilled workers
                    for production and operations.
                </p>

            </div>

            <!-- ITEM -->

            <div class="cl-industry-card reveal-up">

                <div class="cl-industry-icon">
                    <i class="bi bi-truck"></i>
                </div>

                <h4>Warehouses</h4>

                <p>
                    Loading, unloading, and logistics
                    support manpower services.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- section 3 -->

<!-- JOIN FORM SECTION -->

<section class="cl-form-section">

    <div class="container">

        <div class="cl-form-wrapper">

            <!-- LEFT INFO -->

            <div class="cl-form-info reveal-left">

                <span class="cl-form-tag">
                    Join As Contract Labour
                </span>

                <h2>
                    Start Your Work Journey
                    With Trusted Opportunities
                </h2>

                <p>
                    Register with us to get placed in reliable
                    contract jobs across IT parks, factories,
                    warehouses, and corporate facilities.
                </p>

                <ul class="cl-form-benefits">

                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Verified job placements
                    </li>

                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Quick onboarding process
                    </li>

                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Regular work opportunities
                    </li>

                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Safe & supervised work environment
                    </li>

                </ul>

            </div>

            <!-- RIGHT FORM -->

            <div class="cl-form-card reveal-right">

                <h3>Registration Form</h3>

                <form>

                    <input type="text" placeholder="Full Name" required>

                    <input type="tel" placeholder="Phone Number" required>

                    <input type="email" placeholder="Email Address" required>

                    <select required>
                        <option value="">Select Work Type</option>
                        <option>Skilled Labour</option>
                        <option>Unskilled Labour</option>
                        <option>Helper</option>
                        <option>Supervisor</option>
                    </select>

                    <input type="text" placeholder="Preferred Location">

                    <button type="submit">
                        Submit Registration
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>













<?php include 'layouts/footer.php'; ?>