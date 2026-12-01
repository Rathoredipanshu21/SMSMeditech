<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMSMeditech | A Unit of Saraswati Medical Services</title>

  <!-- Google Fonts (Poppins & Inter) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- AOS (Animate On Scroll) CSS -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    :root {
      --sms-navy: #00205b;
      --sms-navy-dark: #00143b;
      --sms-green: #00a870;
      --sms-green-hover: #008f5f;
      --sms-dark: #111827;
      --sms-gray: #4b5563;
      --sms-light: #f8fafc;
      --sms-border: #e2e8f0;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html, body {
      max-width: 100%;
      overflow-x: hidden;
      font-family: 'Inter', sans-serif;
      color: var(--sms-dark);
      background-color: #ffffff;
    }

    .sms-page-container {
      width: 100%;
      max-width: 1320px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* =========================================================
       HERO CAROUSEL SECTION (80vh)
       ========================================================= */
    .sms-hero-section {
      position: relative;
      width: 100%;
      height: 80vh;
      min-height: 500px;
      max-height: 780px;
      overflow: hidden;
      background-color: var(--sms-navy-dark);
    }

    .sms-hero-slides {
      position: relative;
      width: 100%;
      height: 100%;
    }

    .sms-hero-slide {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.9s ease-in-out, visibility 0.9s ease-in-out;
      z-index: 1;
    }

    .sms-hero-slide.active {
      opacity: 1;
      visibility: visible;
      z-index: 2;
    }

    .sms-hero-bg {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      transform: scale(1.04);
      transition: transform 6s ease-out;
    }

    .sms-hero-slide.active .sms-hero-bg {
      transform: scale(1);
    }

    /* Deep Navy & Emerald Gradient Overlay for Crisp Readability */
    .sms-hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(
        95deg,
        rgba(0, 20, 59, 0.92) 0%,
        rgba(0, 32, 91, 0.78) 52%,
        rgba(0, 32, 91, 0.42) 100%
      );
      z-index: 2;
    }

    .sms-hero-content-wrap {
      position: relative;
      z-index: 3;
      height: 100%;
      display: flex;
      align-items: center;
    }

    .sms-hero-content {
      max-width: 720px;
      color: #ffffff;
    }

    .sms-hero-tag {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(0, 168, 112, 0.16);
      border-left: 3px solid var(--sms-green);
      color: #6ee7b7;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      padding: 6px 14px;
      border-radius: 2px;
      margin-bottom: 18px;
    }

    .sms-hero-title {
      font-family: 'Poppins', sans-serif;
      font-size: clamp(28px, 4.2vw, 48px);
      font-weight: 700;
      line-height: 1.18;
      margin-bottom: 16px;
      color: #ffffff;
    }

    .sms-hero-title span {
      color: var(--sms-green);
    }

    .sms-hero-desc {
      font-size: clamp(15px, 1.3vw, 17px);
      line-height: 1.65;
      color: #e2e8f0;
      margin-bottom: 28px;
      max-width: 620px;
    }

    .sms-hero-actions {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 14px;
    }

    .sms-btn-primary {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      background-color: var(--sms-green);
      color: #ffffff;
      font-family: 'Poppins', sans-serif;
      font-size: 14.5px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      padding: 13px 26px;
      border-radius: 3px;
      text-decoration: none;
      transition: background-color 0.25s ease, transform 0.2s ease;
    }

    .sms-btn-primary:hover {
      background-color: var(--sms-green-hover);
      transform: translateY(-2px);
    }

    .sms-btn-outline {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      background-color: rgba(255, 255, 255, 0.08);
      border: 1.5px solid #ffffff;
      color: #ffffff;
      font-family: 'Poppins', sans-serif;
      font-size: 14.5px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      padding: 11.5px 24px;
      border-radius: 3px;
      text-decoration: none;
      transition: all 0.25s ease;
    }

    .sms-btn-outline:hover {
      background-color: #ffffff;
      color: var(--sms-navy);
    }

    /* Carousel Navigation Arrows */
    .sms-carousel-arrow {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      z-index: 4;
      width: 44px;
      height: 44px;
      background: rgba(0, 32, 91, 0.72);
      border: 1px solid rgba(255, 255, 255, 0.28);
      color: #ffffff;
      border-radius: 3px;
      font-size: 16px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.25s ease;
    }

    .sms-carousel-arrow:hover {
      background: var(--sms-green);
      border-color: var(--sms-green);
    }

    .sms-carousel-prev {
      left: 18px;
    }

    .sms-carousel-next {
      right: 18px;
    }

    /* Carousel Bottom Indicators & Service Strip */
    .sms-carousel-controls {
      position: absolute;
      bottom: 24px;
      left: 0;
      width: 100%;
      z-index: 4;
    }

    .sms-controls-inner {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .sms-carousel-dots {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .sms-dot {
      width: 32px;
      height: 4px;
      background: rgba(255, 255, 255, 0.35);
      border: none;
      border-radius: 2px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .sms-dot.active {
      width: 48px;
      background: var(--sms-green);
    }

    .sms-slide-counter {
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      font-weight: 600;
      color: #cbd5e1;
      letter-spacing: 1px;
    }

    .sms-slide-counter span {
      color: var(--sms-green);
      font-size: 16px;
    }

    /* =========================================================
       HOME-ABOUT SECTION (DOTTED GRID BACKGROUND & COLLAGE)
       ========================================================= */
    .sms-home-about {
      position: relative;
      padding: 90px 0;
      background-color: #f9fbfd;
      /* Dotted Row & Column Matrix Background Design */
      background-image: radial-gradient(#cbd5e1 1.45px, transparent 1.45px);
      background-size: 24px 24px;
      border-top: 1px solid var(--sms-border);
      border-bottom: 1px solid var(--sms-border);
      overflow: hidden;
    }

    /* Decorative Subtle Corner Accent */
    .sms-home-about::before {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 320px;
      height: 320px;
      background: radial-gradient(circle, rgba(0, 168, 112, 0.08) 0%, transparent 70%);
      pointer-events: none;
    }

    .sms-about-grid {
      display: grid;
      grid-template-columns: 1fr 1.08fr;
      gap: 54px;
      align-items: center;
    }

    /* Left Column: Collage Album Design */
    .sms-collage-wrapper {
      position: relative;
      width: 100%;
      padding-bottom: 45px;
      padding-right: 30px;
    }

    /* Decorative Dotted Accent Frame behind Collage */
    .sms-collage-dots-box {
      position: absolute;
      top: -18px;
      left: -18px;
      width: 160px;
      height: 160px;
      background-image: radial-gradient(var(--sms-green) 2px, transparent 2px);
      background-size: 14px 14px;
      z-index: 1;
      opacity: 0.7;
    }

    .sms-collage-main {
      position: relative;
      z-index: 2;
      width: 86%;
      border-radius: 3px;
      overflow: hidden;
      border: 5px solid #ffffff;
      box-shadow: 0 14px 35px rgba(0, 32, 91, 0.14);
      background: #ffffff;
    }

    .sms-collage-main img {
      width: 100%;
      height: 390px;
      object-fit: cover;
      display: block;
    }

    .sms-collage-secondary {
      position: absolute;
      bottom: 0;
      right: 0;
      z-index: 3;
      width: 56%;
      border-radius: 3px;
      overflow: hidden;
      border: 5px solid #ffffff;
      box-shadow: 0 14px 32px rgba(0, 32, 91, 0.18);
      background: #ffffff;
    }

    .sms-collage-secondary img {
      width: 100%;
      height: 235px;
      object-fit: cover;
      display: block;
    }

    /* Floating Trust Badge on Collage */
    .sms-collage-badge {
      position: absolute;
      bottom: 28px;
      left: 16px;
      z-index: 4;
      background-color: var(--sms-navy);
      color: #ffffff;
      padding: 14px 18px;
      border-radius: 3px;
      border-left: 4px solid var(--sms-green);
      box-shadow: 0 10px 25px rgba(0, 32, 91, 0.25);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .sms-collage-badge i {
      font-size: 26px;
      color: var(--sms-green);
    }

    .sms-collage-badge-text strong {
      display: block;
      font-family: 'Poppins', sans-serif;
      font-size: 16px;
      font-weight: 700;
      line-height: 1.2;
    }

    .sms-collage-badge-text span {
      font-size: 12px;
      color: #cbd5e1;
    }

    /* Right Column: Business Information */
    .sms-about-content {
      position: relative;
      z-index: 2;
    }

    .sms-section-kicker {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1.1px;
      color: var(--sms-green);
      margin-bottom: 10px;
    }

    .sms-about-heading {
      font-family: 'Poppins', sans-serif;
      font-size: clamp(26px, 3vw, 38px);
      font-weight: 700;
      color: var(--sms-navy);
      line-height: 1.22;
      margin-bottom: 6px;
    }

    .sms-about-unit {
      display: inline-block;
      font-family: 'Poppins', sans-serif;
      font-size: 14px;
      font-weight: 600;
      color: var(--sms-green);
      background: rgba(0, 168, 112, 0.1);
      border: 1px solid rgba(0, 168, 112, 0.3);
      padding: 4px 12px;
      border-radius: 2px;
      margin-bottom: 20px;
    }

    .sms-about-lead {
      font-size: 16px;
      font-weight: 500;
      color: var(--sms-dark);
      line-height: 1.7;
      margin-bottom: 14px;
    }

    .sms-about-text {
      font-size: 15px;
      color: var(--sms-gray);
      line-height: 1.75;
      margin-bottom: 26px;
    }

    /* Feature Grid inside Home-About */
    .sms-about-features {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 16px;
      margin-bottom: 30px;
    }

    .sms-feature-box {
      background: #ffffff;
      border: 1px solid var(--sms-border);
      border-left: 3px solid var(--sms-green);
      padding: 15px 16px;
      border-radius: 3px;
      display: flex;
      align-items: flex-start;
      gap: 12px;
      box-shadow: 0 4px 12px rgba(0, 32, 91, 0.04);
      transition: transform 0.25s ease, border-color 0.25s ease;
    }

    .sms-feature-box:hover {
      transform: translateY(-2px);
      border-left-color: var(--sms-navy);
    }

    .sms-feature-icon {
      width: 38px;
      height: 38px;
      background: rgba(0, 32, 91, 0.07);
      color: var(--sms-navy);
      border-radius: 3px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0;
    }

    .sms-feature-box h4 {
      font-family: 'Poppins', sans-serif;
      font-size: 14.5px;
      font-weight: 600;
      color: var(--sms-navy);
      margin-bottom: 3px;
    }

    .sms-feature-box p {
      font-size: 12.5px;
      color: var(--sms-gray);
      line-height: 1.45;
    }

    .sms-about-footer {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 22px;
    }

    .sms-call-box {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
    }

    .sms-call-icon {
      width: 46px;
      height: 46px;
      background: var(--sms-navy);
      color: #ffffff;
      border-radius: 3px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
    }

    .sms-call-text span {
      display: block;
      font-size: 12px;
      color: var(--sms-gray);
    }

    .sms-call-text strong {
      font-family: 'Poppins', sans-serif;
      font-size: 16px;
      color: var(--sms-navy);
    }

    /* =========================================================
       RESPONSIVE BREAKPOINTS
       ========================================================= */
    @media (max-width: 991px) {
      .sms-hero-section {
        height: 80vh;
        min-height: 460px;
      }

      .sms-carousel-arrow {
        width: 38px;
        height: 38px;
        font-size: 14px;
      }

      .sms-about-grid {
        grid-template-columns: 1fr;
        gap: 44px;
      }

      .sms-collage-wrapper {
        max-width: 580px;
        margin: 0 auto;
      }
    }

    @media (max-width: 640px) {
      .sms-hero-section {
        height: 80vh;
        min-height: 440px;
      }

      .sms-hero-overlay {
        background: linear-gradient(
          180deg,
          rgba(0, 20, 59, 0.86) 0%,
          rgba(0, 32, 91, 0.88) 100%
        );
      }

      .sms-carousel-arrow {
        display: none;
      }

      .sms-hero-actions {
        flex-direction: column;
        align-items: stretch;
      }

      .sms-btn-primary,
      .sms-btn-outline {
        justify-content: center;
      }

      .sms-home-about {
        padding: 60px 0;
      }

      .sms-collage-wrapper {
        padding-bottom: 35px;
        padding-right: 16px;
      }

      .sms-collage-main {
        width: 90%;
      }

      .sms-collage-main img {
        height: 290px;
      }

      .sms-collage-secondary {
        width: 58%;
      }

      .sms-collage-secondary img {
        height: 170px;
      }

      .sms-collage-badge {
        padding: 10px 12px;
        bottom: 18px;
        left: 8px;
      }

      .sms-collage-badge i {
        font-size: 20px;
      }

      .sms-collage-badge-text strong {
        font-size: 13.5px;
      }

      .sms-about-features {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>


  <!-- =========================================================
       HERO SECTION (80vh AUTO-CHANGING CAROUSEL)
       ========================================================= -->
  <section class="sms-hero-section" aria-label="Featured Medical Equipment Services">
    <div class="sms-hero-slides" id="smsHeroSlides">

      <!-- Slide 1 -->
      <div class="sms-hero-slide active">
        <img src="Assets/hero1.png" alt="Hospital ICU & Critical Care Equipment Supply" class="sms-hero-bg">
        <div class="sms-hero-overlay"></div>
        <div class="sms-page-container sms-hero-content-wrap">
          <div class="sms-hero-content">
            <div class="sms-hero-tag">
              <i class="fa-solid fa-hospital"></i>
              <span>Hospital &amp; Clinical Equipment Supplier</span>
            </div>
            <h1 class="sms-hero-title">
              Advanced <span>Medical &amp; ICU Equipment</span> For Modern Healthcare
            </h1>
            <p class="sms-hero-desc">
              SMSMeditech supplies certified patient monitors, ventilators, infusion pumps, and critical care machinery directly to hospitals, nursing homes, and clinics across Bihar.
            </p>
            <div class="sms-hero-actions">
              <a href="products.php" class="sms-btn-primary">
                <i class="fa-solid fa-stethoscope"></i>
                <span>Explore Products</span>
              </a>
              <a href="enquiry.php" class="sms-btn-outline">
                <i class="fa-solid fa-file-signature"></i>
                <span>Request Bulk Quote</span>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="sms-hero-slide">
        <img src="Assets/hero2.png" alt="Diagnostic & Laboratory Machinery Supply" class="sms-hero-bg">
        <div class="sms-hero-overlay"></div>
        <div class="sms-page-container sms-hero-content-wrap">
          <div class="sms-hero-content">
            <div class="sms-hero-tag">
              <i class="fa-solid fa-microscope"></i>
              <span>Diagnostic &amp; Pathology Solutions</span>
            </div>
            <h2 class="sms-hero-title">
              Precision <span>Diagnostic &amp; Lab Instruments</span> Built For Accuracy
            </h2>
            <p class="sms-hero-desc">
              Equip your diagnostic center with high-precision hematology analyzers, ECG machines, ultrasound systems, and laboratory apparatus backed by prompt installation support.
            </p>
            <div class="sms-hero-actions">
              <a href="products.php" class="sms-btn-primary">
                <i class="fa-solid fa-kit-medical"></i>
                <span>View Catalog</span>
              </a>
              <a href="contact.php" class="sms-btn-outline">
                <i class="fa-solid fa-headset"></i>
                <span>Talk To Specialist</span>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 3 -->
      <div class="sms-hero-slide">
        <img src="Assets/hero3.png" alt="Surgical Instruments & Hospital Furniture" class="sms-hero-bg">
        <div class="sms-hero-overlay"></div>
        <div class="sms-page-container sms-hero-content-wrap">
          <div class="sms-hero-content">
            <div class="sms-hero-tag">
              <i class="fa-solid fa-bed-pulse"></i>
              <span>OT Setup &amp; Hospital Infrastructure</span>
            </div>
            <h2 class="sms-hero-title">
              Complete <span>Operation Theatre &amp; Ward</span> Equipment Supply
            </h2>
            <p class="sms-hero-desc">
              From hydraulic OT tables, shadowless LED surgical lights, and autoclaves to motorized ICU beds and oxygen concentrators—trusted turnkey supply for medical institutions.
            </p>
            <div class="sms-hero-actions">
              <a href="enquiry.php" class="sms-btn-primary">
                <i class="fa-solid fa-truck-medical"></i>
                <span>Order Hospital Supply</span>
              </a>
              <a href="gallery.php" class="sms-btn-outline">
                <i class="fa-solid fa-images"></i>
                <span>View Installations</span>
              </a>
            </div>
          </div>
        </div>
      </div>

    </div>

    <button type="button" class="sms-carousel-arrow sms-carousel-prev" id="smsHeroPrev" aria-label="Previous Slide">
      <!-- <i class="fa-solid fa-chevron-left"></i> -->
    </button>
    <button type="button" class="sms-carousel-arrow sms-carousel-next" id="smsHeroNext" aria-label="Next Slide">
      <i class="fa-solid fa-chevron-right"></i>
    </button>

    <!-- Bottom Progress Dots & Slide Counter -->
    <div class="sms-carousel-controls">
      <div class="sms-page-container sms-controls-inner">
        <div class="sms-carousel-dots" id="smsHeroDots">
          <button type="button" class="sms-dot active" data-slide="0" aria-label="Slide 1"></button>
          <button type="button" class="sms-dot" data-slide="1" aria-label="Slide 2"></button>
          <button type="button" class="sms-dot" data-slide="2" aria-label="Slide 3"></button>
        </div>
        <div class="sms-slide-counter">
          <span id="smsCurrentSlideNum">01</span> / 03
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       HOME-ABOUT SECTION (DOTTED GRID + COLLAGE ALBUM)
       ========================================================= -->
  <section class="sms-home-about" id="about-us">
    <div class="sms-page-container">
      <div class="sms-about-grid">

        <!-- Left Side: Collage Album Design -->
        <div class="sms-collage-wrapper" data-aos="fade-right" data-aos-duration="850">
          <div class="sms-collage-dots-box"></div>

          <!-- Primary Collage Photo -->
          <div class="sms-collage-main">
            <img src="Assets/home-about1.png" alt="SMSMeditech Medical Equipment Showroom & Supply">
          </div>

          <!-- Overlapping Secondary Collage Photo -->
          <div class="sms-collage-secondary" data-aos="fade-up" data-aos-delay="200" data-aos-duration="850">
            <img src="Assets/home-about2.png" alt="Hospital Equipment Setup by Saraswati Medical Services">
          </div>

          <!-- Floating Trust Card -->
          <div class="sms-collage-badge" data-aos="zoom-in" data-aos-delay="300">
            <i class="fa-solid fa-shield-heart"></i>
            <div class="sms-collage-badge-text">
              <strong>Trusted Supplier</strong>
              <span>Barauni, Begusarai &amp; Beyond</span>
            </div>
          </div>
        </div>

        <!-- Right Side: About SMSMeditech -->
        <div class="sms-about-content" data-aos="fade-left" data-aos-duration="850">
          <div class="sms-section-kicker">
            <i class="fa-solid fa-notes-medical"></i>
            <span>About Our Company</span>
          </div>

          <h2 class="sms-about-heading">SMSMeditech</h2>
          <div class="sms-about-unit">A unit of Saraswati Medical Services</div>

          <p class="sms-about-lead">
            Dedicated to strengthening healthcare infrastructure with reliable, certified, and technologically advanced medical equipment.
          </p>

          <p class="sms-about-text">
            Based in <strong>Barauni, Begusarai</strong>, <strong>SMSMeditech</strong> (A unit of Saraswati Medical Services) is a premier supplier of hospital machinery, surgical instruments, diagnostic devices, and critical care solutions. We partner with hospitals, nursing homes, pathology labs, and medical practitioners to deliver quality-tested equipment, transparent pricing, and dependable after-sales technical assistance.
          </p>

          <!-- Key Highlights -->
          <div class="sms-about-features">
            <div class="sms-feature-box" data-aos="fade-up" data-aos-delay="100">
              <div class="sms-feature-icon">
                <i class="fa-solid fa-certificate"></i>
              </div>
              <div>
                <h4>Certified Equipment</h4>
                <p>ISO &amp; CE compliant devices from trusted medical brands.</p>
              </div>
            </div>

            <div class="sms-feature-box" data-aos="fade-up" data-aos-delay="180">
              <div class="sms-feature-icon">
                <i class="fa-solid fa-truck-fast"></i>
              </div>
              <div>
                <h4>Prompt Hospital Delivery</h4>
                <p>Timely dispatch &amp; safe logistics for bulk and urgent orders.</p>
              </div>
            </div>

            <div class="sms-feature-box" data-aos="fade-up" data-aos-delay="260">
              <div class="sms-feature-icon">
                <i class="fa-solid fa-screwdriver-wrench"></i>
              </div>
              <div>
                <h4>Installation &amp; Support</h4>
                <p>On-site setup, calibration guidance, and service assistance.</p>
              </div>
            </div>

            <div class="sms-feature-box" data-aos="fade-up" data-aos-delay="340">
              <div class="sms-feature-icon">
                <i class="fa-solid fa-hand-holding-medical"></i>
              </div>
              <div>
                <h4>Complete Hospital Range</h4>
                <p>ICU, OT, diagnostic, physiotherapy, and ward essentials.</p>
              </div>
            </div>
          </div>

          <!-- CTA & Direct Phone -->
          <div class="sms-about-footer">
            <a href="about.php" class="sms-btn-primary">
              <span>Read More About Us</span>
              <i class="fa-solid fa-arrow-right"></i>
            </a>

            <a href="tel:+917890211151" class="sms-call-box">
              <div class="sms-call-icon">
                <i class="fa-solid fa-phone-volume"></i>
              </div>
              <div class="sms-call-text">
                <span>For Equipment Enquiry</span>
                <strong>+91 7890211151</strong>
              </div>
            </a>
          </div>

        </div>

      </div>
    </div>
  </section>

  <!-- AOS Animation Script -->
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      once: true,
      offset: 60
    });

    // Hero Auto-Carousel Logic (5-second interval)
    document.addEventListener('DOMContentLoaded', function () {
      const slides = document.querySelectorAll('.sms-hero-slide');
      const dots = document.querySelectorAll('.sms-dot');
      const prevBtn = document.getElementById('smsHeroPrev');
      const nextBtn = document.getElementById('smsHeroNext');
      const counterEl = document.getElementById('smsCurrentSlideNum');
      let currentIndex = 0;
      let autoSlideInterval;

      function showSlide(index) {
        if (index >= slides.length) currentIndex = 0;
        else if (index < 0) currentIndex = slides.length - 1;
        else currentIndex = index;

        slides.forEach((slide, i) => {
          slide.classList.toggle('active', i === currentIndex);
        });

        dots.forEach((dot, i) => {
          dot.classList.toggle('active', i === currentIndex);
        });

        counterEl.textContent = String(currentIndex + 1).padStart(2, '0');
      }

      function nextSlide() {
        showSlide(currentIndex + 1);
      }

      function prevSlide() {
        showSlide(currentIndex - 1);
      }

      function startAutoPlay() {
        autoSlideInterval = setInterval(nextSlide, 5000);
      }

      function resetAutoPlay() {
        clearInterval(autoSlideInterval);
        startAutoPlay();
      }

      nextBtn.addEventListener('click', () => {
        nextSlide();
        resetAutoPlay();
      });

      prevBtn.addEventListener('click', () => {
        prevSlide();
        resetAutoPlay();
      });

      dots.forEach((dot) => {
        dot.addEventListener('click', function () {
          const slideIndex = parseInt(this.getAttribute('data-slide'), 10);
          showSlide(slideIndex);
          resetAutoPlay();
        });
      });

      startAutoPlay();
    });
  </script>
</body>
</html>