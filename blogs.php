<?php
$pageTitle = "Research & Insights | Dhanusu Facility Solutions";
$pageCss = "blog.css";
$pageJs = "blog.js";

include 'layouts/header.php';
?>

<!-- HERO -->

<section class="blog-hero">

    <div class="hero-content reveal-up">

        <span class="hero-tag">
            Research • Insights • Facility Management
        </span>

        <h1>
            Research & Industry Insights
        </h1>

        <p>
            Explore research papers, industry trends, outsourcing strategies,
            workforce management practices, and facility management innovations.
        </p>

    </div>

</section>

<!-- BLOG SECTION -->

<section class="blog-section">

    <div class="container">

        <div class="section-heading reveal-up">

            <h2>Latest Research Articles</h2>

            <p>
                Discover valuable studies and academic research relevant to
                facility management and business operations.
            </p>

        </div>

        <div class="blog-grid">

            <!-- BLOG 1 -->

            <article class="blog-card reveal-up">

                <div class="blog-image">

                    <img src="assets/images/house.jpg"
                         alt="Facility Management Research">

                </div>

                <div class="blog-content">

                    <span class="category">
                        Facility Management
                    </span>

                    <h3>
                        Outsourcing in Facilities Management – A Literature Review
                    </h3>

                    <p>
                        An extensive review of outsourcing practices in facility
                        management, including housekeeping, security services,
                        maintenance, workforce deployment, and operational efficiency.
                    </p>

                    <a href="blog1.php?id=1"
                       class="read-more">

                        Read Article →

                    </a>

                </div>

            </article>

            <!-- BLOG 2 -->

            <article class="blog-card reveal-up">

                <div class="blog-image">

                    <img src="assets/images/house.jpg"
                         alt="Sustainable FM">

                </div>

                <div class="blog-content">

                    <span class="category">
                        Sustainability
                    </span>

                    <h3>
                        Sustainable Outsourcing Services for Facilities Management
                    </h3>

                    <p>
                        Research focused on sustainable facility operations,
                        service quality, vendor relationships, compliance,
                        environmental responsibility, and long-term value creation.
                    </p>

                    <a href="blog-details.php?id=2"
                       class="read-more">

                        Read Article →

                    </a>

                </div>

            </article>

        </div>

    </div>

</section>

<!-- CTA -->

<section class="research-cta">

    <div class="cta-box reveal-up">

        <h2>
            Looking for Professional Facility Solutions?
        </h2>

        <p>
            Connect with Dhanusu Facility Solutions for customized facility
            management, housekeeping, security, compliance, and workforce services.
        </p>

        <a href="contact.php" class="cta-btn">
            Contact Us
        </a>

    </div>

</section>

<?php include 'layouts/footer.php'; ?>