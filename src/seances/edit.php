<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/validation.php';

// 1. Récupérer et vérifier l'identifiant
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

// 2. Charger la séance existante
$stmt = $pdo->prepare('SELECT * FROM seances WHERE id = :id');
$stmt->execute([':id' => $id]);
$seance = $stmt->fetch();

if (!$seance) {
    $_SESSION['flash'] = 'Séance introuvable.';
    header('Location: index.php');
    exit;
}

$errors = [];
// Valeurs initiales du formulaire = valeurs en base
$old = [
    'titre'       => (string) ($seance['titre'] ?? ''),
    'description' => (string) ($seance['description'] ?? ''),
    'date_seance' => date('Y-m-d\TH:i', strtotime($seance['date_seance'])),
    'capacite'    => (string) $seance['capacite'],
    'prix'        => (string) $seance['prix'],
    'niveau'      => (string) ($seance['niveau'] ?? 'debutant'),
    'age_minimum' => (string) ($seance['age_minimum'] ?? '0'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($old) as $champ) {
        $old[$champ] = trim($_POST[$champ] ?? '');
    }

    $errors = validerSeance($old);

    if (empty($errors)) {
        $sql = 'UPDATE seances
                SET titre = :titre, description = :description, date_seance = :date_seance,
                    capacite = :capacite, prix = :prix, niveau = :niveau, age_minimum = :age_minimum
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'       => $old['titre'],
            ':description' => $old['description'],
            ':date_seance' => date('Y-m-d H:i:s', strtotime($old['date_seance'])),
            ':capacite'    => (int) $old['capacite'],
            ':prix'        => (float) $old['prix'],
            ':niveau'      => $old['niveau'],
            ':age_minimum' => (int) $old['age_minimum'],
            ':id'          => $id,
        ]);

        $_SESSION['flash'] = 'La séance a été modifiée avec succès.';
        header('Location: index.php');
        exit;
    }
}

$libelleBouton = 'Mettre à jour';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier une séance - AstroNight</title>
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
                    <h1 class="form-title" id="form-title">Modifier une séance</h1>
                    <p class="form-subtitle">Mettez à jour les informations de la séance dans le programme AstroNight.</p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="form-errors" role="alert" aria-live="polite">
                        <?php foreach ($errors as $error): ?>
                            <p><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php require __DIR__ . '/form.php'; ?>
            </section>
        </div>
    </main>
</body>
</html>
