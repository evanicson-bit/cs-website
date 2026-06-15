<?php
/**
 * navbar.php
 * Reusable Navbar Component
 * Department of Computer Science - BZU
 */
?>

<!-- =========================================================
     TOP BAR
========================================================= -->

<div id="bzu-topbar">

    <div class="container">

        <div class="bzu-topbar-inner">

            <div class="bzu-topbar-contact">

                <span>
                    <i class="bi bi-telephone-fill"></i>
                    (+92) 61 9210134
                </span>

                <span class="divider">|</span>

                <span>
                    <i class="bi bi-envelope-fill"></i>
                    cs@bzu.edu.pk
                </span>

            </div>

            <div class="bzu-topbar-links">

                <a href="http://cs-lms.bzu.edu.pk/">LMS Portal</a>

                <a href="http://cs.bzu.edu.pk/studentportal.php">
                    Student Portal
                </a>

                <a href="http://cs.bzu.edu.pk/admissions.php">
                    Admissions
                </a>

                <a href="http://cs.bzu.edu.pk/complaintform.php">
                    Contact Chairman
                </a>

            </div>

        </div>

    </div>

</div>

<!-- =========================================================
     MAIN NAVBAR
========================================================= -->

<nav id="bzu-navbar">

    <div class="container">

        <div class="bzu-navbar-wrapper">

            <!-- Brand -->
            <a class="bzu-navbar-brand" href="index.php">

                <img
                    src="assets/images/logo.png"
                    alt="BZU Logo"
                    onerror="this.style.display='none'"
                >

                <div class="bzu-brand-text">

                    <span class="bzu-brand-name">
                        BZU Multan
                    </span>

                    <span class="bzu-brand-sub">
                        Department of Computer Science
                    </span>

                </div>

            </a>

            <!-- Mobile Toggle -->
            <button
                class="bzu-navbar-toggle"
                id="bzuNavbarToggle"
                aria-label="Toggle Navigation"
                aria-expanded="false"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- Navigation -->
            <div class="bzu-navbar-menu" id="bzuNavbarMenu">

                <ul class="bzu-navbar-nav">

                    <li class="bzu-nav-item active">
                        <a href="index.php" class="bzu-nav-link">
                            Home
                        </a>
                    </li>

                    <!-- Programs -->
                    <li class="bzu-nav-item bzu-dropdown">

                        <button class="bzu-dropdown-toggle">

                            Programs

                            <i class="bi bi-chevron-down"></i>

                        </button>

                        <ul class="bzu-dropdown-menu">

                            <li><a href="programs.php">All Programs</a></li>
                            <li><a href="bs.php">BS Programs</a></li>
                            <li><a href="ads.php">ADS Programs</a></li>
                            <li><a href="ms.php">MS Programs</a></li>
                            <li><a href="phd.php">PHD Programs</a></li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/schemeofstudies.php">
                                    Scheme of Studies
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- Faculty -->
                    <li class="bzu-nav-item">
                        <a href="faculty.php" class="bzu-nav-link">
                            Faculty
                        </a>
                    </li>

                    <!-- Research -->
                    <li class="bzu-nav-item bzu-dropdown">

                        <button class="bzu-dropdown-toggle">

                            Research

                            <i class="bi bi-chevron-down"></i>

                        </button>

                        <ul class="bzu-dropdown-menu">

                            <li>
                                <a href="http://cs.bzu.edu.pk/getresearch.php">
                                    Publications
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/labs.php">
                                    Research Facilities
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/phdstudents.php/">
                                    PhD Scholars
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/researchcell/">
                                    Faculty Portal
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- Admissions -->
                    <li class="bzu-nav-item bzu-dropdown">

                        <button class="bzu-dropdown-toggle">

                            Admissions

                            <i class="bi bi-chevron-down"></i>

                        </button>

                        <ul class="bzu-dropdown-menu">

                            <li>
                                <a href="http://cs.bzu.edu.pk/admissions.php">
                                    Admission Info
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/lastmerits.php">
                                    Last Merits
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/meritcalc.php">
                                    Merit Calculator
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/scholarships.php">
                                    Scholarships
                                </a>
                            </li>

                            <li>
                                <a href="http://apply.bzu.edu.pk/bootstrap/login.php">
                                    Apply Online
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- Students -->
                    <li class="bzu-nav-item bzu-dropdown">

                        <button class="bzu-dropdown-toggle">

                            Students

                            <i class="bi bi-chevron-down"></i>

                        </button>

                        <ul class="bzu-dropdown-menu">

                            <li>
                                <a href="http://cs-lms.bzu.edu.pk/">
                                    LMS @ CS
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/timetables.php">
                                    Time Tables
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/datesheets.php">
                                    Exam Datesheets
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/thesis.php">
                                    Thesis Formats
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/digitallib.php">
                                    Digital Library
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/gallery.php">
                                    Gallery
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- Affiliations -->
                    <li class="bzu-nav-item bzu-dropdown">

                        <button class="bzu-dropdown-toggle">

                            Affiliations

                            <i class="bi bi-chevron-down"></i>

                        </button>

                        <ul class="bzu-dropdown-menu">

                            <li>
                                <a href="http://cs.bzu.edu.pk/affiliatecolleges.php">
                                    Affiliated Colleges
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/downloads/ADS.CS.21.pdf">
                                    ADS (CS)
                                </a>
                            </li>

                            <li>
                                <a href="http://cs.bzu.edu.pk/downloads/BSCS.21.Colleges.pdf">
                                    BS(CS) Colleges
                                </a>
                            </li>

                        </ul>

                    </li>

                </ul>

            </div>

        </div>

    </div>

</nav>