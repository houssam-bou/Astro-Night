<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Browse AstroNight's observation program. Filter sessions by activity, level, date, and tags to find your perfect night under the stars.">
  <title>Observation Program | AstroNight</title>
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
        <a class="logo" href="index.php" aria-label="AstroNight home">
          <span class="logo-icon" aria-hidden="true">✦</span>
          <span class="logo-text">Astro<span>Night</span></span>
        </a>
        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Toggle navigation menu">
        <label for="nav-toggle" class="nav-toggle-label" aria-hidden="true"><span></span><span></span><span></span></label>
        <ul class="nav-links">
          <li><a href="index.php">Home</a></li>
          <li><a href="program.php" class="active">Observation Program</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
        <div class="nav-actions">
          <a class="btn btn-primary btn-sm" href="reservation.php">Reservation</a>
        </div>
      </nav>
    </div>
  </header>

  <section class="page-hero">
    <div class="page-hero-bg">
      <img src="https://images.unsplash.com/photo-1507400492013-162706c8c05e?q=80&w=1920&auto=format&fit=crop" alt="Deep night sky filled with stars">
    </div>
    <div class="page-hero-overlay"></div>
    <div class="container">
      <div class="page-hero-content">
        <p class="breadcrumb"><a href="index.php">Home</a><span class="sep">/</span><span>Observation Program</span></p>
        <p class="section-kicker">Find Your Session</p>
        <h1>Explore Our Observation Program</h1>
        <p>Browse upcoming astronomical sessions and discover the perfect night to explore the cosmos. Filter by activity, level, or date to plan your visit.</p>
      </div>
    </div>
  </section>

  <!-- Filters (static visual only) -->
  <section class="filters-section" aria-label="Session filters">
    <div class="container">
      <form class="filters-bar" action="#" method="get">
        <div class="filter-group">
          <label for="search">Search session</label>
          <div class="search-input-wrap">
            <span class="search-icon" aria-hidden="true">⌕</span>
            <input type="text" id="search" name="search" placeholder="Search by session title...">
          </div>
        </div>
        <div class="filter-group">
          <label for="activity-type">Activity type</label>
          <select id="activity-type" name="activity_type">
            <option value="">All activities</option>
            <option value="moon">Moon Observation</option>
            <option value="planet">Planet Observation</option>
            <option value="astrophoto">Astrophotography</option>
            <option value="kids">Children's Workshop</option>
          </select>
        </div>
        <div class="filter-group">
          <label for="tag">Tag</label>
          <select id="tag" name="tag">
            <option value="">All tags</option>
            <option value="family">Family</option>
            <option value="telescope">Telescope</option>
            <option value="photography">Photography</option>
            <option value="kids">Kids</option>
            <option value="guided">Guided</option>
          </select>
        </div>
        <div class="filter-group">
          <label for="date">Date</label>
          <input type="date" id="date" name="date">
        </div>
        <div class="filter-group">
          <label for="level">Level</label>
          <select id="level" name="level">
            <option value="">All levels</option>
            <option value="beginner">Beginner</option>
            <option value="intermediate">Intermediate</option>
            <option value="advanced">Advanced</option>
          </select>
        </div>
        <div class="filters-actions">
          <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
        </div>
      </form>
    </div>
  </section>

  <section class="program-layout">
    <div class="container">
      <div class="program-toolbar">
        <p class="results-count">Showing <strong>6</strong> observation sessions</p>
        <div class="filter-group" style="margin:0;">
          <label for="sort" class="sr-only" style="position:absolute;left:-9999px;">Sort by</label>
          <select id="sort" name="sort" class="sort-select">
            <option>Sort by: Upcoming date</option>
            <option>Sort by: Price (low to high)</option>
            <option>Sort by: Price (high to low)</option>
            <option>Sort by: Availability</option>
          </select>
        </div>
      </div>

      <div class="program-grid">
        <!-- Session 1 -->
        <article class="session-card">
          <div class="card-image">
            <img src="https://images.unsplash.com/photo-1532693322450-2cb5c511067d?q=80&w=900&auto=format&fit=crop" alt="Close-up view of the moon">
            <span class="badge badge-beginner card-badge">Beginner</span>
            <div class="card-price">80 <span>MAD</span></div>
          </div>
          <div class="card-body">
            <div class="card-meta-top">
              <span class="card-type">Moon Observation</span>
              <span class="badge badge-available">Available</span>
            </div>
            <h3 class="card-title"><a href="session-details.php">Moon Discovery</a></h3>
            <div class="card-info">
              <div class="card-info-item"><span class="icon">📅</span><span>April 12, 2026 &bull; 8:00 PM</span></div>
              <div class="card-info-item"><span class="icon">⏱</span><span>90 minutes</span></div>
              <div class="card-info-item"><span class="icon">👥</span><span>Min. age: 8 years</span></div>
            </div>
            <div class="card-tags">
              <span class="tag">Moon</span><span class="tag">Family</span><span class="tag">Telescope</span>
            </div>
            <div class="card-footer">
              <p class="spots"><strong>14</strong> places left</p>
              <a class="btn btn-outline btn-sm" href="session-details.php">View Details</a>
            </div>
          </div>
        </article>

        <!-- Session 2 -->
        <article class="session-card">
          <div class="card-image">
            <img src="https://images.unsplash.com/photo-1614732414444-096e5f1122d5?q=80&w=900&auto=format&fit=crop" alt="Planet Saturn with rings">
            <span class="badge badge-intermediate card-badge">Intermediate</span>
            <div class="card-price">120 <span>MAD</span></div>
          </div>
          <div class="card-body">
            <div class="card-meta-top">
              <span class="card-type">Planet Observation</span>
              <span class="badge badge-almost">Almost Full</span>
            </div>
            <h3 class="card-title"><a href="session-details.php">Jupiter and Saturn Night</a></h3>
            <div class="card-info">
              <div class="card-info-item"><span class="icon">📅</span><span>April 18, 2026 &bull; 9:30 PM</span></div>
              <div class="card-info-item"><span class="icon">⏱</span><span>120 minutes</span></div>
              <div class="card-info-item"><span class="icon">👥</span><span>Min. age: 12 years</span></div>
            </div>
            <div class="card-tags">
              <span class="tag">Planets</span><span class="tag">Deep Sky</span><span class="tag">Guided</span>
            </div>
            <div class="card-footer">
              <p class="spots low"><strong>5</strong> places left</p>
              <a class="btn btn-outline btn-sm" href="session-details.php">View Details</a>
            </div>
          </div>
        </article>

        <!-- Session 3 -->
        <article class="session-card">
          <div class="card-image">
            <img src="https://images.unsplash.com/photo-1419242902214-272b3f66ee7a?q=80&w=900&auto=format&fit=crop" alt="Milky Way galaxy over landscape">
            <span class="badge badge-advanced card-badge">Advanced</span>
            <div class="card-price">180 <span>MAD</span></div>
          </div>
          <div class="card-body">
            <div class="card-meta-top">
              <span class="card-type">Astrophotography</span>
              <span class="badge badge-available">Available</span>
            </div>
            <h3 class="card-title"><a href="session-details.php">Introduction to Astrophotography</a></h3>
            <div class="card-info">
              <div class="card-info-item"><span class="icon">📅</span><span>April 25, 2026 &bull; 7:30 PM</span></div>
              <div class="card-info-item"><span class="icon">⏱</span><span>180 minutes</span></div>
              <div class="card-info-item"><span class="icon">👥</span><span>Min. age: 16 years</span></div>
            </div>
            <div class="card-tags">
              <span class="tag">Photography</span><span class="tag">Night Sky</span><span class="tag">Workshop</span>
            </div>
            <div class="card-footer">
              <p class="spots"><strong>9</strong> places left</p>
              <a class="btn btn-outline btn-sm" href="session-details.php">View Details</a>
            </div>
          </div>
        </article>

        <!-- Session 4 -->
        <article class="session-card">
          <div class="card-image">
            <img src="https://images.unsplash.com/photo-1444703686981-a3abbc4d4fe3?q=80&w=900&auto=format&fit=crop" alt="Starry sky inspiring wonder">
            <span class="badge badge-beginner card-badge">Beginner</span>
            <div class="card-price">60 <span>MAD</span></div>
          </div>
          <div class="card-body">
            <div class="card-meta-top">
              <span class="card-type">Children's Workshop</span>
              <span class="badge badge-available">Available</span>
            </div>
            <h3 class="card-title"><a href="session-details.php">Little Astronomers Workshop</a></h3>
            <div class="card-info">
              <div class="card-info-item"><span class="icon">📅</span><span>May 2, 2026 &bull; 5:00 PM</span></div>
              <div class="card-info-item"><span class="icon">⏱</span><span>60 minutes</span></div>
              <div class="card-info-item"><span class="icon">👥</span><span>Min. age: 6 years</span></div>
            </div>
            <div class="card-tags">
              <span class="tag">Kids</span><span class="tag">Educational</span><span class="tag">Fun</span>
            </div>
            <div class="card-footer">
              <p class="spots"><strong>18</strong> places left</p>
              <a class="btn btn-outline btn-sm" href="session-details.php">View Details</a>
            </div>
          </div>
        </article>

        <!-- Session 5 -->
        <article class="session-card">
          <div class="card-image">
            <img src="https://images.unsplash.com/photo-1465101162946-4377e57745c3?q=80&w=900&auto=format&fit=crop" alt="Galaxy and stars in deep space">
            <span class="badge badge-intermediate card-badge">Intermediate</span>
            <div class="card-price">100 <span>MAD</span></div>
          </div>
          <div class="card-body">
            <div class="card-meta-top">
              <span class="card-type">Planet Observation</span>
              <span class="badge badge-available">Available</span>
            </div>
            <h3 class="card-title"><a href="session-details.php">Mars &amp; The Red Sky</a></h3>
            <div class="card-info">
              <div class="card-info-item"><span class="icon">📅</span><span>May 8, 2026 &bull; 9:00 PM</span></div>
              <div class="card-info-item"><span class="icon">⏱</span><span>100 minutes</span></div>
              <div class="card-info-item"><span class="icon">👥</span><span>Min. age: 10 years</span></div>
            </div>
            <div class="card-tags">
              <span class="tag">Planets</span><span class="tag">Mars</span><span class="tag">Family</span>
            </div>
            <div class="card-footer">
              <p class="spots"><strong>12</strong> places left</p>
              <a class="btn btn-outline btn-sm" href="session-details.php">View Details</a>
            </div>
          </div>
        </article>

        <!-- Session 6 -->
        <article class="session-card">
          <div class="card-image">
            <img src="https://images.unsplash.com/photo-1454789548928-9efd52dc4031?q=80&w=900&auto=format&fit=crop" alt="Astronaut view of space and stars">
            <span class="badge badge-beginner card-badge">Beginner</span>
            <div class="card-price">90 <span>MAD</span></div>
          </div>
          <div class="card-body">
            <div class="card-meta-top">
              <span class="card-type">Moon Observation</span>
              <span class="badge badge-full">Full</span>
            </div>
            <h3 class="card-title"><a href="session-details.php">Full Moon &amp; Constellations</a></h3>
            <div class="card-info">
              <div class="card-info-item"><span class="icon">📅</span><span>May 14, 2026 &bull; 8:30 PM</span></div>
              <div class="card-info-item"><span class="icon">⏱</span><span>90 minutes</span></div>
              <div class="card-info-item"><span class="icon">👥</span><span>Min. age: 8 years</span></div>
            </div>
            <div class="card-tags">
              <span class="tag">Moon</span><span class="tag">Constellations</span><span class="tag">Guided</span>
            </div>
            <div class="card-footer">
              <p class="spots full"><strong>0</strong> places left</p>
              <a class="btn btn-outline btn-sm" href="session-details.php">View Details</a>
            </div>
          </div>
        </article>
      </div>

      <nav class="pagination" aria-label="Pagination">
        <a class="page-link disabled" href="#" aria-label="Previous page">&laquo;</a>
        <a class="page-link active" href="#" aria-current="page">1</a>
        <a class="page-link" href="#">2</a>
        <a class="page-link" href="#">3</a>
        <a class="page-link" href="#" aria-label="Next page">&raquo;</a>
      </nav>
    </div>
  </section>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a class="logo" href="index.php"><span class="logo-icon" aria-hidden="true">✦</span><span class="logo-text">Astro<span>Night</span></span></a>
          <p>An astronomical observatory association dedicated to sharing the wonder of the night sky through guided observations, workshops, and unforgettable cosmic experiences.</p>
          <div class="social-links"><a class="social-link" href="#" aria-label="Facebook">f</a><a class="social-link" href="#" aria-label="Instagram">ig</a><a class="social-link" href="#" aria-label="X">x</a><a class="social-link" href="#" aria-label="YouTube">yt</a></div>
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
