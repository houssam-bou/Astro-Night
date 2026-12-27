<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Contact AstroNight for questions, group bookings, or information about our astronomical observation sessions.">
  <title>Contact | AstroNight</title>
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
          <li><a href="contact.php" class="active">Contact</a></li>
        </ul>
        <div class="nav-actions"><a class="btn btn-primary btn-sm" href="reservation.php">Reservation</a></div>
      </nav>
    </div>
  </header>

  <section class="page-hero page-hero-compact">
    <div class="page-hero-bg">
      <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=1920&auto=format&fit=crop" alt="Earth from space at night">
    </div>
    <div class="page-hero-overlay"></div>
    <div class="container">
      <div class="page-hero-content">
        <p class="breadcrumb"><a href="index.php">Home</a><span class="sep">/</span><span>Contact</span></p>
        <p class="section-kicker">Get in Touch</p>
        <h1>Contact Us</h1>
        <p>Have a question about our sessions, group bookings, or the observatory? We're here to help you plan your next night under the stars.</p>
      </div>
    </div>
  </section>

  <section class="contact-layout">
    <div class="container">
      <div class="contact-grid">
        <div class="contact-info-panel">
          <p class="section-kicker">Contact Information</p>
          <h2>Let's Talk About the Stars</h2>
          <p>Reach out to our team for any information about observation sessions, private events, or educational workshops. We'll be happy to guide you.</p>

          <div class="contact-cards">
            <div class="contact-card">
              <div class="contact-card-icon">📍</div>
              <div>
                <h4>Address</h4>
                <p>Oukaimeden Observatory Road,<br>Marrakech-Safi, Morocco</p>
              </div>
            </div>
            <div class="contact-card">
              <div class="contact-card-icon">✉</div>
              <div>
                <h4>Email</h4>
                <p><a href="mailto:contact@astronight.ma">contact@astronight.ma</a></p>
              </div>
            </div>
            <div class="contact-card">
              <div class="contact-card-icon">☎</div>
              <div>
                <h4>Phone</h4>
                <p><a href="tel:+212524000000">+212 5 24 00 00 00</a></p>
              </div>
            </div>
            <div class="contact-card">
              <div class="contact-card-icon">🌐</div>
              <div>
                <h4>Social Media</h4>
                <p>@astronight.ma</p>
              </div>
            </div>
          </div>

          <div class="contact-hours">
            <h4>Opening Hours</h4>
            <p><strong>Monday – Friday:</strong> 10:00 AM – 6:00 PM</p>
            <p><strong>Saturday:</strong> 2:00 PM – 10:00 PM</p>
            <p><strong>Sunday:</strong> Observation sessions only</p>
          </div>
        </div>

        <div class="contact-form-panel">
          <p class="section-kicker">Send a Message</p>
          <h2>We'd Love to Hear From You</h2>
          <p>Fill out the form below and our team will get back to you as soon as possible.</p>

          <form class="contact-form" action="#" method="post">
            <div class="form-grid">
              <div class="form-group">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name" placeholder="Your full name">
              </div>
              <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com">
              </div>
              <div class="form-group full">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" placeholder="How can we help?">
              </div>
              <div class="form-group full">
                <label for="message">Message</label>
                <textarea id="message" name="message" placeholder="Write your message here..." rows="6"></textarea>
              </div>
              <div class="form-group full">
                <button type="submit" class="btn btn-primary">Send Message</button>
                <p class="form-note">This form is a visual placeholder. Message submission will be connected to the backend in a future integration.</p>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <section class="map-section">
    <div class="container">
      <div class="map-placeholder" aria-label="Map placeholder">
        <div class="map-grid-lines" aria-hidden="true"></div>
        <div class="map-placeholder-inner">
          <div class="map-icon">📍</div>
          <h3>Find Us Near Marrakech</h3>
          <p>Oukaimeden Observatory Road, Marrakech-Safi, Morocco. Map integration will be added in a future version.</p>
        </div>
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
        <div class="footer-col"><h4>Activities</h4><ul class="footer-links"><li><a href="program.php">Moon Discovery</a></li><li><a href="program.php">Planet Observation</a></li><li><a href="program.php">Astrophotography</a></li><li><a href="program.html">Children's Workshops</a></li><li><a href="admin/dashboard.html">Admin Area</a></li></ul></div>
        <div class="footer-col"><h4>Contact</h4><ul class="footer-contact-list"><li class="footer-contact-item"><span class="icon">📍</span><span>Oukaimeden Observatory Road,<br>Marrakech-Safi, Morocco</span></li><li class="footer-contact-item"><span class="icon">✉</span><span>contact@astronight.ma</span></li><li class="footer-contact-item"><span class="icon">☎</span><span>+212 5 24 00 00 00</span></li></ul></div>
      </div>
      <div class="footer-bottom"><p>&copy; 2026 AstroNight. All rights reserved.</p><div class="footer-bottom-links"><a href="#">Privacy Policy</a><a href="#">Terms of Use</a></div></div>
    </div>
  </footer>
</body>
</html>
