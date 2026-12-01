<?php
// Handle lightweight static/feedback message if newsletter form is submitted on the same page
$newsletter_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sms_subscribe_email'])) {
    $sub_email = filter_var(trim($_POST['sms_subscribe_email']), FILTER_SANITIZE_EMAIL);
    if (filter_var($sub_email, FILTER_VALIDATE_EMAIL)) {
        $newsletter_msg = 'Thank you for subscribing to SMSMeditech equipment updates!';
    } else {
        $newsletter_msg = 'Please enter a valid email address.';
    }
}
?>

<!-- Google Fonts (Poppins & Inter) & Font Awesome -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
  :root {
    --sms-navy: #00205b;
    --sms-navy-deep: #00143b;
    --sms-green: #00a870;
    --sms-green-hover: #008f5f;
    --sms-border-light: rgba(255, 255, 255, 0.14);
  }

  .sms-footer-wrapper {
    position: relative;
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
    font-family: 'Inter', sans-serif;
    color: #e2e8f0;
    background-color: var(--sms-navy-deep);
    /* Background Image with Deep Navy Medical Overlay */
    background-image: linear-gradient(
      135deg,
      rgba(0, 20, 59, 0.94) 0%,
      rgba(0, 32, 91, 0.91) 55%,
      rgba(0, 20, 59, 0.96) 100%
    ), url('Assets/hero1.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    border-top: 3px solid var(--sms-green);
  }

  .sms-footer-wrapper * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  .sms-ft-container {
    width: 100%;
    max-width: 1320px;
    margin: 0 auto;
    padding: 0 20px;
  }

  /* ================= TOP NEWSLETTER STRIP ================= */
  .sms-ft-newsletter-bar {
    border-bottom: 1px solid var(--sms-border-light);
    padding: 36px 0;
    background: rgba(255, 255, 255, 0.03);
  }

  .sms-ft-news-inner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 24px;
  }

  .sms-ft-news-text {
    max-width: 540px;
  }

  .sms-ft-news-kicker {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.9px;
    color: var(--sms-green);
    margin-bottom: 6px;
  }

  .sms-ft-news-text h3 {
    font-family: 'Poppins', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.25;
    margin-bottom: 5px;
  }

  .sms-ft-news-text p {
    font-size: 13.5px;
    color: #cbd5e1;
    line-height: 1.5;
  }

  .sms-ft-news-form-wrap {
    flex: 1;
    max-width: 480px;
    min-width: 280px;
  }

  .sms-ft-news-form {
    display: flex;
    width: 100%;
    gap: 0;
  }

  .sms-ft-news-input {
    flex: 1;
    min-width: 0;
    height: 48px;
    padding: 0 16px;
    font-family: 'Inter', sans-serif;
    font-size: 14px;
    color: #111827;
    background-color: #ffffff;
    border: 1.5px solid #ffffff;
    border-right: none;
    border-radius: 3px 0 0 3px;
    outline: none;
  }

  .sms-ft-news-input::placeholder {
    color: #64748b;
  }

  .sms-ft-news-input:focus {
    border-color: var(--sms-green);
  }

  .sms-ft-news-btn {
    height: 48px;
    padding: 0 22px;
    background-color: var(--sms-green);
    color: #ffffff;
    font-family: 'Poppins', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
    border-radius: 0 3px 3px 0;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
    transition: background-color 0.25s ease;
  }

  .sms-ft-news-btn:hover {
    background-color: var(--sms-green-hover);
  }

  .sms-ft-sub-alert {
    margin-top: 8px;
    font-size: 12.5px;
    color: #6ee7b7;
    font-weight: 500;
  }

  /* ================= MAIN FOOTER COLUMNS ================= */
  .sms-ft-main {
    padding: 65px 0 50px 0;
  }

  .sms-ft-grid {
    display: grid;
    grid-template-columns: 1.35fr 0.85fr 0.9fr 1.15fr;
    gap: 40px;
  }

  /* Brand Column */
  .sms-ft-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    margin-bottom: 18px;
  }

  .sms-ft-logo {
    height: 52px;
    width: auto;
    max-width: 66px;
    object-fit: contain;
    background: #ffffff;
    padding: 4px;
    border-radius: 3px;
  }

  .sms-ft-brand-text {
    display: flex;
    flex-direction: column;
  }

  .sms-ft-title {
    font-family: 'Poppins', sans-serif;
    font-size: 23px;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.1;
  }

  .sms-ft-slogan {
    font-size: 10.5px;
    font-weight: 600;
    color: var(--sms-green);
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-top: 3px;
  }

  .sms-ft-about {
    font-size: 14px;
    line-height: 1.7;
    color: #cbd5e1;
    margin-bottom: 22px;
  }

  /* Social Media Icons */
  .sms-ft-socials {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .sms-ft-social-link {
    width: 38px;
    height: 38px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid var(--sms-border-light);
    color: #ffffff;
    border-radius: 3px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    text-decoration: none;
    transition: all 0.25s ease;
  }

  .sms-ft-social-link:hover {
    background-color: var(--sms-green);
    border-color: var(--sms-green);
    color: #ffffff;
    transform: translateY(-2px);
  }

  /* Column Headings */
  .sms-ft-heading {
    font-family: 'Poppins', sans-serif;
    font-size: 17px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 20px;
    padding-bottom: 10px;
    position: relative;
  }

  .sms-ft-heading::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 42px;
    height: 2.5px;
    background-color: var(--sms-green);
  }

  /* Quick Links & Equipment Links */
  .sms-ft-links {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 11px;
  }

  .sms-ft-links a {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #cbd5e1;
    text-decoration: none;
    font-size: 14px;
    transition: color 0.25s ease, transform 0.25s ease;
  }

  .sms-ft-links a i {
    color: var(--sms-green);
    font-size: 11px;
  }

  .sms-ft-links a:hover {
    color: #ffffff;
    transform: translateX(4px);
  }

  /* Contact Details List */
  .sms-ft-contact-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 15px;
  }

  .sms-ft-contact-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 14px;
    color: #cbd5e1;
    line-height: 1.55;
  }

  .sms-ft-contact-icon {
    width: 34px;
    height: 34px;
    background: rgba(0, 168, 112, 0.14);
    border: 1px solid rgba(0, 168, 112, 0.4);
    color: var(--sms-green);
    border-radius: 3px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
    margin-top: 2px;
  }

  .sms-ft-contact-item a {
    color: #ffffff;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s ease;
    word-break: break-word;
  }

  .sms-ft-contact-item a:hover {
    color: var(--sms-green);
  }

  .sms-ft-contact-label {
    display: block;
    font-size: 11.5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #94a3b8;
    margin-bottom: 1px;
  }

  /* ================= BOTTOM COPYRIGHT BAR ================= */
  .sms-ft-bottom {
    background-color: rgba(0, 12, 36, 0.75);
    border-top: 1px solid var(--sms-border-light);
    padding: 18px 0;
    font-size: 13px;
    color: #94a3b8;
  }

  .sms-ft-bottom-inner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
  }

  .sms-ft-bottom strong {
    color: #ffffff;
    font-weight: 600;
  }

  .sms-ft-bottom-links {
    display: flex;
    align-items: center;
    gap: 18px;
  }

  .sms-ft-bottom-links a {
    color: #cbd5e1;
    text-decoration: none;
    transition: color 0.2s ease;
  }

  .sms-ft-bottom-links a:hover {
    color: var(--sms-green);
  }

  /* ================= RESPONSIVE BREAKPOINTS ================= */
  @media (max-width: 1024px) {
    .sms-ft-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 36px;
    }
  }

  @media (max-width: 640px) {
    .sms-ft-newsletter-bar {
      padding: 28px 0;
    }

    .sms-ft-news-text h3 {
      font-size: 19px;
    }

    .sms-ft-news-form-wrap {
      min-width: 100%;
    }

    .sms-ft-news-form {
      flex-direction: column;
      gap: 10px;
    }

    .sms-ft-news-input {
      border-right: 1.5px solid #ffffff;
      border-radius: 3px;
      height: 46px;
    }

    .sms-ft-news-btn {
      width: 100%;
      justify-content: center;
      border-radius: 3px;
      height: 46px;
    }

    .sms-ft-main {
      padding: 48px 0 36px 0;
    }

    .sms-ft-grid {
      grid-template-columns: 1fr;
      gap: 32px;
    }

    .sms-ft-bottom-inner {
      flex-direction: column;
      text-align: center;
    }
  }
