# AstroNight — Frontend UI

A static frontend (HTML5 + CSS3 only) for **AstroNight**, an astronomical observatory association web application. This project delivers the visitor-facing (front office) and admin (back office) interfaces, ready for future integration with procedural PHP and MySQL.

## Project structure (respects the requested architecture)

```text
astronight/
├── docker-compose.yml
├── Dockerfile                (to be added for PHP integration)
├── database/
│   └── init.sql              (placeholder for future schema)
├── src/
│   ├── config/
│   │   └── database.php      (placeholder for future DB config)
│   ├── assets/
│   │   ├── css/
│   │   │   ├── style.css
│   │   │   ├── admin.css
│   │   │   └── responsive.css
│   │   ├── images/
│   │   └── icons/
│   ├── admin/
│   │   ├── dashboard.html
│   │   ├── sessions.html
│   │   ├── add-session.html
│   │   ├── edit-session.html
│   │   ├── activity-types.html
│   │   ├── tags.html
│   │   ├── reservations.html
│   │   └── visitors.html
│   ├── seances/              (reserved for future PHP CRUD)
│   │   ├── index.php
│   │   ├── create.php
│   │   ├── edit.php
│   │   ├── delete.php
│   │   ├── _form.php
│   │   └── _validation.php
│   ├── index.html
│   ├── program.html
│   ├── session-details.html
│   ├── reservation.html
│   ├── about.html
│   └── contact.html
└── README.md
```

## Diagrame

   [Astro Diagrame](/astro-diagrame/diagrame-astro.png)

## Pages

### Front office (visitor)
- `src/index.html` — Home (hero, upcoming sessions, categories, why us, CTA, footer)
- `src/program.html` — Program listing with visual filters and pagination
- `src/session-details.html` — Session detail page with booking sidebar
- `src/reservation.html` — Reservation/cart summary (static)
- `src/about.html` — About, mission/vision, team, gallery
- `src/contact.html` — Contact info, form (placeholder), map placeholder

### Back office (admin)
- `src/admin/dashboard.html` — Stats, recent reservations, chart placeholder, quick actions
- `src/admin/sessions.html` — Sessions table with actions
- `src/admin/add-session.html` — Add session form
- `src/admin/edit-session.html` — Edit session form (pre-filled sample)
- `src/admin/activity-types.html` — Activity types management
- `src/admin/tags.html` — Tags management
- `src/admin/reservations.html` — Reservations management
- `src/admin/visitors.html` — Visitors management (auth bonus UI)

## Design
- Dark astronomical theme (navy palette, indigo/cyan/purple accents)
- Google Font: Poppins
- Responsive layout (desktop, tablet, mobile) using Flexbox, Grid, and media queries
- CSS-only interactions (hover, transitions, responsive nav toggle)
- No JavaScript, no PHP, no database, no external CSS frameworks

## How to view
Open `src/index.html` in a browser, or serve the `src/` folder with any static server.

Example:
```bash
cd src
python3 -m http.server 8000
# then visit http://localhost:8000
```

## Notes for PHP/MySQL integration
- Forms and action buttons are visual placeholders.
- The `src/seances/` directory is reserved for the future procedural PHP CRUD.
- `src/config/database.php` and `database/init.sql` are placeholders for the next phase.
- Docker compose is present at the project root; adjust volumes/paths when wiring PHP.
