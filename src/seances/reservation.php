<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Review your AstroNight reservation, adjust places, and confirm your upcoming astronomical experience.">
  <title>Your Reservation | AstroNight</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/../assets/css/style.css">
  <link rel="stylesheet" href="/../assets/css/admin.css">
  <link rel="stylesheet" href="/../assets/css/responsive.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <nav class="navbar" aria-label="Primary navigation">
        <a class="logo" href="index.php"><span class="logo-icon" aria-hidden="true">✦</span><span class="logo-text">Astro<span>Night</span></span></a>
        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Toggle navigation menu">
        <label for="nav-toggle" class="nav-toggle-label" aria-hidden="true"><span></span><span></span><span></span></label>
        <ul class="nav-links">
          <li><a href="index.php">Home</a></li>
          <li><a href="program.php">Observation Program</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
        <div class="nav-actions"><a class="btn btn-primary btn-sm" href="reservation.php">Reservation</a></div>
      </nav>
    </div>
  </header>

  <section class="page-hero page-hero-compact">
    <div class="page-hero-bg">
      <img src="https://images.unsplash.com/photo-1504333638930-c8787321eee0?q=80&w=1920&auto=format&fit=crop" alt="Nebula and stars in deep space">
    </div>
    <div class="page-hero-overlay"></div>
    <div class="container">
      <div class="page-hero-content">
        <p class="breadcrumb"><a href="index.php">Home</a><span class="sep">/</span><span>Reservation</span></p>
        <p class="section-kicker">Your Selection</p>
        <h1>Your Reservation</h1>
        <p>Review your selected observation sessions before confirming. This is a static preview of the reservation experience.</p>
      </div>
    </div>
  </section>

  <section class="reservation-layout">
    <div class="container">
      <div class="reservation-grid">
        <div class="cart-list" aria-label="Reserved sessions">
          <!-- Item 1 -->
          <article class="cart-item">
            <div class="cart-item-image">
              <img src="https://images.unsplash.com/photo-1532693322450-2cb5c511067d?q=80&w=600&auto=format&fit=crop" alt="Moon Discovery session">
            </div>
            <div class="cart-item-body">
              <p class="cart-item-type">Moon Observation</p>
              <h3>Moon Discovery</h3>
              <div class="cart-item-meta">
                <span>📅 April 12, 2026</span>
                <span>🕗 8:00 PM</span>
                <span>⏱ 90 min</span>
              </div>
              <p class="cart-item-price">Unit price: <strong>80 MAD</strong></p>
            </div>
            <div class="cart-item-controls">
              <button type="button" class="remove-btn">Remove</button>
              <div class="cart-qty" aria-label="Quantity selector">
                <button type="button" aria-label="Decrease">−</button>
                <span>2</span>
                <button type="button" aria-label="Increase">+</button>
              </div>
              <div class="cart-item-subtotal">
                <span class="label">Subtotal</span>
                <span class="value">160 MAD</span>
              </div>
            </div>
          </article>

          <!-- Item 2 -->
          <article class="cart-item">
            <div class="cart-item-image">
              <img src="https://images.unsplash.com/photo-1614732414444-096e5f1122d5?q=80&w=600&auto=format&fit=crop" alt="Jupiter and Saturn Night session">
            </div>
            <div class="cart-item-body">
              <p class="cart-item-type">Planet Observation</p>
              <h3>Jupiter and Saturn Night</h3>
              <div class="cart-item-meta">
                <span>📅 April 18, 2026</span>
                <span>🕤 9:30 PM</span>
                <span>⏱ 120 min</span>
              </div>
              <p class="cart-item-price">Unit price: <strong>120 MAD</strong></p>
            </div>
            <div class="cart-item-controls">
              <button type="button" class="remove-btn">Remove</button>
              <div class="cart-qty" aria-label="Quantity selector">
                <button type="button" aria-label="Decrease">−</button>
                <span>1</span>
                <button type="button" aria-label="Increase">+</button>
              </div>
              <div class="cart-item-subtotal">
                <span class="label">Subtotal</span>
                <span class="value">120 MAD</span>
              </div>
            </div>
          </article>

          <!-- Item 3 -->
          <article class="cart-item">
            <div class="cart-item-image">
              <img src="https://images.unsplash.com/photo-1444703686981-a3abbc4d4fe3?q=80&w=600&auto=format&fit=crop" alt="Little Astronomers Workshop session">
            </div>
            <div class="cart-item-body">
              <p class="cart-item-type">Children's Workshop</p>
              <h3>Little Astronomers Workshop</h3>
              <div class="cart-item-meta">
                <span>📅 May 2, 2026</span>
                <span>🕔 5:00 PM</span>
                <span>⏱ 60 min</span>
              </div>
              <p class="cart-item-price">Unit price: <strong>60 MAD</strong></p>
            </div>
            <div class="cart-item-controls">
              <button type="button" class="remove-btn">Remove</button>
              <div class="cart-qty" aria-label="Quantity selector">
                <button type="button" aria-label="Decrease">−</button>
                <span>3</span>
                <button type="button" aria-label="Increase">+</button>
              </div>
              <div class="cart-item-subtotal">
                <span class="label">Subtotal</span>
                <span class="value">180 MAD</span>
              </div>
            </div>
          </article>
        </div>

        <aside class="order-summary" aria-label="Order summary">
          <h2>Reservation Summary</h2>
          <div class="summary-lines">
            <div class="summary-line">
              <span>Reserved sessions</span>
              <span>3</span>
            </div>
            <div class="summary-line">
              <span>Total places</span>
              <span>6</span>
            </div>
            <div class="summary-line">
              <span>Subtotal</span>
              <span>460 MAD</span>
            </div>
            <div class="summary-line">
              <span>Service fees</span>
              <span>0 MAD</span>
            </div>
          </div>
          <div class="summary-total">
            <span>Total</span>
            <strong>460 <small>MAD</small></strong>
          </div>
          <div class="summary-actions">
            <a class="btn btn-primary btn-block" href="#">Confirm Reservation</a>
            <a class="btn btn-secondary btn-block" href="program.php">Continue Exploring</a>
          </div>
          <p class="summary-note">This is a static interface. Confirmation, availability checks, and payment will be handled by the future PHP/MySQL backend.</p>
        </aside>
      </div>
    </div>
  </section>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a class="logo" href="index.php"><span class="logo-icon" aria-hidden="true">✦</span><span class="logo-text">Astro<span>Night</span></span></a>
          <p>An astronomical observatory association dedicated to sharing the wonder of the night sky through guided observations, workshops, and unforgettable cosmic experiences.</p>
          <div class="social-links"><a class="social-link" href="#">f</a><a class="social-link" href="#">ig</a><a class="social-link" href="#">x</a><a class="social-link" href="#">yt</a></div>
        </div>
        <div class="footer-col"><h4>Navigation</h4><ul class="footer-links"><li><a href="index.php">Home</a></li><li><a href="program.php">Observation Program</a></li><li><a href="about.php">About Us</a></li><li><a href="contact.php">Contact</a></li><li><a href="reservation.php">Reservation</a></li></ul></div>
        <div class="footer-col"><h4>Activities</h4><ul class="footer-links"><li><a href="program.php">Moon Discovery</a></li><li><a href="program.php">Planet Observation</a></li><li><a href="program.php">Astrophotography</a></li><li><a href="program.php">Children's Workshops</a></li><li><a href="admin/dashboard.php">Admin Area</a></li></ul></div>
        <div class="footer-col"><h4>Contact</h4><ul class="footer-contact-list"><li class="footer-contact-item"><span class="icon">📍</span><span>Oukaimeden Observatory Road,<br>Marrakech-Safi, Morocco</span></li><li class="footer-contact-item"><span class="icon">✉</span><span>contact@astronight.ma</span></li><li class="footer-contact-item"><span class="icon">☎</span><span>+212 5 24 00 00 00</span></li></ul></div>
      </div>
      <div class="footer-bottom"><p>&copy; 2026 AstroNight. All rights reserved.</p><div class="footer-bottom-links"><a href="#">Privacy Policy</a><a href="#">Terms of Use</a></div></div>
    </div>
  </footer>
</body>
</html>
