<!-- =========================================================
     SMSMeditech - Floating Bottom-Right WhatsApp & Call CTA
     ========================================================= -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
  :root {
    --sms-cta-navy: #00205b;
    --sms-cta-green: #00a870;
    --sms-cta-whatsapp: #25d366;
  }

  .sms-floating-cta-wrap {
    position: fixed;
    right: 22px;
    bottom: 24px;
    z-index: 9995;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 12px;
    font-family: 'Poppins', 'Inter', sans-serif;
  }

  .sms-floating-cta-wrap * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  .sms-cta-item {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 52px;
    height: 52px;
    border-radius: 3px;
    color: #ffffff;
    text-decoration: none;
    font-size: 22px;
    box-shadow: 0 8px 22px rgba(0, 32, 91, 0.28);
    transition: transform 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
  }

  .sms-cta-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 26px rgba(0, 32, 91, 0.36);
  }

  /* WhatsApp Button */
  .sms-cta-whatsapp {
    background-color: var(--sms-cta-whatsapp);
    border-bottom: 3px solid #16a34a;
  }

  .sms-cta-whatsapp:hover {
    background-color: #1ebe5d;
  }

  /* Direct Call Button */
  .sms-cta-call {
    background-color: var(--sms-cta-navy);
    border-bottom: 3px solid var(--sms-cta-green);
  }

  .sms-cta-call:hover {
    background-color: var(--sms-cta-green);
    border-bottom-color: var(--sms-cta-navy);
  }

  /* Hover Tooltip Label on Left */
  .sms-cta-tooltip {
    position: absolute;
    right: 62px;
    background-color: #111827;
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 600;
    letter-spacing: 0.3px;
    padding: 6px 12px;
    border-radius: 3px;
    border-right: 3px solid var(--sms-cta-green);
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transform: translateX(6px);
    transition: all 0.22s ease;
    pointer-events: none;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
  }

  .sms-cta-item:hover .sms-cta-tooltip {
    opacity: 1;
    visibility: visible;
    transform: translateX(0);
  }

  /* Subtle Pulse Ring on WhatsApp */
  .sms-cta-whatsapp::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 3px;
    border: 2px solid var(--sms-cta-whatsapp);
    animation: smsCtaPulse 2.2s infinite;
    pointer-events: none;
  }

  @keyframes smsCtaPulse {
    0% {
      transform: scale(1);
      opacity: 0.75;
    }
    70% {
      transform: scale(1.24);
      opacity: 0;
    }
    100% {
      transform: scale(1.24);
      opacity: 0;
    }
  }

  /* Mobile Adjustment */
  @media (max-width: 640px) {
    .sms-floating-cta-wrap {
      right: 15px;
      bottom: 18px;
      gap: 10px;
    }

    .sms-cta-item {
      width: 46px;
      height: 46px;
      font-size: 20px;
    }

    .sms-cta-tooltip {
      display: none;
    }
  }
</style>

<div class="sms-floating-cta-wrap" aria-label="Quick Contact Actions">
  <!-- WhatsApp Chat Button -->
  <a
    href="https://wa.me/917890211151?text=Hello%20SMSMeditech%2C%20I%20would%20like%20to%20enquire%20about%20medical%20equipments."
    target="_blank"
    rel="noopener noreferrer"
    class="sms-cta-item sms-cta-whatsapp"
    aria-label="Chat with SMSMeditech on WhatsApp"
  >
    <span class="sms-cta-tooltip">Chat on WhatsApp</span>
    <i class="fa-brands fa-whatsapp"></i>
  </a>

  <!-- Direct Phone Call Button -->
  <a
    href="tel:+917890211151"
    class="sms-cta-item sms-cta-call"
    aria-label="Call SMSMeditech at +91 7890211151"
  >
    <span class="sms-cta-tooltip">Call: +91 7890211151</span>
    <i class="fa-solid fa-phone-volume"></i>
  </a>
</div>