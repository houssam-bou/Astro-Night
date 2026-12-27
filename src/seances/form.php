<?php


require __DIR__ . '/../config/database.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Formulaire de séance - AstroNight</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/form.css">
</head>
<body>
  <main class="form-page">
    <div class="form-shell">
      <a class="form-back" href="index.php">← Retour aux séances</a>

      <section class="form-card" aria-labelledby="form-title">
        <div class="form-header">
          <span class="form-kicker">Gestion des séances</span>
          <h1 class="form-title" id="form-title">Créer une séance</h1>
          <p class="form-subtitle">Renseignez les informations de la séance pour l’ajouter au programme AstroNight.</p>
        </div>

        <form class="seance-form" method="POST" action="">
          <div class="form-grid">
            <div class="field field-full">
              <label for="titre">Titre <span aria-hidden="true">*</span></label>
              <input type="text" id="titre" name="titre"
                     value="<?= htmlspecialchars($old['titre'] ?? '') ?>"
                     required maxlength="150" placeholder="Ex. : Nuit des Perséides">
            </div>

            <div class="field field-full">
              <label for="description">Description</label>
              <textarea id="description" name="description"
                        placeholder="Décrivez le déroulé, le lieu et les points forts de la séance..."><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
              <p class="field-hint">Optionnel, mais recommandé pour informer les participants.</p>
            </div>

            <div class="field">
              <label for="date_seance">Date et heure <span aria-hidden="true">*</span></label>
              <input type="datetime-local" id="date_seance" name="date_seance"
                     value="<?= htmlspecialchars($old['date_seance'] ?? '') ?>" required>
            </div>

            <div class="field">
              <label for="capacite">Capacité <span aria-hidden="true">*</span></label>
              <input type="number" id="capacite" name="capacite" min="1"
                     value="<?= htmlspecialchars($old['capacite'] ?? '') ?>"
                     required placeholder="Ex. : 20">
            </div>

            <div class="field">
              <label for="prix">Prix (DH) <span aria-hidden="true">*</span></label>
              <input type="number" id="prix" name="prix" min="0" step="0.01"
                     value="<?= htmlspecialchars($old['prix'] ?? '') ?>"
                     required placeholder="Ex. : 150.00">
            </div>

            <div class="field">
              <label for="niveau">Niveau</label>
              <select id="niveau" name="niveau">
                <option value="debutant" <?= ($old['niveau'] ?? 'debutant') === 'debutant' ? 'selected' : '' ?>>Débutant</option>
                <option value="intermediaire" <?= ($old['niveau'] ?? '') === 'intermediaire' ? 'selected' : '' ?>>Intermédiaire</option>
                <option value="avance" <?= ($old['niveau'] ?? '') === 'avance' ? 'selected' : '' ?>>Avancé</option>
              </select>
            </div>

            <div class="field">
              <label for="age_minimum">Âge minimum</label>
              <input type="number" id="age_minimum" name="age_minimum" min="0"
                     value="<?= htmlspecialchars($old['age_minimum'] ?? '0') ?>" placeholder="0">
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-submit">Enregistrer</button>
            <a href="index.php" class="btn-cancel">Annuler</a>
          </div>
        </form>
      </section>
    </div>
  </main>
</body>
</html>