</style>

<footer class="sms-footer-wrapper">

  <!-- Newsletter Subscription Bar -->
  <div class="sms-ft-newsletter-bar">
    <div class="sms-ft-container sms-ft-news-inner">
      <div class="sms-ft-news-text">
        <div class="sms-ft-news-kicker">
          <i class="fa-solid fa-envelope-open-text"></i>
          <span>Medical Catalog Updates</span>
        </div>
        <h3>Subscribe for Latest Equipment &amp; Price Updates</h3>
        <p>Receive hospital equipment brochures, new surgical arrivals, and institutional offers directly in your inbox.</p>
      </div>

      <div class="sms-ft-news-form-wrap">
        <form action="" method="POST" class="sms-ft-news-form">
          <input
            type="email"
            name="sms_subscribe_email"
            class="sms-ft-news-input"
            placeholder="Enter your email address..."
            required
            aria-label="Email address for subscription"
          >
          <button type="submit" class="sms-ft-news-btn">
            <span>Subscribe</span>
            <i class="fa-solid fa-paper-plane"></i>
          </button>
        </form>
        <?php if (!empty($newsletter_msg)): ?>
          <div class="sms-ft-sub-alert">
            <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($newsletter_msg); ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Main 4-Column Footer Body -->
  <div class="sms-ft-main">
    <div class="sms-ft-container">
      <div class="sms-ft-grid">

        <!-- Column 1: Logo, Business Name, Short About & Social Icons -->
        <div>
          <a href="index.php" class="sms-ft-brand">
            <img src="Assets/logo.png" alt="SMSMeditech Logo" class="sms-ft-logo">
            <div class="sms-ft-brand-text">
              <span class="sms-ft-title">SMSMeditech</span>
              <span class="sms-ft-slogan">A unit of Saraswati Medical Services</span>
            </div>
          </a>

          <p class="sms-ft-about">
            SMSMeditech (A unit of Saraswati Medical Services) is a trusted supplier of certified hospital machinery, hydraulic OT tables, shadowless LED surgical lights, suction apparatus, and ward furniture in Barauni, Begusarai &amp; across Bihar.
          </p>

          <div class="sms-ft-socials">
            <a href="#" class="sms-ft-social-link" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" class="sms-ft-social-link" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" class="sms-ft-social-link" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="https://wa.me/917890211151" target="_blank" class="sms-ft-social-link" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
          </div>
        </div>

        <!-- Column 2: Quick Links -->
        <div>
          <h4 class="sms-ft-heading">Quick Links</h4>
          <ul class="sms-ft-links">
            <li><a href="index.php"><i class="fa-solid fa-chevron-right"></i> Home</a></li>
            <li><a href="about.php"><i class="fa-solid fa-chevron-right"></i> About Us</a></li>
            <li><a href="products.php"><i class="fa-solid fa-chevron-right"></i> Our Products</a></li>
            <li><a href="gallery.php"><i class="fa-solid fa-chevron-right"></i> Project Gallery</a></li>
            <li><a href="contact.php"><i class="fa-solid fa-chevron-right"></i> Contact Us</a></li>
            <li><a href="enquiry.php"><i class="fa-solid fa-chevron-right"></i> Send Enquiry</a></li>
          </ul>
        </div>

        <!-- Column 3: Equipment Categories -->
        <div>
          <h4 class="sms-ft-heading">Our Equipments</h4>
          <ul class="sms-ft-links">
            <li><a href="products.php"><i class="fa-solid fa-chevron-right"></i> Hydraulic OT Tables</a></li>
            <li><a href="products.php"><i class="fa-solid fa-chevron-right"></i> Ceiling LED OT Lights</a></li>
            <li><a href="products.php"><i class="fa-solid fa-chevron-right"></i> Surgical Suction Units</a></li>
            <li><a href="products.php"><i class="fa-solid fa-chevron-right"></i> Electric Dental Chairs</a></li>
            <li><a href="products.php"><i class="fa-solid fa-chevron-right"></i> Gynecology Labour Tables</a></li>
            <li><a href="products.php"><i class="fa-solid fa-chevron-right"></i> Hospital Ward Furniture</a></li>
          </ul>
        </div>

        <!-- Column 4: Contact Information -->
        <div>
          <h4 class="sms-ft-heading">Contact Info</h4>
          <ul class="sms-ft-contact-list">
            <li class="sms-ft-contact-item">
              <div class="sms-ft-contact-icon">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <div>
                <span class="sms-ft-contact-label">Office Address</span>
                <span>Barauni, Begusarai, Bihar, India</span>
              </div>
            </li>

            <li class="sms-ft-contact-item">
              <div class="sms-ft-contact-icon">
                <i class="fa-solid fa-phone-volume"></i>
              </div>
              <div>
                <span class="sms-ft-contact-label">Phone / WhatsApp</span>
                <a href="tel:+917890211151">+91 7890211151</a>
              </div>
            </li>

            <li class="sms-ft-contact-item">
              <div class="sms-ft-contact-icon">
                <i class="fa-solid fa-envelope"></i>
              </div>
              <div>
                <span class="sms-ft-contact-label">Email Support</span>
                <a href="mailto:admin@smsmeditech.com">admin@smsmeditech.com</a>
              </div>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>

  <!-- Bottom Copyright Bar -->
  <div class="sms-ft-bottom">
    <div class="sms-ft-container sms-ft-bottom-inner">
      <p>
        &copy; <?php echo date('Y'); ?> <strong>SMSMeditech</strong> (A unit of Saraswati Medical Services). All Rights Reserved.
      </p>
      <div class="sms-ft-bottom-links">
        <a href="products.php">Equipment Catalog</a>
        <a href="enquiry.php">Bulk Orders</a>
        <a href="contact.php">Support</a>
      </div>
    </div>
  </div>

</footer>