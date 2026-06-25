<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="topbar.css">
</head>
<body>
    <!-- TOP BAR START -->
<div class="top-bar sticky-top">
    <div class="container-fluid">
        <div class="row align-items-center">

            <!-- Left -->
            <div class="col-lg-3 col-md-4 d-none d-md-flex">
                <div class="top-contact">
                    <i class="bi bi-telephone-fill"></i>
                    <a href="tel:+919999999999">
                        +91 99999 99999
                    </a>
                </div>
            </div>

            <!-- Center -->
            <div class="col-lg-6 col-md-4 col-12 text-center">
                <div class="welcome-text">
                    Welcome to Dhanusu Facility Solutions
                </div>
            </div>

            <!-- Right -->
            <div class="col-lg-3 col-md-4 d-none d-md-flex justify-content-end">
                <div class="top-right-info">
                    <span>
                        <i class="bi bi-envelope-fill"></i>
                        info@dhanusu.com
                    </span>

                    <span class="ms-3">
                        <i class="bi bi-clock-fill"></i>
                        Mon - Sat : 9 AM - 6 PM
                    </span>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- TOP BAR END -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const messages = [
        "Welcome to Dhanusu Facility Solutions",
        "Professional Housekeeping Services",
        "Trusted Security Guarding Solutions",
        "Contract Labour Services",
        "Deep Cleaning Experts",
        "Pest Control & Fumigation Services",
        "Your Complete Facility Management Partner"
    ];

    const welcomeText = document.querySelector(".welcome-text");

    let current = 0;

    setInterval(() => {

        welcomeText.classList.add("fade");

        setTimeout(() => {

            current = (current + 1) % messages.length;
            welcomeText.textContent = messages[current];

            welcomeText.classList.remove("fade");

        }, 500);

    }, 3000);

});
</script>
    
</body>
</html>