<?php
session_start();
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query('SELECT * FROM seances ORDER BY date_seance ASC');
$seances = $stmt->fetchAll();

// Message flash (confirmation après ajout, modification, suppression)
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="AstroNight - Discover astronomical observation sessions, planet nights, astrophotography workshops, and family-friendly astronomy experiences.">
  <title>AstroNight | Explore the Universe, One Night at a Time</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/../assets/css/style.css">
  <link rel="stylesheet" href="/../assets/css/admin.css">
  <link rel="stylesheet" href="/../assets/css/responsive.css">
</head>
<body>
  <!-- Header -->
  <header class="site-header">
    <div class="container">
      <nav class="navbar" aria-label="Primary navigation">
        <a class="logo" href="index.php" aria-label="AstroNight home">
          <span class="logo-icon" aria-hidden="true">✦</span>
          <span class="logo-text">Astro<span>Night</span></span>
        </a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Toggle navigation menu">
        <label for="nav-toggle" class="nav-toggle-label" aria-hidden="true">
          <span></span>
          <span></span>
          <span></span>
        </label>

        <ul class="nav-links">
          <li><a href="index.php" class="active">Home</a></li>
          <li><a href="program.php">Observation Program</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>

        <div class="nav-actions">
          <a class="btn btn-primary btn-sm" href="reservation.php">Reservation</a>
        </div>
      </nav>
    </div>
  </header>

  <!-- Hero -->
  <section class="hero" aria-label="Introduction">
    <div class="hero-bg">
      <img src="https://images.unsplash.com/photo-1462331940025-496dfbfc7564?q=80&w=1920&auto=format&fit=crop" alt="Starry night sky over mountains">
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-stars" aria-hidden="true"></div>
    <div class="hero-orb orb-1" aria-hidden="true"></div>
    <div class="hero-orb orb-2" aria-hidden="true"></div>
    <div class="hero-orb orb-3" aria-hidden="true"></div>

    <div class="container">
      <div class="hero-content">
        <p class="hero-kicker"><span class="dot" aria-hidden="true"></span>Morocco's Premier Astronomical Observatory</p>
        <h1>Explore the Universe, <span class="highlight">One Night at a Time.</span></h1>
        <p class="hero-description">
          Join AstroNight for unforgettable stargazing sessions, guided planet observations, and hands-on astronomy workshops. Discover the beauty of the cosmos with expert facilitators and professional equipment.
        </p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="program.php">Discover the Program</a>
          <a class="btn btn-secondary" href="reservation.php">Book Your Experience</a>
        </div>
        <div class="hero-stats">
          <div class="stat-item">
            <span class="stat-value">1,200+</span>
            <span class="stat-label">Visitors Welcomed</span>
          </div>
          <div class="stat-item">
            <span class="stat-value">50+</span>
            <span class="stat-label">Nights per Year</span>
          </div>
          <div class="stat-item">
            <span class="stat-value">4.9/5</span>
            <span class="stat-label">Visitor Rating</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Upcoming Sessions -->
  <section class="section" id="upcoming-sessions">
    <div class="container">
      <div class="section-header">
        <p class="section-kicker">Observation Program</p>
        <h2 class="section-title">Upcoming Observation Nights</h2>
        <p class="section-subtitle">Choose your next cosmic adventure. From lunar discoveries to deep-sky photography, there is a night for every curious mind.</p>
      </div>

      <div class="sessions-grid">
        <!-- Card 1 -->
        <article class="session-card">
          <div class="card-image">
            <img src="https://images.unsplash.com/photo-1532693322450-2cb5c511067d?q=80&w=900&auto=format&fit=crop" alt="Close-up view of the moon in the night sky">
            <span class="badge badge-beginner card-badge">Beginner</span>
            <div class="card-price">80 <span>MAD</span></div>
          </div>
          <div class="card-body">
            <div class="card-meta-top">
              <span class="card-type">Moon Observation</span>
            </div>
            <h3 class="card-title"><a href="session-details.php">Moon Discovery</a></h3>
            <div class="card-info">
              <div class="card-info-item"><span class="icon" aria-hidden="true">📅</span><span>April 12, 2026 &bull; 8:00 PM</span></div>
              <div class="card-info-item"><span class="icon" aria-hidden="true">⏱</span><span>90 minutes</span></div>
              <div class="card-info-item"><span class="icon" aria-hidden="true">👥</span><span>Min. age: 8 years</span></div>
            </div>
            <div class="card-tags">
              <span class="tag">Moon</span>
              <span class="tag">Family</span>
              <span class="tag">Telescope</span>
            </div>
            <div class="card-footer">
              <p class="spots"><strong>14</strong> places left</p>
              <a class="btn btn-outline btn-sm" href="session-details.php">View Details</a>
            </div>
          </div>
        </article>

        <!-- Card 2 -->
        <article class="session-card">
          <div class="card-image">
            <img src="https://images.unsplash.com/photo-1614732414444-096e5f1122d5?q=80&w=900&auto=format&fit=crop" alt="Planet Saturn with rings in space">
            <span class="badge badge-intermediate card-badge">Intermediate</span>
            <div class="card-price">120 <span>MAD</span></div>
          </div>
          <div class="card-body">
            <div class="card-meta-top">
              <span class="card-type">Planet Observation</span>
            </div>
            <h3 class="card-title"><a href="session-details.php">Jupiter and Saturn Night</a></h3>
            <div class="card-info">
              <div class="card-info-item"><span class="icon" aria-hidden="true">📅</span><span>April 18, 2026 &bull; 9:30 PM</span></div>
              <div class="card-info-item"><span class="icon" aria-hidden="true">⏱</span><span>120 minutes</span></div>
              <div class="card-info-item"><span class="icon" aria-hidden="true">👥</span><span>Min. age: 12 years</span></div>
            </div>
            <div class="card-tags">
              <span class="tag">Planets</span>
              <span class="tag">Deep Sky</span>
              <span class="tag">Guided</span>
            </div>
            <div class="card-footer">
              <p class="spots low"><strong>5</strong> places left</p>
              <a class="btn btn-outline btn-sm" href="session-details.php">View Details</a>
            </div>
          </div>
        </article>

        <!-- Card 3 -->
        <article class="session-card">
          <div class="card-image">
            <img src="https://images.unsplash.com/photo-1419242902214-272b3f66ee7a?q=80&w=900&auto=format&fit=crop" alt="Milky Way galaxy over a dark landscape">
            <span class="badge badge-advanced card-badge">Advanced</span>
            <div class="card-price">180 <span>MAD</span></div>
          </div>
          <div class="card-body">
            <div class="card-meta-top">
              <span class="card-type">Astrophotography</span>
            </div>
            <h3 class="card-title"><a href="session-details.php">Introduction to Astrophotography</a></h3>
            <div class="card-info">
              <div class="card-info-item"><span class="icon" aria-hidden="true">📅</span><span>April 25, 2026 &bull; 7:30 PM</span></div>
              <div class="card-info-item"><span class="icon" aria-hidden="true">⏱</span><span>180 minutes</span></div>
              <div class="card-info-item"><span class="icon" aria-hidden="true">👥</span><span>Min. age: 16 years</span></div>
            </div>
            <div class="card-tags">
              <span class="tag">Photography</span>
              <span class="tag">Night Sky</span>
              <span class="tag">Workshop</span>
            </div>
            <div class="card-footer">
              <p class="spots"><strong>9</strong> places left</p>
              <a class="btn btn-outline btn-sm" href="session-details.php">View Details</a>
            </div>
          </div>
        </article>

        <!-- Card 4 -->
        <article class="session-card">
          <div class="card-image">
            <img src="https://images.unsplash.com/photo-1444703686981-a3abbc4d4fe3?q=80&w=900&auto=format&fit=crop" alt="Starry sky inspiring wonder and curiosity">
            <span class="badge badge-beginner card-badge">Beginner</span>
            <div class="card-price">60 <span>MAD</span></div>
          </div>
          <div class="card-body">
            <div class="card-meta-top">
              <span class="card-type">Children's Workshop</span>
            </div>
            <h3 class="card-title"><a href="session-details.php">Little Astronomers Workshop</a></h3>
            <div class="card-info">
              <div class="card-info-item"><span class="icon" aria-hidden="true">📅</span><span>May 2, 2026 &bull; 5:00 PM</span></div>
              <div class="card-info-item"><span class="icon" aria-hidden="true">⏱</span><span>60 minutes</span></div>
              <div class="card-info-item"><span class="icon" aria-hidden="true">👥</span><span>Min. age: 6 years</span></div>
            </div>
            <div class="card-tags">
              <span class="tag">Kids</span>
              <span class="tag">Educational</span>
              <span class="tag">Fun</span>
            </div>
            <div class="card-footer">
              <p class="spots"><strong>18</strong> places left</p>
              <a class="btn btn-outline btn-sm" href="session-details.php">View Details</a>
            </div>
          </div>
        </article>
      </div>

      <div style="text-align: center; margin-top: 2.75rem;">
        <a class="btn btn-primary" href="program.php">View All Sessions</a>
      </div>
    </div>
  </section>

  <!-- Activity Categories -->
  <section class="section section-alt" id="categories">
    <div class="container">
      <div class="section-header">
        <p class="section-kicker">Our Activities</p>
        <h2 class="section-title">Find the Experience Made for You</h2>
        <p class="section-subtitle">Whether you are a curious beginner or a passionate sky watcher, AstroNight offers a variety of celestial experiences.</p>
      </div>

      <div class="categories-grid">
        <a class="category-card" href="program.php">
          <img src="https://images.unsplash.com/photo-1522030299830-16b8d3d049fe?q=80&w=900&auto=format&fit=crop" alt="The moon glowing in a dark sky">
          <div class="category-overlay"></div>
          <div class="category-content">
            <div class="category-icon" aria-hidden="true">☾</div>
            <h3>Moon Discovery</h3>
            <p>Observe craters, seas, and lunar landscapes through our telescopes.</p>
            <span class="category-link">Explore sessions &rarr;</span>
          </div>
        </a>

        <a class="category-card" href="program.php">
          <img src="https://images.unsplash.com/photo-1614313913007-2b4ae8ce32d6?q=80&w=900&auto=format&fit=crop" alt="Planet Jupiter seen from space">
          <div class="category-overlay"></div>
          <div class="category-content">
            <div class="category-icon" aria-hidden="true">🪐</div>
            <h3>Planet Observation</h3>
            <p>Witness the beauty of Jupiter, Saturn, and other planets up close.</p>
            <span class="category-link">Explore sessions &rarr;</span>
          </div>
        </a>

        <a class="category-card" href="program.php">
          <img src="https://images.unsplash.com/photo-1502134249126-9f3755a50d78?q=80&w=900&auto=format&fit=crop" alt="Milky Way over a mountain landscape">
          <div class="category-overlay"></div>
          <div class="category-content">
            <div class="category-icon" aria-hidden="true">📷</div>
            <h3>Astrophotography</h3>
            <p>Learn to capture stunning images of stars, nebulae, and the Milky Way.</p>
            <span class="category-link">Explore sessions &rarr;</span>
          </div>
        </a>

        <a class="category-card" href="program.php">
          <img src="https://images.unsplash.com/photo-1470813740244-df37b8c1edcb?q=80&w=900&auto=format&fit=crop" alt="A magical starry night landscape">
          <div class="category-overlay"></div>
          <div class="category-content">
            <div class="category-icon" aria-hidden="true">✦</div>
            <h3>Children's Workshops</h3>
            <p>Fun and educational astronomy activities designed for young explorers.</p>
            <span class="category-link">Explore sessions &rarr;</span>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- Why Choose AstroNight -->
  <section class="section" id="why-us">
    <div class="container">
      <div class="section-header">
        <p class="section-kicker">Why AstroNight</p>
        <h2 class="section-title">A Stellar Experience Awaits</h2>
        <p class="section-subtitle">We combine passion, expertise, and quality equipment to make every night under the stars unforgettable.</p>
      </div>

      <div class="features-grid">
        <article class="feature-card">
          <div class="feature-icon" aria-hidden="true">🔭</div>
          <h3>Professional Equipment</h3>
          <p>Observe the cosmos with high-quality telescopes and optical instruments maintained by our team for the clearest views.</p>
        </article>

        <article class="feature-card">
          <div class="feature-icon" aria-hidden="true">🌟</div>
          <h3>Experienced Facilitators</h3>
          <p>Our passionate astronomy guides share knowledge in a friendly and accessible way, making every session engaging.</p>
        </article>

        <article class="feature-card">
          <div class="feature-icon" aria-hidden="true">👨‍👩‍👧‍👦</div>
          <h3>Activities for All Ages</h3>
          <p>From children's workshops to advanced astrophotography nights, we offer experiences tailored to every level and age.</p>
        </article>

        <article class="feature-card">
          <div class="feature-icon" aria-hidden="true">✨</div>
          <h3>Unique Experiences</h3>
          <p>Create lasting memories under the stars with carefully curated sessions in a warm, inspiring observatory atmosphere.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- CTA Banner -->
  <section class="cta-banner">
    <div class="cta-banner-bg">
      <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?q=80&w=1920&auto=format&fit=crop" alt="Starry night sky above snowy mountains">
    </div>
    <div class="cta-banner-overlay"></div>
    <div class="container">
      <div class="cta-banner-content">
        <div>
          <p class="section-kicker">Ready for Lift Off?</p>
          <h2>Book Your Night Under the Stars</h2>
          <p>Reserve your place for an upcoming observation session and let the universe surprise you.</p>
        </div>
        <a class="btn btn-primary" href="reservation.php">Reserve Your Spot</a>
      </div>
    </div>
  </section>
    <h1>Séances</h1>

    <?php if ($flash): ?>
        <p class="message"><?= htmlspecialchars($flash) ?></p>
    <?php endif; ?>

    <a href="create.php">+ Ajouter une séance</a>

    <?php if (empty($seances)): ?>
        <p>Aucune séance pour le moment.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Date</th>
                    <th>Capacité</th>
                    <th>Prix</th>
                    <th>Niveau</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($seances as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['titre']) ?></td>
                        <td><?= htmlspecialchars($s['date_seance']) ?></td>
                        <td><?= (int) $s['capacite'] ?></td>
                        <td><?= number_format($s['prix'], 2) ?> DH</td>
                        <td><?= htmlspecialchars($s['niveau']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= (int) $s['id'] ?>">Modifier</a>
                            <!-- Le bouton supprimer sera ajouté à l'étape 6 -->
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a class="logo" href="index.php">
            <span class="logo-icon" aria-hidden="true">✦</span>
            <span class="logo-text">Astro<span>Night</span></span>
          </a>
          <p>An astronomical observatory association dedicated to sharing the wonder of the night sky through guided observations, workshops, and unforgettable cosmic experiences.</p>
          <div class="social-links">
            <a class="social-link" href="#" aria-label="Facebook">f</a>
            <a class="social-link" href="#" aria-label="Instagram">ig</a>
            <a class="social-link" href="#" aria-label="X">x</a>
            <a class="social-link" href="#" aria-label="YouTube">yt</a>
          </div>
        </div>

        <div class="footer-col">
          <h4>Navigation</h4>
          <ul class="footer-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="program.php">Observation Program</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="reservation.php">Reservation</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Activities</h4>
          <ul class="footer-links">
            <li><a href="program.php">Moon Discovery</a></li>
            <li><a href="program.php">Planet Observation</a></li>
            <li><a href="program.php">Astrophotography</a></li>
            <li><a href="program.php">Children's Workshops</a></li>
            <li><a href="admin/dashboard.php">Admin Area</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Contact</h4>
          <ul class="footer-contact-list">
            <li class="footer-contact-item">
              <span class="icon" aria-hidden="true">📍</span>
              <span>Oukaimeden Observatory Road,<br>Marrakech-Safi, Morocco</span>
            </li>
            <li class="footer-contact-item">
              <span class="icon" aria-hidden="true">✉</span>
              <span>contact@astronight.ma</span>
            </li>
            <li class="footer-contact-item">
              <span class="icon" aria-hidden="true">☎</span>
              <span>+212 5 24 00 00 00</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; 2026 AstroNight. All rights reserved.</p>
        <div class="footer-bottom-links">
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Use</a>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>
