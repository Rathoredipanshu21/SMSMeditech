<?php
// Automatically detect the current page to set the 'active' class on nav links
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Google Fonts (Poppins & Inter) & Font Awesome -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
  :root {
    --sms-navy: #00205b;         /* Deep Navy Blue */
    --sms-green: #00a870;        /* Emerald Medical Green */
    --sms-green-hover: #008f5f;  /* Darker Green Hover */
    --sms-dark: #111827;         /* Sharp Dark Text */
    --sms-border: #e5e7eb;
    --sms-shadow: 0 4px 18px rgba(0, 32, 91, 0.12);
  }

  /* Global Overflow-X Prevention & Reset */
  html, body {
    max-width: 100%;
    overflow-x: hidden;
    margin: 0;
    padding: 0;
    font-family: 'Inter', sans-serif;
  }

  .sms-top-bar *,
  .sms-main-nav *,
  .sms-mobile-drawer * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  .sms-container {
    width: 100%;
    max-width: 1320px;
    margin: 0 auto;
    padding: 0 20px;
  }

  /* ================= TOP HEADER BAR (NOT STICKY - SCROLLS AWAY) ================= */
  .sms-top-bar {
    background-color: var(--sms-navy);
    color: #ffffff;
    font-size: 13.5px;
    padding: 9px 0;
    border-bottom: 2px solid var(--sms-green);
    position: relative;
    z-index: 901;
    width: 100%;
  }

  .sms-top-inner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
  }

  .sms-top-info {
    display: flex;
    align-items: center;
    gap: 24px;
    flex-wrap: wrap;
  }

  .sms-top-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #ffffff;
    text-decoration: none;
    font-weight: 500;
    transition: opacity 0.2s ease;
  }

  .sms-top-item i {
    color: var(--sms-green);
    font-size: 14px;
  }

  a.sms-top-item:hover {
    opacity: 0.85;
  }

  .sms-top-right {
    display: flex;
    align-items: center;
    gap: 18px;
  }

  .sms-top-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 1px solid rgba(0, 168, 112, 0.55);
    background: rgba(0, 168, 112, 0.08);
    padding: 4px 12px;
    border-radius: 3px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--sms-green);
    letter-spacing: 0.2px;
  }

  .sms-top-socials {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .sms-top-socials a {
    color: #ffffff;
    font-size: 13.5px;
    transition: color 0.2s ease;
  }

  .sms-top-socials a:hover {
    color: var(--sms-green);
  }

  /* ================= MAIN NAVBAR (GUARANTEED STICKY / FIXED ON SCROLL) ================= */
  .sms-main-nav {
    background-color: #ffffff;
    position: relative;
    z-index: 950;
    box-shadow: 0 2px 10px rgba(0, 32, 91, 0.06);
    border-bottom: 1px solid var(--sms-border);
    width: 100%;
    transition: box-shadow 0.25s ease;
  }

  /* Locked state applied via JS once top bar scrolls out of view */
  .sms-main-nav.is-stuck {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    z-index: 9990 !important;
    box-shadow: var(--sms-shadow) !important;
    animation: smsNavSlideDown 0.25s ease;
  }

  @keyframes smsNavSlideDown {
    from {
      transform: translateY(-100%);
    }
    to {
      transform: translateY(0);
    }
  }

  /* Invisible placeholder to prevent layout jump when navbar becomes fixed */
  .sms-nav-spacer {
    display: none;
    width: 100%;
  }

  .sms-nav-spacer.active {
    display: block;
  }

  .sms-nav-inner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 82px;
  }

  /* Brand / Logo Area */
  .sms-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    flex-shrink: 0;
  }

  .sms-logo-img {
    height: 54px;
    width: auto;
    max-width: 68px;
    object-fit: contain;
    border-radius: 2px;
  }

  .sms-brand-text {
    display: flex;
    flex-direction: column;
  }

  .sms-brand-title {
    font-family: 'Poppins', sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: var(--sms-navy);
    line-height: 1.1;
    letter-spacing: -0.2px;
  }

  .sms-brand-slogan {
    font-size: 11px;
    font-weight: 600;
    color: var(--sms-green);
    text-transform: uppercase;
    margin-top: 3px;
    letter-spacing: 0.6px;
  }

  /* Desktop Navigation Links */
  .sms-desktop-menu {
    display: flex;
    align-items: center;
    list-style: none;
    gap: 28px;
  }

  .sms-nav-link {
    text-decoration: none;
    color: var(--sms-dark);
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 500;
    position: relative;
    padding: 6px 0;
    transition: color 0.25s ease;
  }

  .sms-nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0%;
    height: 2px;
    background: var(--sms-green);
    transition: width 0.25s ease;
  }

  .sms-nav-link:hover,
  .sms-nav-link.active {
    color: var(--sms-navy);
  }

  .sms-nav-link:hover::after,
  .sms-nav-link.active::after {
    width: 100%;
  }

  /* Sharp Rectangular Enquiry Button */
  .sms-enquiry-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background-color: var(--sms-green);
    color: #ffffff !important;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px 24px;
    border-radius: 3px;
    text-decoration: none;
    transition: background-color 0.25s ease;
    border: none;
    cursor: pointer;
  }

  .sms-enquiry-btn:hover {
    background-color: var(--sms-green-hover);
  }

  /* Mobile Hamburger Button */
  .sms-hamburger {
    display: none;
    background: #ffffff;
    border: 1.5px solid var(--sms-navy);
    color: var(--sms-navy);
    font-size: 20px;
    width: 42px;
    height: 42px;
    border-radius: 3px;
    cursor: pointer;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
  }

  .sms-hamburger:hover {
    background: var(--sms-navy);
    color: #ffffff;
  }

  /* ================= SEPARATE MOBILE DRAWER & BACKDROP ================= */
  .sms-backdrop {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 32, 91, 0.55);
    z-index: 9998;
  }

  .sms-backdrop.active {
    display: block;
  }

  .sms-mobile-drawer {
    position: fixed;
    top: 0;
    right: -320px;
    width: 285px;
    max-width: 85vw;
    height: 100vh;
    height: 100dvh;
    background-color: #ffffff !important;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    padding: 20px;
    box-shadow: -6px 0 24px rgba(0, 0, 0, 0.22);
    transition: right 0.3s ease;
    overflow-y: auto;
  }

  .sms-mobile-drawer.active {
    right: 0;
  }

  .sms-drawer-header {
    display: flex;
    width: 100%;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 14px;
    margin-bottom: 10px;
    border-bottom: 2px solid var(--sms-green);
    flex-shrink: 0;
  }

  .sms-close-btn {
    background: var(--sms-navy);
    border: none;
    width: 34px;
    height: 34px;
    border-radius: 3px;
    font-size: 16px;
    color: #ffffff;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .sms-mobile-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 4px;
    width: 100%;
  }

  .sms-mobile-list li {
    width: 100%;
  }

  .sms-mobile-link {
    display: block;
    width: 100%;
    padding: 12px 14px;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 500;
    color: var(--sms-dark);
    border-bottom: 1px solid #f1f5f9;
    border-radius: 2px;
    transition: all 0.2s ease;
  }

  .sms-mobile-link:hover,
  .sms-mobile-link.active {
    background-color: #f0fdf4;
    color: var(--sms-navy);
    border-left: 3px solid var(--sms-green);
    font-weight: 600;
  }

  .sms-drawer-enquiry {
    margin-top: 16px;
    width: 100%;
  }

  .sms-drawer-enquiry .sms-enquiry-btn {
    width: 100%;
    justify-content: center;
  }

  .sms-drawer-contact {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: auto;
    padding-top: 18px;
    border-top: 1px solid var(--sms-border);
    width: 100%;
    font-size: 13px;
  }

  .sms-drawer-contact a,
  .sms-drawer-contact span {
    color: var(--sms-navy);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 9px;
    font-weight: 500;
  }

  .sms-drawer-contact i {
    color: var(--sms-green);
    width: 16px;
  }

  /* ================= RESPONSIVE BREAKPOINTS ================= */
  @media (max-width: 1024px) {
    .sms-top-badge,
    .sms-top-socials,
    .sms-desktop-menu {
      display: none;
    }

    .sms-hamburger {
      display: inline-flex;
    }
  }

  @media (max-width: 640px) {
    .sms-top-bar {
      font-size: 12px;
      padding: 7px 0;
    }

    .sms-top-info {
      justify-content: center;
      gap: 14px;
      width: 100%;
    }

    .sms-hide-xs {
      display: none;
    }

    .sms-nav-inner {
      height: 74px;
    }

    .sms-logo-img {
      height: 44px;
    }

    .sms-brand-title {
      font-size: 19px;
    }

    .sms-brand-slogan {
      font-size: 9.5px;
      letter-spacing: 0.3px;
    }
  }
