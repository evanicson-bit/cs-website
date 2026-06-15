<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Department of Computer Science - Bahauddin Zakariya University, Multan" />
  <title>Department of Computer Science – BZU Multan</title>

  <!-- Bootstrap 5 CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- External CSS -->
  <link rel="stylesheet" href="assets/css/main.css" />
  <link rel="stylesheet" href="assets/css/global.css" />
  <link rel="stylesheet" href="assets/css/index.css" />
  <link rel="stylesheet" href="assets/css/faculty-section.css" />
  <link rel="stylesheet" href="assets/css/footer.css">
  <link rel="stylesheet" href="assets/css/navbar.css">
</head>

<body>


  <!-- ============================================================
       NAVBAR
       ============================================================ -->
  <?php include './components/navbar.php'; ?>



  <!-- =========================================================
     BREADCRUMB BAR
========================================================= -->


  <div id="breadcrumb-bar">

    <div class="container">

      <nav
        class="bzu-breadcrumb-nav"
        aria-label="breadcrumb">

        <ol class="bzu-breadcrumb">

          <li class="bzu-breadcrumb-item">

            <a href="index.php">

              <i class="bi bi-house-fill"></i>

              Home

            </a>

          </li>

          <li class="bzu-breadcrumb-item active"
            aria-current="page">

            Department of Computer Science

          </li>

        </ol>

      </nav>

    </div>

  </div>

  <!-- =========================================================
     HERO SECTION
========================================================= -->

  <section id="hero-section" style="background: url('https://cs.bzu.edu.pk/images/demo/slider/1.png') center/cover no-repeat; min-height: 500px;">

    <div class="hero-overlay">

      <div class="hero-content-wrapper">

        <h1 class="hero-title">
          Department Of Computer Science
        </h1>

        <p class="hero-description">
          Excellence in education, innovation, and research. Empowering the next generation of computer science professionals.
        </p>

        <div class="hero-buttons">
          <a href="admissions.php" class="hero-btn hero-btn-primary">
            Apply Now
          </a>
          <a href="programs.php" class="hero-btn hero-btn-secondary">
            Explore Programs
          </a>
        </div>

      </div>

    </div>

  </section>

  <!-- =========================================================
     QUICK LINKS BAND
========================================================= -->

  <section id="quick-links-band">

    <div class="container-fluid px-0">

      <div class="row g-0">

        <div class="col-md-6 col-lg-3">

          <a
            href="http://cs.bzu.edu.pk/crdc.bzu.edu.pk"
            class="quick-link-item">

            <i class="bi bi-cpu-fill"></i>

            <span>
              Computing Research Center
            </span>

          </a>

        </div>

        <div class="col-md-6 col-lg-3">

          <a
            href="http://cs.bzu.edu.pk/studentportal.php"
            class="quick-link-item">

            <i class="bi bi-person-badge-fill"></i>

            <span>
              Students Portal
            </span>

          </a>

        </div>

        <div class="col-md-6 col-lg-3">

          <a
            href="http://cs.bzu.edu.pk/gallery.php"
            class="quick-link-item">

            <i class="bi bi-images"></i>

            <span>
              ZACS Corner
            </span>

          </a>

        </div>

        <div class="col-md-6 col-lg-3">

          <a
            href="http://cs.bzu.edu.pk/alumni.cs/"
            class="quick-link-item">

            <i class="bi bi-people-fill"></i>

            <span>
              Alumni Corner
            </span>

          </a>

        </div>

      </div>

    </div>

  </section>

  <!-- ============================================================
       HOD'S MESSAGE SECTION
       ============================================================ -->
  <!-- =========================================================
     HOD MESSAGE SECTION
