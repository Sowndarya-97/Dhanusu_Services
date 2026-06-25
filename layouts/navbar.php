<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="navbar.css">
</head>
<body>
    

    <nav class="navbar navbar-expand-xl dfs-navbar sticky-top">


<div class="container">

    <!-- LOGO -->
    <a class="navbar-brand" href="index.php">
        <img src="assets/images/logo.png"
             alt="Dhanusu Facility Solutions">
    </a>

    <!-- HAMBURGER -->
    <button class="navbar-toggler"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#mobileMenu">

        <i class="bi bi-list"></i>

    </button>

    <!-- DESKTOP MENU -->
    <div class="collapse navbar-collapse"
         id="navbarMenu">

        <ul class="navbar-nav mx-auto align-items-xl-center">

            <li class="nav-item">
                <a class="nav-link active"
                   href="index.php">
                    Home
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link"
                   href="about.php">
                    About Us
                </a>
            </li>

            <!-- SERVICES -->
            <li class="nav-item dropdown">

                <a class="nav-link dropdown-toggle"
                   href="#"
                   role="button"
                   data-bs-toggle="dropdown"
                   aria-expanded="false">

                    Services

                </a>

                <ul class="dropdown-menu">

                    <li>
                        <a class="dropdown-item" href="housekeeping.php">
                            House Keeping (Static & Events)
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="security.php">
                            Security Guarding (Static & Events)
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="contract.php">
                            Contract Labours
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            Deep Cleaning
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            Pest Control & Fumigation
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            Air Sterilization
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            Cleaning Chemicals & Supplies
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            Statutory Compliance
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            Payroll Management
                        </a>
                    </li>

                </ul>

            </li>

            <li class="nav-item">
                <a class="nav-link"
                   href="careers.php">
                    Careers
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link"
                   href="gallery.php">
                    Gallery
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link"
                   href="blogs.php">
                    Blogs
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link"
                   href="contact.php">
                    Contact Us
                </a>
            </li>

        </ul>

        <!-- BUTTON -->
        <a href="login.php"
           class="dfs-login-btn">

            Sign In / Up

        </a>

    </div>

</div>


</nav>

<!-- MOBILE MENU -->

<div class="offcanvas offcanvas-start"
     tabindex="-1"
     id="mobileMenu">


<div class="offcanvas-header">

    <h5>
        Dhanusu Facility Solutions
    </h5>

    <button type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas">
    </button>

</div>

<div class="offcanvas-body">

    <ul class="mobile-menu">

        <li><a href="index.php">Home</a></li>

        <li><a href="about.php">About Us</a></li>

        <!-- SERVICES DROPDOWN -->

<li class="mobile-dropdown">

    <button class="mobile-dropdown-btn">

        <span>Services</span>

        <i class="bi bi-chevron-down"></i>

    </button>

    <ul class="mobile-submenu">

        <li>
            <a href="#">
                House Keeping
            </a>
        </li>

        <li>
            <a href="#">
                Security Guarding
            </a>
        </li>

        <li>
            <a href="#">
                Contract Labours
            </a>
        </li>

        <li>
            <a href="#">
                Deep Cleaning
            </a>
        </li>

        <li>
            <a href="#">
                Pest Control
            </a>
        </li>

        <li>
            <a href="#">
                Air Sterilization
            </a>
        </li>

        <li>
            <a href="#">
                Cleaning Supplies
            </a>
        </li>

        <li>
            <a href="#">
                Statutory Compliance
            </a>
        </li>

        <li>
            <a href="#">
                Payroll Management
            </a>
        </li>

    </ul>

</li>
        <li><a href="careers.php">Careers</a></li>

        <li><a href="gallery.php">Gallery</a></li>

        <li><a href="blogs.php">Blogs</a></li>

        <li><a href="contact.php">Contact Us</a></li>

    </ul>

    <a href="login.php"
       class="dfs-login-btn w-100 mt-4 text-center">

        Login

    </a>

</div>


</div>


   </nav>


<!-- MOBILE MENU -->

<div class="offcanvas offcanvas-start"
     tabindex="-1"
     id="mobileMenu">

    <div class="offcanvas-header">

        <h5>Dhanusu Facility Solutions</h5>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="offcanvas"></button>

    </div>

    <div class="offcanvas-body">

        <ul class="mobile-menu">

            <li><a href="index.php">Home</a></li>

            <li><a href="about.php">About Us</a></li>

            <li class="mobile-service-title">
                Services
            </li>

            <li><a href="#">House Keeping</a></li>
            <li><a href="#">Security Guarding</a></li>
            <li><a href="#">Contract Labours</a></li>
            <li><a href="#">Deep Cleaning</a></li>
            <li><a href="#">Pest Control</a></li>
            <li><a href="#">Air Sterilization</a></li>
            <li><a href="#">Cleaning Supplies</a></li>
            <li><a href="#">Statutory Compliance</a></li>
            <li><a href="#">Payroll Management</a></li>

            <li><a href="careers.php">Careers</a></li>

            <li><a href="gallery.php">Gallery</a></li>

            <li><a href="blogs.php">Blogs</a></li>

            <li><a href="contact.php">Contact Us</a></li>

        </ul>

        <a href="login.php" class="dfs-login-btn w-100 mt-3">
            Login
        </a>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="navbar.js"></script>
</body>
</html>