</style>

<!-- Top Contact Header (Scrolls Away Naturally) -->
<div class="sms-top-bar" id="smsTopBar">
  <div class="sms-container sms-top-inner">
    <div class="sms-top-info">
      <a href="tel:+917890211151" class="sms-top-item">
        <i class="fa-solid fa-phone"></i>
        <span>+91 7890211151</span>
      </a>
      <a href="mailto:admin@smsmeditech.com" class="sms-top-item">
        <i class="fa-solid fa-envelope"></i>
        <span>admin@smsmeditech.com</span>
      </a>
      <span class="sms-top-item sms-hide-xs">
        <i class="fa-solid fa-location-dot"></i>
        <span>Barauni, Begusarai</span>
      </span>
    </div>

    <div class="sms-top-right">
      <div class="sms-top-badge">
        <i class="fa-solid fa-kit-medical"></i>
        <span>Medical &amp; Surgical Equipments</span>
      </div>
      <div class="sms-top-socials">
        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://wa.me/917890211151" target="_blank" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
      </div>
    </div>
  </div>
</div>

<!-- Main Navigation Bar (Locks Sticky at Top) -->
<nav class="sms-main-nav" id="smsMainNav" aria-label="Main Navigation" style="width: 100%; background-color: #ffffff;">
  <div class="sms-container sms-nav-inner">
    
    <!-- Brand Logo & Slogan -->
    <a href="index.php" class="sms-brand">
      <img src="Assets/logo.png" alt="SMSMeditech Logo" class="sms-logo-img">
      <div class="sms-brand-text">
        <span class="sms-brand-title">SMSMeditech</span>
        <span class="sms-brand-slogan">A unit of Saraswati Medical Services</span>
      </div>
    </a>

    <!-- Mobile Hamburger Toggle -->
    <button type="button" class="sms-hamburger" id="smsMenuOpen" aria-label="Open Navigation Menu" aria-expanded="false">
      <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Desktop Navigation Menu -->
    <ul class="sms-desktop-menu">
      <li>
        <a href="index.php" class="sms-nav-link <?php echo ($current_page == 'index.php' || $current_page == '') ? 'active' : ''; ?>">Home</a>
      </li>
      <li>
        <a href="about.php" class="sms-nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About</a>
      </li>
      <li>
        <a href="products.php" class="sms-nav-link <?php echo ($current_page == 'products.php') ? 'active' : ''; ?>">Products</a>
      </li>
      <li>
        <a href="gallery.php" class="sms-nav-link <?php echo ($current_page == 'gallery.php') ? 'active' : ''; ?>">Gallery</a>
      </li>
      <li>
        <a href="contact.php" class="sms-nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a>
      </li>
      <li>
        <a href="enquiry.php" class="sms-enquiry-btn">
          <i class="fa-solid fa-phone-volume"></i>
          <span>Enquiry</span>
        </a>
      </li>
    </ul>

  </div>