========================================================= -->

  <section id="hod-message-section">

    <div class="container">

      <div class="hod-grid">

        <!-- =========================================
                 LEFT IMAGE
            ========================================== -->

        <div class="hod-image-column">

          <div class="hod-image-wrap">

            <img
              src="./assets/images/1.jpg"
              alt="Chairman Department of Computer Science"
              class="hod-image">

          </div>

        </div>

        <!-- =========================================
                 RIGHT CONTENT
            ========================================== -->

        <div class="hod-content-column">

          <span class="hod-label">
            Chairman's Message
          </span>

          <h2 class="hod-title">
            Message from the Chairman
          </h2>

          <div class="hod-message-content">

            <p>

              Welcome to the Department of Computer Science
              at Bahauddin Zakariya University, Multan.
              Since its establishment, the department has
              remained committed to academic excellence,
              innovation, and research in the field of
              computing and emerging technologies.

            </p>

            <p>

              Our mission is to prepare students with strong
              theoretical foundations, practical expertise,
              and professional ethics required to contribute
              effectively in academia, industry, and society.
              We continuously strive to align our curriculum
              with international standards and evolving
              technological trends.

            </p>

            <p>

              The department offers a collaborative academic
              environment supported by experienced faculty,
              modern laboratories, and active research
              initiatives. We encourage our students to
              pursue creativity, critical thinking, and
              lifelong learning.

            </p>

          </div>

          <!-- Signature -->

          <div class="hod-signature">

            <h5>
              Prof. Dr. Humaira Afzal
            </h5>

            <span>
              Chairman,
              Department of Computer Science
            </span>

          </div>

        </div>

      </div>

    </div>

  </section>
  <!-- /HOD'S MESSAGE -->


  <!-- ============================================================
       OUR PROGRAMS SECTION
       ============================================================ -->
  <section id="programs-section">
    <div class="container">

      <h2 class="section-title center-line text-center">Our Programs</h2>
      <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
          <p class="text-center text-muted mb-5">
            Degree programs approved by HEC and aligned with IEEE &amp; ACM curriculum guidelines,
            designed to prepare students for careers in technology, research, and academia.
          </p>
        </div>
      </div>

      <div class="section-group mb-5">
        <h3 class="section-title">BS Programs</h3>
        <p class="text-muted mb-4">
          Undergraduate computing programs focused on software development, AI, data science,
          and core computer science foundations.
        </p>
        <div class="row g-4">
          <div class="col-lg-4 col-md-6">
            <div class="program-card">
              <div class="prog-icon">
                <i class="bi bi-laptop-fill"></i>
              </div>
              <h4>BS (CS)</h4>
              <p class="prog-full">Bachelor of Science in Computer Science</p>
              <p class="prog-desc">
                A rigorous four-year undergraduate program covering programming, algorithms,
                databases, networking, AI, and software engineering fundamentals.
              </p>
              <a href="http://cs.bzu.edu.pk/bscs.php" class="btn btn-prog">Learn More</a>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="program-card">
              <div class="prog-icon">
                <i class="bi bi-laptop-fill"></i>
              </div>
              <h4>BS (DS)</h4>
              <p class="prog-full">Bachelor of Science in Data Science</p>
              <p class="prog-desc">
                A rigorous four-year undergraduate program covering programming, algorithms,
                databases, networking, AI, and software engineering fundamentals.
              </p>
              <a href="http://cs.bzu.edu.pk/bscs.php" class="btn btn-prog">Learn More</a>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="program-card">
              <div class="prog-icon">
                <i class="bi bi-laptop-fill"></i>
              </div>
              <h4>BS (AI)</h4>
              <p class="prog-full">Bachelor of Science in Artificial Intelligence</p>
              <p class="prog-desc">
                A rigorous four-year undergraduate program covering programming, algorithms,
                databases, networking, AI, and software engineering fundamentals.
              </p>
              <a href="http://cs.bzu.edu.pk/bscs.php" class="btn btn-prog">Learn More</a>
            </div>
          </div>
        </div>
      </div>

      <div class="section-group mb-5">
        <h3 class="section-title">ADS Programs</h3>
        <p class="text-muted mb-4">
          Associate degree pathways designed for foundational computing education and practical
          technical skills.
        </p>
        <div class="row g-4">
          <div class="col-lg-4 col-md-6">
            <div class="program-card">
              <div class="prog-icon">
                <i class="bi bi-laptop-fill"></i>
              </div>
              <h4>ADS (CS)</h4>
              <p class="prog-full">ADS in Computer Science</p>
              <p class="prog-desc">
                A foundational program that introduces computing concepts, programming,
                systems, and practical IT skills.
              </p>
              <a href="http://cs.bzu.edu.pk/bscs.php" class="btn btn-prog">Learn More</a>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="program-card">
              <div class="prog-icon">
                <i class="bi bi-laptop-fill"></i>
              </div>
              <h4>ADS (DS)</h4>
              <p class="prog-full">ADS of Science in Data Science</p>
              <p class="prog-desc">
                Practical training in data analytics, statistics, and computing tools for
                modern data environments.
              </p>
              <a href="http://cs.bzu.edu.pk/bscs.php" class="btn btn-prog">Learn More</a>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="program-card">
              <div class="prog-icon">
                <i class="bi bi-laptop-fill"></i>
              </div>
              <h4>ADS (AI)</h4>
              <p class="prog-full">ADS in Artificial Intelligence</p>
              <p class="prog-desc">
                Foundational AI coursework designed to develop practical skills in machine
                learning, intelligent systems, and applied computing.
              </p>
              <a href="http://cs.bzu.edu.pk/bscs.php" class="btn btn-prog">Learn More</a>
            </div>
          </div>
        </div>
      </div>

      <div class="section-group mb-5">
        <h3 class="section-title">MS Programs</h3>
        <p class="text-muted mb-4">
          Advanced graduate programs emphasizing research, specialization, and modern
          computing technologies.
        </p>
        <div class="row g-4">
          <div class="col-lg-4 col-md-6">
            <div class="program-card">
              <div class="prog-icon">
                <i class="bi bi-journal-code"></i>
              </div>
              <h4>MS (CS)</h4>
              <p class="prog-full">Master of Science in Computer Science</p>
              <p class="prog-desc">
                An advanced program enabling students to specialize in AI, software engineering,
                data science, networks, and emerging computing technologies.
              </p>
              <a href="http://cs.bzu.edu.pk/mscs.php" class="btn btn-prog">Learn More</a>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="program-card">
              <div class="prog-icon">
                <i class="bi bi-bar-chart-fill"></i>
              </div>
              <h4>MS (DS)</h4>
              <p class="prog-full">Master of Science in Data Science <span class="badge bg-success">New</span></p>
              <p class="prog-desc">
                A specialized graduate program focusing on big data analytics, machine learning,
                statistical modelling, and data-driven decision making.
              </p>
              <a href="http://cs.bzu.edu.pk/msds.php" class="btn btn-prog">Learn More</a>
            </div>
          </div>
        </div>
      </div>

      <div class="section-group mb-5">
        <h3 class="section-title">PhD Programs</h3>
        <p class="text-muted mb-4">
          Doctoral research programs focused on innovation, advanced research, and academic
          excellence in computer science.
        </p>
        <div class="row g-4">
          <div class="col-lg-4 col-md-6">
            <div class="program-card">
              <div class="prog-icon">
                <i class="bi bi-award-fill"></i>
              </div>
              <h4>PhD (CS)</h4>
              <p class="prog-full">Doctor of Philosophy in Computer Science</p>
              <p class="prog-desc">
                A research-intensive doctoral program for those aspiring to contribute
                to cutting-edge innovations and build a career in research or academia.
              </p>
              <a href="http://cs.bzu.edu.pk/phdcs.php" class="btn btn-prog">Learn More</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Important Links band under programs -->
      <div class="row g-3 mt-5">
        <div class="col-12">
          <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="http://cs.bzu.edu.pk/schemeofstudies.php"
              class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-file-earmark-text me-1"></i>Scheme of Studies
            </a>
            <a href="http://cs.bzu.edu.pk/lastmerits.php"
              class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-graph-up me-1"></i>Last Merits (2023)
            </a>
            <a href="http://cs.bzu.edu.pk/meritcalc.php"
              class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-calculator me-1"></i>Merit Calculator
            </a>
            <a href="http://cs.bzu.edu.pk/acadcalendar.php"
              class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-calendar3 me-1"></i>Academic Calendar
            </a>
            <a href="http://cs.bzu.edu.pk/scholarships.php"
              class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-cash-coin me-1"></i>Scholarships
            </a>
          </div>
        </div>
      </div>

    </div><!-- /container -->
  </section>
  <!-- /PROGRAMS SECTION -->


  <!-- ============================================================
       FACULTY HIGHLIGHTS SECTION
       ============================================================ -->

  <!-- /FACULTY SECTION -->

  <section class="fs-faculty-section" id="faculty" aria-labelledby="faculty-heading">
    <div class="container">

      <!-- Section Header -->
      <div class="fs-section-header">
        <div class="fs-section-header-inner">
          <span class="fs-section-eyebrow">Meet the Team</span>
          <h2 class="section-title center-line text-center" id="faculty-heading">Department Faculty</h2>
          
        </div>
      </div>

      <!-- ── FILTER TABS ──────────────────────────────────────── -->
      <div class="fs-filter-bar" role="tablist" aria-label="Filter faculty by rank">
        <button class="fs-filter-btn active" data-filter="all" role="tab" aria-selected="true">
          All <span class="fs-filter-count" id="count-all"></span>
        </button>
        <button class="fs-filter-btn" data-filter="professor" role="tab" aria-selected="false">
          Professors <span class="fs-filter-count" id="count-professor"></span>
        </button>
        <button class="fs-filter-btn" data-filter="associate" role="tab" aria-selected="false">
          Associate Professors <span class="fs-filter-count" id="count-associate"></span>
        </button>
        <button class="fs-filter-btn" data-filter="assistant" role="tab" aria-selected="false">
          Assistant Professors <span class="fs-filter-count" id="count-assistant"></span>
        </button>
        <button class="fs-filter-btn" data-filter="lecturer" role="tab" aria-selected="false">
          Lecturers <span class="fs-filter-count" id="count-lecturer"></span>
        </button>
      </div>

      <!-- ── FACULTY GRID ─────────────────────────────────────── -->
      <div class="fs-faculty-grid" id="facultyGrid">


        <!-- ────────────────────────────────────────────────────
             PROFESSORS
             ──────────────────────────────────────────────────── -->

        <!-- 1. Dr. Minhaj Ahmad Khan -->
        <article class="fs-card" data-rank="professor" data-aos="fade-up">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=1"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Dr. Minhaj Ahmad Khan">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">MK</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-professor">Professor</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=1" target="_blank">
                Dr. Minhaj Ahmad Khan
              </a>
            </h3>
            <p class="fs-card-designation">Professor &amp; Chairman</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                Ph.D. (UVSQ, France)
              </li>
              <li class="fs-meta-supervisor">
                <i class="bi bi-patch-check-fill" aria-hidden="true"></i>
                HEC Approved Supervisor
              </li>
              <li class="fs-meta-ext">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                Ext: 2017
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=1"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php?facid=1"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- 2. Dr. Humaira Afzal -->
        <article class="fs-card" data-rank="professor" data-aos="fade-up" data-aos-delay="60">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=6"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Dr. Humaira Afzal">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">HA</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-professor">Professor</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=6" target="_blank">
                Dr. Humaira Afzal
              </a>
            </h3>
            <p class="fs-card-designation">Professor</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                Ph.D. (UK)
              </li>
              <li class="fs-meta-supervisor">
                <i class="bi bi-patch-check-fill" aria-hidden="true"></i>
                HEC Approved Supervisor
              </li>
              <li class="fs-meta-email">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <a href="mailto:humairaafzal@bzu.edu.pk">humairaafzal@bzu.edu.pk</a>
              </li>
              <li class="fs-meta-ext">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                Ext: 2021
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=6"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php?facid=6"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- ────────────────────────────────────────────────────
             ASSOCIATE PROFESSORS
             ──────────────────────────────────────────────────── -->

        <!-- 3. Dr. Shahid Fareed -->
        <article class="fs-card" data-rank="associate" data-aos="fade-up" data-aos-delay="0">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=5"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Dr. Shahid Fareed">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">SF</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-associate">Associate Professor</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=5" target="_blank">
                Dr. Shahid Fareed
              </a>
            </h3>
            <p class="fs-card-designation">Associate Professor</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                Ph.D. (Malaysia)
              </li>
              <li class="fs-meta-email">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <a href="mailto:shahidfareed@bzu.edu.pk">shahidfareed@bzu.edu.pk</a>
              </li>
              <li class="fs-meta-ext">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                Ext: 2020
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=5"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php?facid=5"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- 4. Dr. Aamir Raza -->
        <article class="fs-card" data-rank="associate" data-aos="fade-up" data-aos-delay="60">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=4"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Dr. Aamir Raza">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">AR</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-associate">Associate Professor</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=4" target="_blank">
                Dr. Aamir Raza
              </a>
            </h3>
            <p class="fs-card-designation">Associate Professor</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                Ph.D. (China)
              </li>
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                M.Sc. CS — Pakistan &amp; Sweden
              </li>
              <li class="fs-meta-email">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <a href="mailto:aamir@bzu.edu.pk">aamir@bzu.edu.pk</a>
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=4"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php?facid=4"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- 5. Dr. Khawaja Tehseen Ahmad -->
        <article class="fs-card" data-rank="associate" data-aos="fade-up" data-aos-delay="120">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=8"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Dr. Khawaja Tehseen Ahmad">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">KT</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-associate">Associate Professor</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=8" target="_blank">
                Dr. Khawaja Tehseen Ahmad
              </a>
            </h3>
            <p class="fs-card-designation">Associate Professor</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                Ph.D. (Pakistan)
              </li>
              <li class="fs-meta-email">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <a href="mailto:tehseen@bzu.edu.pk">tehseen@bzu.edu.pk</a>
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=8"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php?facid=8"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- ────────────────────────────────────────────────────
             ASSISTANT PROFESSORS
             ──────────────────────────────────────────────────── -->

        <!-- 6. Dr. Qaisar Rasool Azeemi -->
        <article class="fs-card" data-rank="assistant" data-aos="fade-up" data-aos-delay="0">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=2"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Dr. Qaisar Rasool Azeemi">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">QR</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-assistant">Assistant Professor</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=2" target="_blank">
                Dr. Qaisar Rasool Azeemi
              </a>
            </h3>
            <p class="fs-card-designation">Assistant Professor</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                Ph.D. (China)
              </li>
              <li class="fs-meta-email">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <a href="mailto:qrasool@bzu.edu.pk">qrasool@bzu.edu.pk</a>
              </li>
              <li class="fs-meta-ext">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                Ext: 2008
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=2"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php?facid=2"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- 7. Dr. Israr Hanif -->
        <article class="fs-card" data-rank="assistant" data-aos="fade-up" data-aos-delay="60">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=3"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Dr. Israr Hanif">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">IH</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-assistant">Assistant Professor</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=3" target="_blank">
                Dr. Israr Hanif
              </a>
            </h3>
            <p class="fs-card-designation">Assistant Professor</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                Ph.D. (Pakistan)
              </li>
              <li class="fs-meta-email">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <a href="mailto:aoaisrar@bzu.edu.pk">aoaisrar@bzu.edu.pk</a>
              </li>
              <li class="fs-meta-ext">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                Ext: 2016
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=3"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php?facid=3"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- 8. Dr. Sajid Iqbal -->
        <article class="fs-card" data-rank="assistant" data-aos="fade-up" data-aos-delay="120">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=7"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Dr. Sajid Iqbal">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">SI</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-assistant">Assistant Professor</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=7" target="_blank">
                Dr. Sajid Iqbal
              </a>
            </h3>
            <p class="fs-card-designation">Assistant Professor</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                Ph.D. (Computer Science)
              </li>
              <li class="fs-meta-email">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <a href="mailto:sajidiqbal.pk@gmail.com">sajidiqbal.pk@gmail.com</a>
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=7"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php?facid=7"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- 9. Dr. Nabeel Asghar -->
        <article class="fs-card" data-rank="assistant" data-aos="fade-up" data-aos-delay="180">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=9"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Dr. Nabeel Asghar">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">NA</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-assistant">Assistant Professor</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=9" target="_blank">
                Dr. Nabeel Asghar
              </a>
            </h3>
            <p class="fs-card-designation">Assistant Professor</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                Ph.D. (UK)
              </li>
              <li class="fs-meta-email">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <a href="mailto:nabeel.asghar@bzu.edu.pk">nabeel.asghar@bzu.edu.pk</a>
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=9"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php?facid=9"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- 10. Malik Ghulam Hussain -->
        <article class="fs-card" data-rank="assistant" data-aos="fade-up" data-aos-delay="240">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=11"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Malik Ghulam Hussain">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">MG</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-assistant">Assistant Professor</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=11" target="_blank">
                Malik Ghulam Hussain
              </a>
            </h3>
            <p class="fs-card-designation">Assistant Professor</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                MS (CASE)
              </li>
              <li class="fs-meta-qual fs-meta-phd-progress">
                <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                Ph.D. In Progress
              </li>
              <li class="fs-meta-email">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <a href="mailto:mgh@bzu.edu.pk">mgh@bzu.edu.pk</a>
              </li>
              <li class="fs-meta-ext">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                Ext: 2019
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=11"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php?facid=11"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- 11. Dr. M. Asif Raza -->
        <article class="fs-card" data-rank="assistant" data-aos="fade-up" data-aos-delay="300">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=12"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Dr. M. Asif Raza">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">AS</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-assistant">Assistant Professor</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=12" target="_blank">
                Dr. M. Asif Raza
              </a>
            </h3>
            <p class="fs-card-designation">Assistant Professor</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                Ph.D. (South Korea)
              </li>
              <li class="fs-meta-email">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <a href="mailto:asif79@bzu.edu.pk">asif79@bzu.edu.pk</a>
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=12"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php?facid=12"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- ────────────────────────────────────────────────────
             LECTURERS
             ──────────────────────────────────────────────────── -->

        <!-- 12. Mr. Muhammad Imran -->
        <article class="fs-card" data-rank="lecturer" data-aos="fade-up" data-aos-delay="0">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=13"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Mr. Muhammad Imran">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">MI</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-lecturer">Lecturer</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=13" target="_blank">
                Mr. Muhammad Imran
              </a>
            </h3>
            <p class="fs-card-designation">Lecturer</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                MS (Computer Science)
              </li>
              <li class="fs-meta-qual fs-meta-phd-progress">
                <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                Ph.D. In Progress
              </li>
              <li class="fs-meta-email">
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                <a href="mailto:m.imran@bzu.edu.pk">m.imran@bzu.edu.pk</a>
              </li>
              <li class="fs-meta-ext">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                Ext: 2014
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php?facid=13"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php?facid=13"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- 13. Hafiz M. Zaheer ud Din Babar -->
        <article class="fs-card fs-card-leave" data-rank="lecturer" data-aos="fade-up" data-aos-delay="60">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Hafiz M. Zaheer ud Din Babar">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">HZ</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-lecturer">Lecturer</div>
            <div class="fs-leave-badge">On Study Leave</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php" target="_blank">
                Hafiz M. Zaheer ud Din Babar
              </a>
            </h3>
            <p class="fs-card-designation">Lecturer</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-award-fill" aria-hidden="true"></i>
                MS (Computer Science)
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- 14. Mr. Pervaiz Iqbal Khan -->
        <article class="fs-card fs-card-leave" data-rank="lecturer" data-aos="fade-up" data-aos-delay="120">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Mr. Pervaiz Iqbal Khan">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">PK</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-lecturer">Lecturer</div>
            <div class="fs-leave-badge">On Study Leave</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php" target="_blank">
                Mr. Pervaiz Iqbal Khan
              </a>
            </h3>
            <p class="fs-card-designation">Lecturer</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Details not available
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

        <!-- 15. Mr. Abdul Mannan -->
        <article class="fs-card fs-card-leave" data-rank="lecturer" data-aos="fade-up" data-aos-delay="180">
          <a href="http://cs.bzu.edu.pk/getmemberprofile.php"
            class="fs-card-img-link" target="_blank" aria-label="View profile of Mr. Abdul Mannan">
            <div class="fs-card-img-wrap">
              <div class="fs-card-avatar" aria-hidden="true">
                <span class="fs-avatar-initials">AM</span>
              </div>
              <div class="fs-card-img-overlay" aria-hidden="true">
                <span class="fs-overlay-cta">View Profile</span>
              </div>
            </div>
          </a>
          <div class="fs-card-body">
            <div class="fs-card-rank-badge fs-rank-lecturer">Lecturer</div>
            <div class="fs-leave-badge">On Study Leave</div>
            <h3 class="fs-card-name">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php" target="_blank">
                Mr. Abdul Mannan
              </a>
            </h3>
            <p class="fs-card-designation">Lecturer</p>
            <ul class="fs-card-meta">
              <li class="fs-meta-qual">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Details not available
              </li>
            </ul>
            <div class="fs-card-actions">
              <a href="http://cs.bzu.edu.pk/getmemberprofile.php"
                class="fs-btn fs-btn-primary" target="_blank">
                <i class="bi bi-person-lines-fill"></i> Profile
              </a>
              <a href="http://cs.bzu.edu.pk/getpublications.php"
                class="fs-btn fs-btn-secondary" target="_blank">
                <i class="bi bi-journal-text"></i> Papers
              </a>
            </div>
          </div>
        </article>

      </div><!-- /fs-faculty-grid -->

      <!-- No results state -->
      <div class="fs-no-results" id="noResults" hidden aria-live="polite">
        <i class="bi bi-search"></i>
        <p>No faculty found for this filter.</p>
      </div>

      <!-- HEC note -->
      <div class="fs-hec-note" role="note">
        <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
        <span>
          Faculty marked as <strong>HEC Approved Supervisor</strong> are certified by the
          Higher Education Commission of Pakistan to supervise MS- and PhD-level research.
          For complete PhD faculty details visit
          <a href="http://cs.bzu.edu.pk/faculty.php" target="_blank">cs.bzu.edu.pk/faculty.php</a>.
        </span>
      </div>

    </div><!-- /container -->
  </section>

  <!-- ============================================================
       RESEARCH & FEATURES SECTION
       ============================================================ -->
  <section id="research-section">
    <div class="container">

      <h2 class="section-title center-line text-center">Research &amp; Facilities</h2>
      <p class="text-center text-muted mb-5" style="max-width:620px;margin:0 auto;">
        Our faculty is actively engaged in research activities. The department is home to
        state-of-the-art computing infrastructure to support learning and innovation.
      </p>

      <div class="row g-4">

        <!-- Card: Research Publications -->
        <div class="col-lg-4 col-md-6">
          <div class="research-card">
            <div class="res-icon"><i class="bi bi-file-earmark-text-fill"></i></div>
            <h5>Research Publications</h5>
            <p>
              Our faculty is actively publishing in top-tier international journals and
              conferences. Browse the latest research contributions by our dedicated
              faculty members across diverse CS domains.
            </p>
            <a href="http://cs.bzu.edu.pk/getresearch.php" class="res-link">
              View Publications &rarr;
            </a>
          </div>
        </div>

        <!-- Card: Computer Labs -->
        <div class="col-lg-4 col-md-6">
          <div class="research-card">
            <div class="res-icon"><i class="bi bi-pc-display-horizontal"></i></div>
            <h5>Computer Labs</h5>
            <p>
              The department houses over <strong>10 teaching laboratories</strong> and
              interactive multimedia classrooms equipped with latest hardware and
              accompanying technologies — a class of their own.
            </p>
            <a href="http://cs.bzu.edu.pk/labs.php" class="res-link">
              Explore Labs &rarr;
            </a>
          </div>
        </div>

        <!-- Card: Scholarships -->
        <div class="col-lg-4 col-md-6">
          <div class="research-card">
            <div class="res-icon"><i class="bi bi-cash-coin"></i></div>
            <h5>Scholarships for Students</h5>
            <p>
              Financial support opportunities are available including PEEF,
              PM Fee Reimbursement, Position Holders' Awards, Kinship Fee
              Concession, and many more merit and need-based awards.
            </p>
            <a href="http://cs.bzu.edu.pk/scholarships.php" class="res-link">
              View Scholarships &rarr;
            </a>
          </div>
        </div>

        <!-- Card: PhD Scholars -->
        <div class="col-lg-4 col-md-6">
          <div class="research-card">
            <div class="res-icon"><i class="bi bi-mortarboard-fill"></i></div>
            <h5>PhD Scholars</h5>
            <p>
              Our PhD program hosts passionate scholars conducting research under
              the supervision of HEC-approved faculty. Their work spans AI,
              data mining, cybersecurity, and intelligent systems.
            </p>
            <a href="http://cs.bzu.edu.pk/phdstudents.php/" class="res-link">
              Meet PhD Scholars &rarr;
            </a>
          </div>
        </div>

        <!-- Card: CRDC -->
        <div class="col-lg-4 col-md-6">
          <div class="research-card">
            <div class="res-icon"><i class="bi bi-building"></i></div>
            <h5>Computing Research &amp; Dev. Center</h5>
            <p>
              The CRDC serves as a hub for applied computing research, industry
              collaboration, and technology development. It bridges the gap between
              academia and real-world technological challenges.
            </p>
            <a href="http://cs.bzu.edu.pk/crdc.bzu.edu.pk" class="res-link">
              Visit CRDC &rarr;
            </a>
          </div>
        </div>

        <!-- Card: Digital Library -->
        <div class="col-lg-4 col-md-6">
          <div class="research-card">
            <div class="res-icon"><i class="bi bi-book-fill"></i></div>
            <h5>Digital Library</h5>
            <p>
              Students have access to a rich digital library with e-books,
              research journals, and online databases to support their
              academic work, thesis research, and self-directed learning.
            </p>
            <a href="http://cs.bzu.edu.pk/digitallib.php" class="res-link">
              Access Library &rarr;
            </a>
          </div>
        </div>

      </div><!-- /row -->
    </div><!-- /container -->
  </section>
  <!-- /RESEARCH SECTION -->


  <!-- ============================================================
       QUICK INFO SECTION (dark band)
       ============================================================ -->
  <section id="quick-info-section">
    <div class="container">

      <div class="row">
        <div class="col-12 mb-4">
          <h2 class="section-title">Quickly Find What You Are Looking For</h2>
        </div>
      </div>

      <div class="row">

        <div class="col-md-4">
          <a href="http://cs.bzu.edu.pk/acadcalendar.php" class="quick-info-link">
            <i class="bi bi-calendar3"></i> Academic Calendar
          </a>
          <a href="http://cs.bzu.edu.pk/administration.php" class="quick-info-link">
            <i class="bi bi-building"></i> Administration Office
          </a>
          <a href="http://cs.bzu.edu.pk/dsaoffice.php" class="quick-info-link">
            <i class="bi bi-person-check"></i> Student Affairs Office
          </a>
          <a href="http://cs.bzu.edu.pk/timetables.php" class="quick-info-link">
            <i class="bi bi-clock"></i> Class Schedules
          </a>
        </div>

        <div class="col-md-4">
          <a href="http://cs.bzu.edu.pk/datesheets.php" class="quick-info-link">
            <i class="bi bi-calendar-event"></i> Exam Schedules
          </a>
          <a href="http://cs.bzu.edu.pk/gallery.php" class="quick-info-link">
            <i class="bi bi-images"></i> Campus Life at a Glance
          </a>
          <a href="http://cs.bzu.edu.pk/admissions.php" class="quick-info-link">
            <i class="bi bi-door-open"></i> Admissions @ BZU
          </a>
          <a href="http://cs.bzu.edu.pk/gallery.php" class="quick-info-link">
            <i class="bi bi-stars"></i> ZACS Activities
          </a>
        </div>

        <div class="col-md-4">
          <a href="http://cs.bzu.edu.pk/alumni.php" class="quick-info-link">
            <i class="bi bi-people"></i> Alumni Events
          </a>
          <a href="http://cs.bzu.edu.pk/studentportal.php" class="quick-info-link">
            <i class="bi bi-info-circle"></i> Parent Information
          </a>
          <a href="http://cs.bzu.edu.pk/schemeofstudies.php" class="quick-info-link">
            <i class="bi bi-file-earmark-ruled"></i> Scheme of Studies
          </a>
          <a href="http://cs.bzu.edu.pk/complaintform.php" class="quick-info-link">
            <i class="bi bi-chat-left-text"></i> Contact the Chairman
          </a>
        </div>

      </div><!-- /row -->
    </div><!-- /container -->
  </section>
  <!-- /QUICK INFO SECTION -->


  <!-- ============================================================
       IMPORTANT LINKS SECTION
       ============================================================ -->
  <section id="important-links">
    <div class="container">

      <h2 class="section-title">Important Links</h2>

      <div class="row g-3">

        <div class="col-lg-3 col-md-4 col-sm-6">
          <a href="http://cs.bzu.edu.pk/programs.php" class="imp-link-card text-decoration-none">
            <div class="il-icon"><i class="bi bi-collection-fill"></i></div>
            <div class="il-text">
              <span class="il-title">Programs Offered</span>
              <span class="il-desc">All degree programs</span>
            </div>
          </a>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
          <a href="http://cs.bzu.edu.pk/lastmerits.php" class="imp-link-card text-decoration-none">
            <div class="il-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="il-text">
              <span class="il-title">Last Merits (2023)</span>
              <span class="il-desc">Previous admission cuts</span>
            </div>
          </a>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
          <a href="http://cs.bzu.edu.pk/meritcalc.php" class="imp-link-card text-decoration-none">
            <div class="il-icon"><i class="bi bi-calculator-fill"></i></div>
            <div class="il-text">
              <span class="il-title">Merit Calculator</span>
              <span class="il-desc">Calculate your percentage</span>
            </div>
          </a>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
          <a href="http://cs.bzu.edu.pk/schemeofstudies.php" class="imp-link-card text-decoration-none">
            <div class="il-icon"><i class="bi bi-layout-text-window-reverse"></i></div>
            <div class="il-text">
              <span class="il-title">Schemes of Study</span>
              <span class="il-desc">Course outlines per program</span>
            </div>
          </a>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
          <a href="http://cs.bzu.edu.pk/acadcalendar.php" class="imp-link-card text-decoration-none">
            <div class="il-icon"><i class="bi bi-calendar2-week-fill"></i></div>
            <div class="il-text">
              <span class="il-title">BZU Academic Calendar</span>
              <span class="il-desc">Session schedule 2024</span>
            </div>
          </a>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
          <a href="http://cs.bzu.edu.pk/admissions.php" class="imp-link-card text-decoration-none">
            <div class="il-icon"><i class="bi bi-pen-fill"></i></div>
            <div class="il-text">
              <span class="il-title">Admissions</span>
              <span class="il-desc">Application &amp; eligibility</span>
            </div>
          </a>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
          <a href="http://cs-lms.bzu.edu.pk/" class="imp-link-card text-decoration-none">
            <div class="il-icon"><i class="bi bi-browser-chrome"></i></div>
            <div class="il-text">
              <span class="il-title">LMS @ CS</span>
              <span class="il-desc">Learning management system</span>
            </div>
          </a>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
          <a href="http://cs.bzu.edu.pk/getresearch.php" class="imp-link-card text-decoration-none">
            <div class="il-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
            <div class="il-text">
              <span class="il-title">Research Publications</span>
              <span class="il-desc">Faculty research output</span>
            </div>
          </a>
        </div>

      </div><!-- /row -->
    </div><!-- /container -->
  </section>
  <!-- /IMPORTANT LINKS -->


  <!-- ============================================================
       CONTACT / MAP SECTION
       ============================================================ -->
  <section id="contact-section">
    <div class="container">

      <div class="row">

        <!-- Left: Contact Info + Newsletter -->
        <div class="col-lg-5 mb-5 mb-lg-0">
          <h2 class="section-title">Find Us</h2>

          <ul class="contact-info-list">

            <li>
              <i class="bi bi-geo-alt-fill"></i>
              <div>
                <span class="ci-label">Address</span>
                Department of Computer Science<br />
                Bahauddin Zakariya University<br />
                Multan, Punjab, Pakistan
              </div>
            </li>

            <li>
              <i class="bi bi-telephone-fill"></i>
              <div>
                <span class="ci-label">Phone</span>
                (+92) 61 9210134
              </div>
            </li>

            <li>
              <i class="bi bi-envelope-fill"></i>
              <div>
                <span class="ci-label">Email</span>
                cs@bzu.edu.pk
              </div>
            </li>

            <li>
              <i class="bi bi-globe2"></i>
              <div>
                <span class="ci-label">Website</span>
                <a href="http://cs.bzu.edu.pk" target="_blank">cs.bzu.edu.pk</a>
              </div>
            </li>

          </ul>

          <hr class="divider" style="margin:28px 0;" />

          <h6 style="font-family:var(--font-heading);color:var(--primary);font-size:.95rem;margin-bottom:10px;">
            Stay Up to Date — Subscribe to Newsletter
          </h6>
          <form class="newsletter-form" onsubmit="return false;">
            <div class="input-group">
              <input type="email" class="form-control" placeholder="Your email address" />
              <button class="btn btn-subscribe" type="submit">Sign Up</button>
            </div>
          </form>

        </div>

        <!-- Right: Google Map embed -->
        <div class="col-lg-7">
          <div class="map-embed" style="height:380px;">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3472.7649028017793!2d71.46944!3d30.15779!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3926c2dd53da7e6d%3A0x7bb12d70fdb3e8c1!2sBahauddin%20Zakariya%20University!5e0!3m2!1sen!2spk!4v1700000000000"
              width="100%" height="380"
              style="border:0;display:block;"
              allowfullscreen=""
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              title="BZU Multan Location Map">
            </iframe>
          </div>
          <p class="mt-2 text-end" style="font-size:13px;">
            <a href="https://cs.bzu.edu.pk/contactus.php" target="_blank">
              <i class="bi bi-map me-1"></i> Find Us with Google Maps &rarr;
            </a>
          </p>
        </div>

      </div><!-- /row -->
    </div><!-- /container -->
  </section>
  <!-- /CONTACT SECTION -->


  <!-- ============================================================
       FOOTER
       ============================================================ -->
  <?php include './components/footer.php'; ?>

  <!-- /FOOTER -->


  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Minor JS: Active nav link on scroll / smooth behaviour -->
  <!-- <script>
    // Mark active nav item based on current page
    document.querySelectorAll('#main-navbar .nav-link').forEach(link => {
      if (link.getAttribute('href') === window.location.pathname.split('/').pop()) {
        link.closest('.nav-item').classList.add('active');
      }
    });

    // Close mobile menu on link click
    document.querySelectorAll('#navbarMain .dropdown-item, #navbarMain .nav-link:not(.dropdown-toggle)')
      .forEach(item => {
        item.addEventListener('click', () => {
          const collapse = document.getElementById('navbarMain');
          if (collapse.classList.contains('show')) {
            new bootstrap.Collapse(collapse).hide();
          }
        });
      });
  </script> -->

  <script src="assets/js/navbar.js"></script>
  <script src="assets/js/faculty-section.js"></script>


</body>

</html>