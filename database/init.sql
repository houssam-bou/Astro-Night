CREATE TABLE IF NOT EXISTS seances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    description TEXT,
    date_seance DATETIME NOT NULL,
    capacite INT NOT NULL,
    prix DECIMAL(8,2) NOT NULL DEFAULT 0,
    niveau VARCHAR(30) NOT NULL DEFAULT 'debutant',
    age_minimum INT NOT NULL DEFAULT 0,
    categorie VARCHAR(30) NOT NULL ,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO seances (titre, description, date_seance, capacite, prix, niveau, age_minimum, categorie) VALUES
('Découverte de la Lune', 'Observation des cratères au télescope.', '2027-01-10 20:00:00', 20, 50.00, 'debutant', 6, 'observation'),
('Initiation à l''astrophotographie', 'Photographier les planètes avec un reflex.', '2027-01-17 21:00:00', 10, 120.00, 'intermediaire', 12, 'astrophotographie'),
('Soirée enfants : les constellations', 'Atelier ludique et observation à l''œil nu.', '2027-01-24 19:00:00', 25, 30.00, 'debutant', 5, 'atelier'),
('Observation de Saturne et ses anneaux', 'Séance dédiée à l''observation de Saturne au télescope.', '2027-02-05 20:30:00', 18, 60.00, 'debutant', 8, 'observation'),
('Chasse aux nébuleuses', 'Repérage et observation des objets du ciel profond.', '2027-02-12 21:30:00', 12, 95.00, 'avance', 14, 'observation'),
('Atelier : lire une carte du ciel', 'Apprendre à s''orienter et reconnaître les étoiles majeures.', '2027-02-19 19:30:00', 22, 40.00, 'debutant', 7, 'atelier'),
('Les secrets de la Voie Lactée', 'Exposé suivi d''une observation de notre galaxie.', '2027-02-26 22:00:00', 15, 75.00, 'intermediaire', 10, 'theorie'),
('Nuit des étoiles filantes', 'Observation des météores et explication du phénomène.', '2027-03-06 21:00:00', 30, 35.00, 'debutant', 6, 'observation'),
('Réglage et collimation de télescope', 'Atelier pratique pour optimiser son matériel d''observation.', '2027-03-14 18:30:00', 8, 110.00, 'avance', 15, 'atelier'),
('Exploration de Jupiter et ses lunes', 'Suivi des satellites galiléens et de la Grande Tache Rouge.', '2027-03-21 20:00:00', 16, 65.00, 'debutant', 8, 'observation'),
('Astrophotographie du ciel profond', 'Techniques de pose longue et traitement d''image.', '2027-03-28 21:30:00', 10, 150.00, 'avance', 16, 'astrophotographie'),
('Mythologie et constellations d''hiver', 'Histoires anciennes autour des figures célestes.', '2027-04-04 19:00:00', 25, 45.00, 'debutant', 5, 'theorie'),
('Observation des galaxies lointaines', 'Utilisation d''instruments puissants pour explorer l''univers.', '2027-04-11 22:00:00', 12, 85.00, 'intermediaire', 12, 'observation'),
('Observation de l''éclipse partielle', 'Suivi sécurisé du phénomène avec filtres solaires adaptés.', '2027-04-18 14:00:00', 20, 55.00, 'debutant', 7, 'observation'),
('Initiation à la spectroscopie stellaire', 'Analyser la lumière des étoiles pour découvrir leur composition.', '2027-04-25 21:00:00', 10, 130.00, 'avance', 15, 'theorie'),
('Observation de Mars et de ses calottes polaires', 'Séance consacrée à la planète rouge et à ses détails de surface.', '2027-05-09 21:00:00', 16, 60.00, 'debutant', 8, 'observation'),
('Atelier : choisir son premier télescope', 'Comparatif des différents instruments et conseils pratiques avant l''achat.', '2027-05-16 18:30:00', 20, 35.00, 'debutant', 10, 'atelier'),
('Photographie de la Lune au smartphone', 'Astuces et adaptateurs pour réussir vos clichés avec un téléphone.', '2027-05-02 20:30:00', 18, 40.00, 'debutant', 6, 'astrophotographie');