</nav>

<!-- Spacer Element to Prevent Page Jump When Main Nav Locks -->
<div class="sms-nav-spacer" id="smsNavSpacer"></div>

<!-- Mobile Backdrop Overlay -->
<div class="sms-backdrop" id="smsBackdrop"></div>

<!-- Separate Solid-White Mobile Drawer -->
<aside class="sms-mobile-drawer" id="smsMobileDrawer" aria-label="Mobile Navigation">
  <div class="sms-drawer-header">
    <span class="sms-brand-title" style="font-size: 19px;">SMSMeditech</span>
    <button type="button" class="sms-close-btn" id="smsMenuClose" aria-label="Close Navigation Menu">
      <i class="fa-solid fa-xmark"></i>
    </button>
  </div>

  <ul class="sms-mobile-list">
    <li>
      <a href="index.php" class="sms-mobile-link <?php echo ($current_page == 'index.php' || $current_page == '') ? 'active' : ''; ?>">Home</a>
    </li>
    <li>
      <a href="about.php" class="sms-mobile-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About</a>
    </li>
    <li>
      <a href="products.php" class="sms-mobile-link <?php echo ($current_page == 'products.php') ? 'active' : ''; ?>">Products</a>
    </li>
    <li>
      <a href="gallery.php" class="sms-mobile-link <?php echo ($current_page == 'gallery.php') ? 'active' : ''; ?>">Gallery</a>
    </li>
    <li>
      <a href="contact.php" class="sms-mobile-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a>
    </li>
  </ul>

  <div class="sms-drawer-enquiry">
    <a href="enquiry.php" class="sms-enquiry-btn">
      <i class="fa-solid fa-phone-volume"></i>
      <span>Enquiry</span>
    </a>
  </div>

  <div class="sms-drawer-contact">
    <a href="tel:+917890211151"><i class="fa-solid fa-phone"></i> +91 7890211151</a>
    <a href="mailto:admin@smsmeditech.com"><i class="fa-solid fa-envelope"></i> admin@smsmeditech.com</a>
    <span><i class="fa-solid fa-location-dot"></i> Barauni, Begusarai</span>
  </div>
