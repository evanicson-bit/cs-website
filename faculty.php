<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Faculty - Department of Computer Science, Bahauddin Zakariya University Multan" />
  <title>Faculty – Department of Computer Science | BZU Multan</title>

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- Main CSS (shared) -->
  <link rel="stylesheet" href="assets/css/main.css" />
  <link rel="stylesheet" href="assets/css/global.css" />
    <link rel="stylesheet" href="assets/css/faculty-section.css" />

  <link rel="stylesheet" href="assets/css/navbar.css" />
  <link rel="stylesheet" href="assets/css/footer.css" />

</head>
<body>

 

  <!-- MAIN NAVBAR -->
     <?php include './components/navbar.php'; ?>

  <!-- /NAVBAR PLACEHOLDER -->



  <!-- ============================================================
       FACULTY PAGE HERO BANNER
       ============================================================ -->
  <!-- <div class="fac-page-banner">
    <div class="container">
      <div class="fac-banner-inner">
        <h1 class="fac-banner-title">Department Faculty</h1>
        <p class="fac-banner-sub">
          Meet the dedicated academics and researchers of the Department of Computer Science,
          Bahauddin Zakariya University, Multan.
        </p>
      </div>
    </div> 
  </div> -->
  <!-- /FACULTY PAGE HERO -->


  <!-- ============================================================
       FACULTY FILTER BAR
       ============================================================ -->
  <!-- <div class="fac-filter-bar">
    <div class="container">
      <div class="fac-filter-inner">
        <span class="fac-filter-label">Filter by:</span>
        <div class="fac-filter-btns">
          <button class="fac-filter-btn active" data-filter="all">All Faculty</button>
          <button class="fac-filter-btn" data-filter="professor">Professors</button>
          <button class="fac-filter-btn" data-filter="associate">Associate Professors</button>
          <button class="fac-filter-btn" data-filter="assistant">Assistant Professors</button>
          <button class="fac-filter-btn" data-filter="lecturer">Lecturers</button>
        </div>
      </div>
    </div>
  </div> -->
  <!-- /FILTER BAR -->


  <!-- ============================================================
       MAIN FACULTY SECTION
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
       FOOTER PLACEHOLDER
       ============================================================ -->
      <?php include './components/footer.php'; ?>

  <!-- /FOOTER PLACEHOLDER -->


  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Main JS -->
 <script src="assets/js/navbar.js"></script>
  <script src="assets/js/faculty-section.js"></script>
  
</body>
</html>
