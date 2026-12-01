<!-- =========================================================
     SMSMeditech - Home Products, Benefits, Stats, Why Choose Us & Testimonials
     ========================================================= -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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

  .sms-prod-page-wrap {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
    font-family: 'Inter', sans-serif;
    color: var(--sms-dark);
  }

  .sms-prod-page-wrap * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  .sms-hp-container {
    width: 100%;
    max-width: 1320px;
    margin: 0 auto;
    padding: 0 20px;
  }

  /* Reusable Dotted Matrix Background Class */
  .sms-dotted-bg {
    background-color: #f9fbfd;
    background-image: radial-gradient(#cbd5e1 1.45px, transparent 1.45px);
    background-size: 24px 24px;
  }

  /* Section Header Styling */
  .sms-sec-header {
    text-align: center;
    max-width: 740px;
    margin: 0 auto 48px auto;
  }

  .sms-sec-kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.1px;
    color: var(--sms-green);
    background: rgba(0, 168, 112, 0.1);
    border: 1px solid rgba(0, 168, 112, 0.3);
    padding: 4px 12px;
    border-radius: 2px;
    margin-bottom: 12px;
  }

  .sms-sec-title {
    font-family: 'Poppins', sans-serif;
    font-size: clamp(26px, 3vw, 38px);
    font-weight: 700;
    color: var(--sms-navy);
    line-height: 1.22;
    margin-bottom: 12px;
  }

  .sms-sec-title span {
    color: var(--sms-green);
  }

  .sms-sec-subtitle {
    font-size: 15.5px;
    color: var(--sms-gray);
    line-height: 1.65;
  }

  /* =========================================================
     1. FEATURED MEDICAL PRODUCTS CATALOG SECTION
     ========================================================= */
  .sms-products-section {
    padding: 85px 0;
    border-top: 1px solid var(--sms-border);
    border-bottom: 1px solid var(--sms-border);
  }

  /* Category Filter Tabs */
  .sms-filter-bar {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 40px;
  }

  .sms-filter-btn {
    background: #ffffff;
    border: 1px solid var(--sms-border);
    color: var(--sms-navy);
    font-family: 'Poppins', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    padding: 9px 18px;
    border-radius: 3px;
    cursor: pointer;
    transition: all 0.25s ease;
  }

  .sms-filter-btn:hover,
  .sms-filter-btn.active {
    background: var(--sms-navy);
    color: #ffffff;
    border-color: var(--sms-navy);
  }

  /* Product Grid (3 Columns Desktop, 2 Tablet, 1 Mobile) */
  .sms-products-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
  }

  .sms-product-card {
    background: #ffffff;
    border: 1px solid var(--sms-border);
    border-radius: 3px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 6px 20px rgba(0, 32, 91, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
  }

  .sms-product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 30px rgba(0, 32, 91, 0.12);
    border-color: var(--sms-green);
  }

  .sms-prod-img-box {
    position: relative;
    width: 100%;
    height: 255px;
    background-color: #f1f5f9;
    overflow: hidden;
    border-bottom: 2px solid var(--sms-green);
  }

  .sms-prod-img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.5s ease;
  }

  .sms-product-card:hover .sms-prod-img-box img {
    transform: scale(1.05);
  }

  .sms-prod-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: var(--sms-navy);
    color: #ffffff;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 4px 10px;
    border-radius: 2px;
    border-left: 3px solid var(--sms-green);
  }

  .sms-prod-body {
    padding: 22px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
  }

  .sms-prod-cat {
    font-size: 12px;
    font-weight: 600;
    color: var(--sms-green);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
  }

  .sms-prod-title {
    font-family: 'Poppins', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: var(--sms-navy);
    line-height: 1.3;
    margin-bottom: 10px;
  }

  .sms-prod-desc {
    font-size: 13.8px;
    color: var(--sms-gray);
    line-height: 1.6;
    margin-bottom: 16px;
  }

  .sms-prod-specs {
    list-style: none;
    margin-bottom: 18px;
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .sms-prod-specs li {
    font-size: 12.8px;
    color: var(--sms-dark);
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .sms-prod-specs li i {
    color: var(--sms-green);
    font-size: 12px;
  }

  .sms-prod-footer {
    margin-top: auto;
    padding-top: 15px;
    border-top: 1px dashed var(--sms-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
  }

  .sms-price-block span {
    display: block;
    font-size: 11px;
    font-weight: 600;
    color: var(--sms-gray);
    text-transform: uppercase;
  }

  .sms-price-block strong {
    font-family: 'Poppins', sans-serif;
    font-size: 17px;
    font-weight: 700;
    color: var(--sms-navy);
  }

  .sms-prod-enquire-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background-color: var(--sms-green);
    color: #ffffff;
    font-family: 'Poppins', sans-serif;
    font-size: 12.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 10px 16px;
    border-radius: 3px;
    text-decoration: none;
    transition: background-color 0.25s ease;
  }

  .sms-prod-enquire-btn:hover {
    background-color: var(--sms-navy);
  }

  .sms-view-all-wrap {
    text-align: center;
    margin-top: 45px;
  }

  .sms-btn-navy {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background-color: var(--sms-navy);
    color: #ffffff;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    padding: 14px 30px;
    border-radius: 3px;
    text-decoration: none;
    border-bottom: 3px solid var(--sms-green);
    transition: all 0.25s ease;
  }

  .sms-btn-navy:hover {
    background-color: var(--sms-green);
    border-bottom-color: var(--sms-navy);
  }

  /* =========================================================
     2. IMPACT NUMBERS / CLIENT & HOSPITAL COUNTER STRIP
     ========================================================= */
  .sms-stats-strip {
    background-color: var(--sms-navy);
    padding: 60px 0;
    position: relative;
    border-bottom: 3px solid var(--sms-green);
  }

  .sms-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
  }

  .sms-stat-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-left: 3px solid var(--sms-green);
    padding: 24px 20px;
    border-radius: 3px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform 0.25s ease, background 0.25s ease;
  }

  .sms-stat-card:hover {
    transform: translateY(-3px);
    background: rgba(255, 255, 255, 0.09);
  }

  .sms-stat-icon {
    width: 52px;
    height: 52px;
    background: rgba(0, 168, 112, 0.16);
    border: 1px solid rgba(0, 168, 112, 0.45);
    color: var(--sms-green);
    border-radius: 3px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
  }

  .sms-stat-info h3 {
    font-family: 'Poppins', sans-serif;
    font-size: 28px;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.1;
    margin-bottom: 4px;
  }

  .sms-stat-info p {
    font-size: 13px;
    font-weight: 500;
    color: #cbd5e1;
  }

  /* =========================================================
     3. PRODUCT BENEFITS & CLINICAL ADVANTAGES SECTION
     ========================================================= */
  .sms-benefits-section {
    padding: 85px 0;
    background-color: #ffffff;
    border-bottom: 1px solid var(--sms-border);
  }

  .sms-benefits-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 26px;
  }

  .sms-benefit-card {
    background: #f9fbfd;
    border: 1px solid var(--sms-border);
    border-top: 3px solid var(--sms-navy);
    padding: 28px 24px;
    border-radius: 3px;
    transition: all 0.25s ease;
  }

  .sms-benefit-card:hover {
    background: #ffffff;
    border-top-color: var(--sms-green);
    box-shadow: 0 12px 26px rgba(0, 32, 91, 0.08);
  }

  .sms-benefit-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
  }

  .sms-benefit-icon {
    width: 48px;
    height: 48px;
    background: var(--sms-navy);
    color: #ffffff;
    border-radius: 3px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
  }

  .sms-benefit-card:hover .sms-benefit-icon {
    background: var(--sms-green);
  }

  .sms-benefit-num {
    font-family: 'Poppins', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #cbd5e1;
  }

  .sms-benefit-card h3 {
    font-family: 'Poppins', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: var(--sms-navy);
    margin-bottom: 10px;
  }

  .sms-benefit-card p {
    font-size: 14px;
    color: var(--sms-gray);
    line-height: 1.65;
  }

  /* =========================================================
     4. WHY CHOOSE SMSMEDITECH SECTION (DOTTED BACKGROUND)
     ========================================================= */
  .sms-why-section {
    padding: 85px 0;
    border-bottom: 1px solid var(--sms-border);
  }

  .sms-why-layout {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 48px;
    align-items: center;
  }

  .sms-why-left-box {
    background: var(--sms-navy);
    color: #ffffff;
    padding: 40px 34px;
    border-radius: 3px;
    border-bottom: 4px solid var(--sms-green);
    box-shadow: 0 15px 35px rgba(0, 32, 91, 0.16);
  }

  .sms-why-left-box .sms-sec-kicker {
    background: rgba(0, 168, 112, 0.18);
    color: #6ee7b7;
  }

  .sms-why-left-box h2 {
    font-family: 'Poppins', sans-serif;
    font-size: clamp(24px, 2.6vw, 32px);
    font-weight: 700;
    line-height: 1.25;
    margin-bottom: 14px;
  }

  .sms-why-left-box p {
    font-size: 14.5px;
    color: #cbd5e1;
    line-height: 1.7;
    margin-bottom: 24px;
  }

  .sms-why-checklist {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 28px;
  }

  .sms-why-checklist li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    font-weight: 500;
    color: #f8fafc;
  }

  .sms-why-checklist li i {
    color: var(--sms-green);
    font-size: 15px;
  }

  .sms-why-cards {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
  }

  .sms-why-item {
    background: #ffffff;
    border: 1px solid var(--sms-border);
    border-left: 3px solid var(--sms-green);
    padding: 22px 20px;
    border-radius: 3px;
    box-shadow: 0 6px 18px rgba(0, 32, 91, 0.05);
  }

  .sms-why-item i {
    font-size: 24px;
    color: var(--sms-green);
    margin-bottom: 12px;
    display: inline-block;
  }

  .sms-why-item h4 {
    font-family: 'Poppins', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: var(--sms-navy);
    margin-bottom: 6px;
  }

  .sms-why-item p {
    font-size: 13.5px;
    color: var(--sms-gray);
    line-height: 1.55;
  }

  /* =========================================================
     5. CLIENT & HOSPITAL TESTIMONIALS SECTION
     ========================================================= */
  .sms-testimonials-section {
    padding: 85px 0;
    background-color: #ffffff;
  }

  .sms-testimonials-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 26px;
  }

  .sms-testi-card {
    background: #f9fbfd;
    border: 1px solid var(--sms-border);
    border-radius: 3px;
    padding: 28px 24px;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .sms-testi-quote {
    position: absolute;
    top: 20px;
    right: 22px;
    font-size: 28px;
    color: rgba(0, 168, 112, 0.22);
  }

  .sms-testi-stars {
    color: #f59e0b;
    font-size: 13px;
    margin-bottom: 14px;
    display: flex;
    gap: 3px;
  }

  .sms-testi-text {
    font-size: 14px;
    color: var(--sms-dark);
    line-height: 1.7;
    margin-bottom: 20px;
  }

  .sms-testi-author {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-top: 15px;
    border-top: 1px solid var(--sms-border);
  }

  .sms-testi-avatar {
    width: 44px;
    height: 44px;
    background: var(--sms-navy);
    color: #ffffff;
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 15px;
    border-radius: 3px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 2px solid var(--sms-green);
    flex-shrink: 0;
  }

  .sms-testi-author h4 {
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--sms-navy);
    line-height: 1.2;
  }

  .sms-testi-author span {
    font-size: 12px;
    color: var(--sms-green);
    font-weight: 600;
  }

  /* =========================================================
     RESPONSIVE BREAKPOINTS
     ========================================================= */
  @media (max-width: 1024px) {
    .sms-products-grid,
    .sms-benefits-grid,
    .sms-testimonials-grid {
      grid-template-columns: repeat(2, 1fr);
    }

    .sms-stats-grid {
      grid-template-columns: repeat(2, 1fr);
    }

    .sms-why-layout {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 640px) {
    .sms-products-section,
    .sms-benefits-section,
    .sms-why-section,
    .sms-testimonials-section {
      padding: 60px 0;
    }

    .sms-products-grid,
    .sms-stats-grid,
    .sms-benefits-grid,
    .sms-why-cards,
    .sms-testimonials-grid {
      grid-template-columns: 1fr;
    }

    .sms-prod-img-box {
      height: 230px;
    }

    .sms-why-left-box {
      padding: 28px 22px;
    }
  }
</style>

<div class="sms-prod-page-wrap">

  <!-- =========================================================
       1. MEDICAL EQUIPMENT PRODUCTS SHOWCASE (DOTTED BACKGROUND)
       ========================================================= -->
  <section class="sms-products-section sms-dotted-bg" id="products">
    <div class="sms-hp-container">

      <div class="sms-sec-header" data-aos="fade-up">
        <div class="sms-sec-kicker">
          <i class="fa-solid fa-kit-medical"></i>
          <span>Our Medical Equipment Range</span>
        </div>
        <h2 class="sms-sec-title">Hospital &amp; Surgical <span>Equipment Catalog</span></h2>
        <p class="sms-sec-subtitle">
          Direct supply of hospital-grade OT tables, shadowless LED surgical lights, suction apparatus, dental units, and stainless steel ward furniture from <strong>SMSMeditech</strong> (A unit of Saraswati Medical Services).
        </p>
      </div>

      <!-- Interactive Category Filter Tabs -->
      <div class="sms-filter-bar" data-aos="fade-up" data-aos-delay="100">
        <button type="button" class="sms-filter-btn active" data-filter="all">All Equipments</button>
        <button type="button" class="sms-filter-btn" data-filter="ot">OT Tables &amp; Lights</button>
        <button type="button" class="sms-filter-btn" data-filter="clinical">Clinical &amp; Dental</button>
        <button type="button" class="sms-filter-btn" data-filter="furniture">Hospital Furniture</button>
      </div>

      <!-- Product Cards Grid (All 10 Uploaded Equipment Images) -->
      <div class="sms-products-grid" id="smsProductGrid">

        <!-- Product 1: Electric Surgical Suction Apparatus -->
        <article class="sms-product-card" data-category="clinical" data-aos="fade-up" data-aos-delay="50">
          <div class="sms-prod-img-box">
            <span class="sms-prod-badge">Best Seller</span>
            <img src="Assets/p1.jpeg" alt="Electric Surgical Suction Apparatus">
          </div>
          <div class="sms-prod-body">
            <span class="sms-prod-cat">ICU &amp; OT Suction Unit</span>
            <h3 class="sms-prod-title">Double Jar Electric Suction Apparatus</h3>
            <p class="sms-prod-desc">
              Heavy-duty mobile suction machine with dual polycarbonate jars, precision vacuum gauge, and overflow safety valve for continuous surgical aspiration.
            </p>
            <ul class="sms-prod-specs">
              <li><i class="fa-solid fa-circle-check"></i> Dual 1.5L–2L Graduated Collection Jars</li>
              <li><i class="fa-solid fa-circle-check"></i> Oil-Free Piston Pump &amp; Analog Gauge</li>
            </ul>
            <div class="sms-prod-footer">
              <div class="sms-price-block">
                <span>Expected Price</span>
                <strong>₹14,500 – ₹18,500</strong>
              </div>
              <a href="enquiry.php?product=Double+Jar+Electric+Suction+Apparatus" class="sms-prod-enquire-btn">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Enquire</span>
              </a>
            </div>
          </div>
        </article>

        <!-- Product 2: Hydraulic Operating Table (Black Mattress) -->
        <article class="sms-product-card" data-category="ot" data-aos="fade-up" data-aos-delay="120">
          <div class="sms-prod-img-box">
            <span class="sms-prod-badge">OT Essential</span>
            <img src="Assets/p2.jpeg" alt="Hydraulic Surgical Operating Table">
          </div>
          <div class="sms-prod-body">
            <span class="sms-prod-cat">Operation Theatre Table</span>
            <h3 class="sms-prod-title">Multi-Position Hydraulic OT Table</h3>
            <p class="sms-prod-desc">
              Stainless steel base hydraulic operating table with 5-section radio-translucent top, lithotomy crutches, arm boards, and foot-pedal elevation.
            </p>
            <ul class="sms-prod-specs">
              <li><i class="fa-solid fa-circle-check"></i> 304-Grade Stainless Steel Base &amp; Column</li>
              <li><i class="fa-solid fa-circle-check"></i> Trendelenburg, Lateral &amp; Kidney Bridge</li>
            </ul>
            <div class="sms-prod-footer">
              <div class="sms-price-block">
                <span>Expected Price</span>
                <strong>₹68,000 – ₹85,000</strong>
              </div>
              <a href="enquiry.php?product=Multi-Position+Hydraulic+OT+Table" class="sms-prod-enquire-btn">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Enquire</span>
              </a>
            </div>
          </div>
        </article>

        <!-- Product 3: Orthopedic Hydraulic OT Table with Ortho Attachment -->
        <article class="sms-product-card" data-category="ot" data-aos="fade-up" data-aos-delay="190">
          <div class="sms-prod-img-box">
            <span class="sms-prod-badge">Ortho Ready</span>
            <img src="Assets/p3.jpeg" alt="Hydraulic OT Table with Orthopedic Traction Attachment">
          </div>
          <div class="sms-prod-body">
            <span class="sms-prod-cat">Orthopedic &amp; General Surgery</span>
            <h3 class="sms-prod-title">Hydraulic OT Table with Ortho Attachment</h3>
            <p class="sms-prod-desc">
              C-Arm compatible surgical table equipped with detachable stainless steel orthopedic traction frame, pelvic support, and molded blue cushions.
            </p>
            <ul class="sms-prod-specs">
              <li><i class="fa-solid fa-circle-check"></i> Full C-Arm Imaging Compatibility</li>
              <li><i class="fa-solid fa-circle-check"></i> Detachable Traction Stirrups &amp; Supports</li>
            </ul>
            <div class="sms-prod-footer">
              <div class="sms-price-block">
                <span>Expected Price</span>
                <strong>₹1,15,000 – ₹1,45,000</strong>
              </div>
              <a href="enquiry.php?product=Hydraulic+OT+Table+with+Ortho+Attachment" class="sms-prod-enquire-btn">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Enquire</span>
              </a>
            </div>
          </div>
        </article>

        <!-- Product 4: Complete Dental Chair Unit -->
        <article class="sms-product-card" data-category="clinical" data-aos="fade-up" data-aos-delay="50">
          <div class="sms-prod-img-box">
            <span class="sms-prod-badge">Clinical Unit</span>
            <img src="Assets/p4.jpeg" alt="Electrically Operated Dental Chair Unit">
          </div>
          <div class="sms-prod-body">
            <span class="sms-prod-cat">Dental Equipment</span>
            <h3 class="sms-prod-title">Multifunction Electric Dental Chair Unit</h3>
            <p class="sms-prod-desc">
              Ergonomic motorized dental chair featuring overhead LED sensor light, glass spittoon, 3-way syringe, foot controller, and LCD monitor mount.
            </p>
            <ul class="sms-prod-specs">
              <li><i class="fa-solid fa-circle-check"></i> Noiseless DC Motor &amp; Seamless Upholstery</li>
              <li><i class="fa-solid fa-circle-check"></i> Built-in X-Ray Viewer &amp; Suction System</li>
            </ul>
            <div class="sms-prod-footer">
              <div class="sms-price-block">
                <span>Expected Price</span>
                <strong>₹95,000 – ₹1,30,000</strong>
              </div>
              <a href="enquiry.php?product=Multifunction+Electric+Dental+Chair+Unit" class="sms-prod-enquire-btn">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Enquire</span>
              </a>
            </div>
          </div>
        </article>

        <!-- Product 5: Hospital Ward Bedside Locker & Trolley Range -->
        <article class="sms-product-card" data-category="furniture" data-aos="fade-up" data-aos-delay="120">
          <div class="sms-prod-img-box">
            <span class="sms-prod-badge">Bulk Supply</span>
            <img src="Assets/p5.jpeg" alt="Deluxe Hospital Bedside Lockers and ICU Ward Furniture">
          </div>
          <div class="sms-prod-body">
            <span class="sms-prod-cat">Hospital Ward Furniture</span>
            <h3 class="sms-prod-title">Deluxe Hospital Bedside Locker Series</h3>
            <p class="sms-prod-desc">
              Epoxy powder-coated MS bedside lockers with stainless steel top, smooth sliding drawer, storage cabinet, and heavy-duty castor wheels.
            </p>
            <ul class="sms-prod-specs">
              <li><i class="fa-solid fa-circle-check"></i> Rust-Proof Powder-Coated CRCA Steel</li>
              <li><i class="fa-solid fa-circle-check"></i> Available in Single &amp; Double Cabinet Models</li>
            </ul>
            <div class="sms-prod-footer">
              <div class="sms-price-block">
                <span>Expected Price</span>
                <strong>₹4,800 – ₹7,200</strong>
              </div>
              <a href="enquiry.php?product=Deluxe+Hospital+Bedside+Locker+Series" class="sms-prod-enquire-btn">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Enquire</span>
              </a>
            </div>
          </div>
        </article>

        <!-- Product 6: Standard SS Top Hospital Bedside Locker -->
        <article class="sms-product-card" data-category="furniture" data-aos="fade-up" data-aos-delay="190">
          <div class="sms-prod-img-box">
            <span class="sms-prod-badge">Ward Standard</span>
            <img src="Assets/p6.jpeg" alt="Stainless Steel Top Hospital Bedside Cabinet">
          </div>
          <div class="sms-prod-body">
            <span class="sms-prod-cat">Ward &amp; Cabin Storage</span>
            <h3 class="sms-prod-title">SS Top Patient Bedside Cabinet Locker</h3>
            <p class="sms-prod-desc">
              Compact patient bedside locker with three-side raised SS tray top, ventilated lower storage compartment, and anti-skid rubber leg tips.
            </p>
            <ul class="sms-prod-specs">
              <li><i class="fa-solid fa-circle-check"></i> Raised-Edge Stainless Steel Tray Top</li>
              <li><i class="fa-solid fa-circle-check"></i> Ventilated Louvered Door &amp; PVC Shoes</li>
            </ul>
            <div class="sms-prod-footer">
              <div class="sms-price-block">
                <span>Expected Price</span>
                <strong>₹3,600 – ₹5,200</strong>
              </div>
              <a href="enquiry.php?product=SS+Top+Patient+Bedside+Cabinet+Locker" class="sms-prod-enquire-btn">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Enquire</span>
              </a>
            </div>
          </div>
        </article>

       

      </div>

      <!-- Bottom Catalog Action -->
      <div class="sms-view-all-wrap" data-aos="fade-up">
        <a href="products.php" class="sms-btn-navy">
          <span>View Complete Product Catalog</span>
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

    </div>
  </section>

  <!-- =========================================================
       2. NUMBERS & IMPACT STRIP (HOSPITALS & CLIENTS SERVED)
       ========================================================= -->
  <section class="sms-stats-strip" aria-label="SMSMeditech Milestones">
    <div class="sms-hp-container">
      <div class="sms-stats-grid">

        <div class="sms-stat-card" data-aos="zoom-in" data-aos-delay="50">
          <div class="sms-stat-icon">
            <i class="fa-solid fa-hospital"></i>
          </div>
          <div class="sms-stat-info">
            <h3><span class="sms-counter" data-target="180">0</span>+</h3>
            <p>Hospitals &amp; Nursing Homes Served</p>
          </div>
        </div>

        <div class="sms-stat-card" data-aos="zoom-in" data-aos-delay="120">
          <div class="sms-stat-icon">
            <i class="fa-solid fa-user-doctor"></i>
          </div>
          <div class="sms-stat-info">
            <h3><span class="sms-counter" data-target="450">0</span>+</h3>
            <p>Happy Medical Clients &amp; Clinics</p>
          </div>
        </div>

        <div class="sms-stat-card" data-aos="zoom-in" data-aos-delay="190">
          <div class="sms-stat-icon">
            <i class="fa-solid fa-stethoscope"></i>
          </div>
          <div class="sms-stat-info">
            <h3><span class="sms-counter" data-target="320">0</span>+</h3>
            <p>Surgical &amp; ICU Equipments Range</p>
          </div>
        </div>

        <div class="sms-stat-card" data-aos="zoom-in" data-aos-delay="260">
          <div class="sms-stat-icon">
            <i class="fa-solid fa-screwdriver-wrench"></i>
          </div>
          <div class="sms-stat-info">
            <h3><span class="sms-counter" data-target="98">0</span>%</h3>
            <p>On-Time Delivery &amp; Setup Rate</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       3. PRODUCT BENEFITS & CLINICAL ADVANTAGES SECTION
       ========================================================= -->
  <section class="sms-benefits-section" id="product-benefits">
    <div class="sms-hp-container">

      <div class="sms-sec-header" data-aos="fade-up">
        <div class="sms-sec-kicker">
          <i class="fa-solid fa-shield-heart"></i>
          <span>Equipment Quality &amp; Benefits</span>
        </div>
        <h2 class="sms-sec-title">Key Benefits of <span>Our Medical Equipments</span></h2>
        <p class="sms-sec-subtitle">
          Every surgical table, LED OT light, suction unit, and hospital furniture piece supplied by <strong>SMSMeditech</strong> is built for long clinical duty cycles and patient safety.
        </p>
      </div>

      <div class="sms-benefits-grid">

        <div class="sms-benefit-card" data-aos="fade-up" data-aos-delay="50">
          <div class="sms-benefit-top">
            <div class="sms-benefit-icon"><i class="fa-solid fa-award"></i></div>
            <span class="sms-benefit-num">01</span>
          </div>
          <h3>ISO &amp; CE Certified Standards</h3>
          <p>
            All medical devices and surgical machinery adhere to strict ISO 13485 and CE quality benchmarks, ensuring accurate clinical performance and regulatory compliance for hospital audits.
          </p>
        </div>

        <div class="sms-benefit-card" data-aos="fade-up" data-aos-delay="120">
          <div class="sms-benefit-top">
            <div class="sms-benefit-icon"><i class="fa-solid fa-shield-virus"></i></div>
            <span class="sms-benefit-num">02</span>
          </div>
          <h3>304-Grade Rust-Proof Stainless Steel</h3>
          <p>
            Our hydraulic OT tables, bedside lockers, and surgical trolleys use corrosion-resistant 304 stainless steel and anti-bacterial epoxy powder coating for effortless sterilization.
          </p>
        </div>

        <div class="sms-benefit-card" data-aos="fade-up" data-aos-delay="190">
          <div class="sms-benefit-top">
            <div class="sms-benefit-icon"><i class="fa-solid fa-lightbulb"></i></div>
            <span class="sms-benefit-num">03</span>
          </div>
          <h3>Shadowless Cold LED Illumination</h3>
          <p>
            High-CRI surgical OT lights eliminate harsh shadows and infrared heat radiation, preventing tissue dehydration and surgeon eye fatigue during long procedures.
          </p>
        </div>

        <div class="sms-benefit-card" data-aos="fade-up" data-aos-delay="50">
          <div class="sms-benefit-top">
            <div class="sms-benefit-icon"><i class="fa-solid fa-gears"></i></div>
            <span class="sms-benefit-num">04</span>
          </div>
          <h3>Smooth Hydraulic &amp; Motorized Control</h3>
          <p>
            Precision hydraulic cylinders and noiseless DC actuators allow effortless height, Trendelenburg, and lateral positioning with zero jerks during critical surgeries.
          </p>
        </div>

        <div class="sms-benefit-card" data-aos="fade-up" data-aos-delay="120">
          <div class="sms-benefit-top">
            <div class="sms-benefit-icon"><i class="fa-solid fa-bolt"></i></div>
            <span class="sms-benefit-num">05</span>
          </div>
          <h3>Low Power &amp; Maintenance Cost</h3>
          <p>
            Engineered with energy-efficient LED modules, oil-free suction pumps, and readily available spare parts to keep hospital operational expenses minimal year after year.
          </p>
        </div>

        <div class="sms-benefit-card" data-aos="fade-up" data-aos-delay="190">
          <div class="sms-benefit-top">
            <div class="sms-benefit-icon"><i class="fa-solid fa-bed-pulse"></i></div>
            <span class="sms-benefit-num">06</span>
          </div>
          <h3>Ergonomic Patient &amp; Doctor Comfort</h3>
          <p>
            High-density waterproof mattresses, molded lithotomy supports, and intuitive foot controls ensure maximum comfort and safety for both patients and medical staff.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       4. WHY CHOOSE SMSMEDITECH (DOTTED BACKGROUND)
       ========================================================= -->
  <section class="sms-why-section sms-dotted-bg" id="why-choose-us">
    <div class="sms-hp-container">
      <div class="sms-why-layout">

        <!-- Left Navy Authority Card -->
        <div class="sms-why-left-box" data-aos="fade-right">
          <div class="sms-sec-kicker">
            <i class="fa-solid fa-star"></i>
            <span>Why Choose Us</span>
          </div>
          <h2>Your Reliable Hospital Equipment Partner in Bihar</h2>
          <p>
            <strong>SMSMeditech</strong> (A unit of Saraswati Medical Services), headquartered in <strong>Barauni, Begusarai</strong>, bridges the gap between leading medical manufacturers and healthcare institutions with transparent pricing and dependable field support.
          </p>
          <ul class="sms-why-checklist">
            <li><i class="fa-solid fa-check-square"></i> Direct Factory Pricing Without Middleman Markup</li>
            <li><i class="fa-solid fa-check-square"></i> Complete Turnkey Setup for New Hospitals &amp; OTs</li>
            <li><i class="fa-solid fa-check-square"></i> Genuine Manufacturer Warranty &amp; Spare Availability</li>
            <li><i class="fa-solid fa-check-square"></i> Fast Dispatch Across Begusarai, Barauni &amp; Bihar</li>
          </ul>
          <a href="enquiry.php" class="sms-prod-enquire-btn" style="padding: 13px 24px; font-size: 13.5px;">
            <i class="fa-solid fa-file-invoice"></i>
            <span>Get Custom Hospital Quotation</span>
          </a>
        </div>

        <!-- Right 4 Feature Cards -->
        <div class="sms-why-cards">

          <div class="sms-why-item" data-aos="fade-up" data-aos-delay="50">
            <i class="fa-solid fa-truck-medical"></i>
            <h4>Rapid Doorstep Logistics</h4>
            <p>
              Safe, damage-free transportation and timely delivery for single clinical machines as well as full multi-ward hospital orders.
            </p>
          </div>

          <div class="sms-why-item" data-aos="fade-up" data-aos-delay="120">
            <i class="fa-solid fa-tools"></i>
            <h4>On-Site Installation &amp; Demo</h4>
            <p>
              Our technical team handles ceiling light mounting, hydraulic OT table assembly, and hands-on staff operation training.
            </p>
          </div>

          <div class="sms-why-item" data-aos="fade-up" data-aos-delay="190">
            <i class="fa-solid fa-tags"></i>
            <h4>Transparent Bulk Pricing</h4>
            <p>
              Competitive institutional rates with clear GST billing, helping hospitals and diagnostic centers optimize capital budgets.
            </p>
          </div>

          <div class="sms-why-item" data-aos="fade-up" data-aos-delay="260">
            <i class="fa-solid fa-headset"></i>
            <h4>Dedicated After-Sales Service</h4>
            <p>
              Quick local technical assistance from our Barauni office so your operation theatre and ICU never face extended downtime.
            </p>
          </div>

        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       5. CLIENT & HOSPITAL TESTIMONIALS SECTION
       ========================================================= -->
  <section class="sms-testimonials-section" id="testimonials">
    <div class="sms-hp-container">

      <div class="sms-sec-header" data-aos="fade-up">
        <div class="sms-sec-kicker">
          <i class="fa-solid fa-comments"></i>
          <span>Client Testimonials</span>
        </div>
        <h2 class="sms-sec-title">Trusted by <span>Doctors &amp; Hospital Directors</span></h2>
        <p class="sms-sec-subtitle">
          Hear from hospital administrators, surgeons, and clinic owners who rely on <strong>SMSMeditech</strong> for their medical equipment needs.
        </p>
      </div>

      <div class="sms-testimonials-grid">

        <div class="sms-testi-card" data-aos="fade-up" data-aos-delay="50">
          <i class="fa-solid fa-quote-right sms-testi-quote"></i>
          <div>
            <div class="sms-testi-stars">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
            </div>
            <p class="sms-testi-text">
              "We sourced our hydraulic OT table, double-dome ceiling LED surgical light, and suction machines from SMSMeditech. The build quality is top-notch and their technician completed the ceiling installation right on schedule."
            </p>
          </div>
          <div class="sms-testi-author">
            <div class="sms-testi-avatar">DR</div>
            <div>
              <h4>Dr. R. K. Verma</h4>
              <span>Director, Verma Multispeciality Hospital, Begusarai</span>
            </div>
          </div>
        </div>

        <div class="sms-testi-card" data-aos="fade-up" data-aos-delay="130">
          <i class="fa-solid fa-quote-right sms-testi-quote"></i>
          <div>
            <div class="sms-testi-stars">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
            </div>
            <p class="sms-testi-text">
              "Saraswati Medical Services supplied complete ward furniture, bedside lockers, and gynecological examination couches for our new maternity wing in Barauni. Genuine pricing and very responsive support."
            </p>
          </div>
          <div class="sms-testi-author">
            <div class="sms-testi-avatar">AS</div>
            <div>
              <h4>Dr. Anjali Sinha</h4>
              <span>Senior Gynecologist, Matri Care Nursing Home</span>
            </div>
          </div>
        </div>

        <div class="sms-testi-card" data-aos="fade-up" data-aos-delay="210">
          <i class="fa-solid fa-quote-right sms-testi-quote"></i>
          <div>
            <div class="sms-testi-stars">
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
            </div>
            <p class="sms-testi-text">
              "Purchased an electric dental chair unit and suction apparatus from SMSMeditech. Smooth delivery, proper demo for our clinical staff, and reliable local service support whenever needed."
            </p>
          </div>
          <div class="sms-testi-author">
            <div class="sms-testi-avatar">MK</div>
            <div>
              <h4>Dr. Manish Kumar</h4>
              <span>Chief Dental Surgeon, Smile Dental Clinic</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

</div>

<!-- AOS & Interactive Filter / Counter Scripts -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    AOS.init({
      once: true,
      offset: 60,
      duration: 800
    });

    // 1. Category Filter Buttons
    const filterBtns = document.querySelectorAll('.sms-filter-btn');
    const productCards = document.querySelectorAll('.sms-product-card');

    filterBtns.forEach(btn => {
      btn.addEventListener('click', function () {
        filterBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        const selectedFilter = this.getAttribute('data-filter');

        productCards.forEach(card => {
          const cardCat = card.getAttribute('data-category');
          if (selectedFilter === 'all' || cardCat === selectedFilter) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });

    // 2. Animated Number Counters when Stats Strip enters Viewport
    const counters = document.querySelectorAll('.sms-counter');
    let countersStarted = false;

    function runCounters() {
      counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'), 10);
        const duration = 1600;
        const stepTime = 20;
        const steps = duration / stepTime;
        const increment = target / steps;
        let current = 0;

        const timer = setInterval(() => {
          current += increment;
          if (current >= target) {
            counter.textContent = target;
            clearInterval(timer);
          } else {
            counter.textContent = Math.floor(current);
          }
        }, stepTime);
      });
    }

    const statsSection = document.querySelector('.sms-stats-strip');
    if (statsSection && 'IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting && !countersStarted) {
          countersStarted = true;
          runCounters();
        }
      }, { threshold: 0.3 });
      observer.observe(statsSection);
    } else {
      runCounters();
    }
  });
</script>