</aside>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    // 1. Guaranteed Sticky Main Navbar Logic (Works even with overflow-x: hidden)
    const topBar = document.getElementById('smsTopBar');
    const mainNav = document.getElementById('smsMainNav');
    const navSpacer = document.getElementById('smsNavSpacer');

    function handleStickyNavbar() {
      const topBarHeight = topBar ? topBar.offsetHeight : 0;
      const scrollY = window.pageYOffset || document.documentElement.scrollTop;

      if (scrollY >= topBarHeight) {
        if (!mainNav.classList.contains('is-stuck')) {
          navSpacer.style.height = mainNav.offsetHeight + 'px';
          navSpacer.classList.add('active');
          mainNav.classList.add('is-stuck');
        }
      } else {
        if (mainNav.classList.contains('is-stuck')) {
          mainNav.classList.remove('is-stuck');
          navSpacer.classList.remove('active');
          navSpacer.style.height = '0px';
        }
      }
    }

    window.addEventListener('scroll', handleStickyNavbar, { passive: true });
    window.addEventListener('resize', function () {
      if (mainNav.classList.contains('is-stuck')) {
        navSpacer.style.height = mainNav.offsetHeight + 'px';
      }
    });
    handleStickyNavbar();

    // 2. Mobile Drawer Open / Close Logic
    const openBtn = document.getElementById('smsMenuOpen');
    const closeBtn = document.getElementById('smsMenuClose');
    const mobileDrawer = document.getElementById('smsMobileDrawer');
    const backdrop = document.getElementById('smsBackdrop');

    function openMenu() {
      mobileDrawer.classList.add('active');
      backdrop.classList.add('active');
      openBtn.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
      mobileDrawer.classList.remove('active');
      backdrop.classList.remove('active');
      openBtn.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }

    openBtn.addEventListener('click', openMenu);
    closeBtn.addEventListener('click', closeMenu);
    backdrop.addEventListener('click', closeMenu);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && mobileDrawer.classList.contains('active')) {
        closeMenu();
      }
    });
  });
</script>