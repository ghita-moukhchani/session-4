<?php
$taches = [
    ['id' => 1, 'titre' => 'Créer la structure HTML', 'description' => 'Réaliser la structure HTML de la page d\'accueil.', 'date_limite' => '2026-11-15', 'priorite' => 'Haute', 'terminee' => true],
    ['id' => 2, 'titre' => 'Intégrer les styles CSS', 'description' => 'Appliquer les couleurs et les espacements.', 'date_limite' => '2026-11-17', 'priorite' => 'Moyenne', 'terminee' => false],
    ['id' => 3, 'titre' => 'Créer les fonctions PHP', 'description' => 'Organiser les traitements de la Todo List.', 'date_limite' => '2026-11-10', 'priorite' => 'Haute', 'terminee' => true],
    ['id' => 4, 'titre' => 'Tester l\'application', 'description' => 'Vérifier le bon fonctionnement et corriger les erreurs.', 'date_limite' => '2026-11-20', 'priorite' => 'Basse', 'terminee' => false],
    ['id' => 5, 'titre' => 'Préparer la collection des tâches', 'description' => 'Créer un tableau multidimensionnel avec 8 tâches.', 'date_limite' => '2026-11-12', 'priorite' => 'Moyenne', 'terminee' => true],
    ['id' => 6, 'titre' => 'Afficher les statistiques', 'description' => 'Calculer et afficher le total, les tâches terminées et non terminées.', 'date_limite' => '2026-11-21', 'priorite' => 'Haute', 'terminee' => false],
    ['id' => 7, 'titre' => 'Organiser les fichiers du projet', 'description' => 'Créer un dossier pour le projet et y placer les fichiers (index.php, index.css).', 'date_limite' => '2026-11-22', 'priorite' => 'Basse', 'terminee' => false],
    ['id' => 8, 'titre' => 'Vérifier l\'affichage des tâches', 'description' => 'Tester tous les cas (terminée et non terminée) et corriger le style.', 'date_limite' => '2026-11-24', 'priorite' => 'Moyenne', 'terminee' => false],
];

$totalTaches = count($taches);
$tachesTerminees = 0;

foreach ($taches as $tache) {
    if ($tache['terminee'] === true) {
        $tachesTerminees++;
    }
}
$tachesRestantes = $totalTaches - $tachesTerminees;

function formaterDate($date) {
    $dt = DateTime::createFromFormat('Y-m-d', $date);
    return $dt ? $dt->format('d/m/Y') : $date;
}

function limiterDescription($texte, $max = 80) {
    if (mb_strlen($texte, 'UTF-8') > $max) {
        return mb_substr($texte, 0, $max, 'UTF-8') . '...';
    }
    return $texte;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Todo List</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<div class="container">

    <header class="app-header">
        <div class="header-title-wrap">
            <div class="header-icon-box"><i data-lucide="list-todo"></i></div>
            <div>
                <h1>Ma Todo List</h1>
                <p class="subtitle">Gérez et suivez vos tâches quotidiennes</p>
            </div>
        </div>
    </header>

    <!-- Les trois cartes -->
    <section class="stats-grid">
        <div class="stat-card stat-total">
            <div class="stat-icon"><i data-lucide="layers"></i></div>
            <div>
                <div class="stat-label">Total</div>
                <div class="stat-number"><?= $totalTaches ?></div>
                <div class="stat-unit">tâches</div>
            </div>
        </div>
        <div class="stat-card stat-done">
            <div class="stat-icon"><i data-lucide="circle-check"></i></div>
            <div>
                <div class="stat-label">Terminées</div>
                <div class="stat-number"><?= $tachesTerminees ?></div>
                <div class="stat-unit">tâches</div>
            </div>
        </div>
        <div class="stat-card stat-pending">
            <div class="stat-icon"><i data-lucide="clock"></i></div>
            <div>
                <div class="stat-label">Non terminées</div>
                <div class="stat-number"><?= $tachesRestantes ?></div>
                <div class="stat-unit">tâches</div>
            </div>
        </div>
    </section>

    <!-- Liste des tâches -->
    <section class="tasks-section">
        <div class="section-heading">
            <i data-lucide="list"></i>
            <h2>Liste des tâches</h2>
        </div>

        <div class="tasks-list">
            <?php foreach ($taches as $tache): ?>
                <?php
                $estTerminee = $tache['terminee'];
                $etatTexte = $estTerminee ? 'Terminée' : 'À faire';
                $prioriteClass = strtolower($tache['priorite']); // haute, moyenne, basse
                ?>
                <article class="task-card <?= $estTerminee ? 'is-completed' : 'is-pending' ?>">
                    <div class="task-left">
                        <span class="task-status-icon">
                            <i data-lucide="<?= $estTerminee ? 'square-check' : 'square' ?>"></i>
                        </span>
                        <div>
                            <h3 class="task-title"><?= htmlspecialchars($tache['titre']) ?></h3>
                            <p class="task-desc"><?= htmlspecialchars(limiterDescription($tache['description'])) ?></p>
                        </div>
                    </div>

                    <div class="task-right">
                        <span class="badge prio-<?= $prioriteClass ?>"><?= htmlspecialchars($tache['priorite']) ?></span>
                        <span class="badge <?= $estTerminee ? 'status-done' : 'status-todo' ?>"><?= $etatTexte ?></span>
                        <span class="task-date">
                            <i data-lucide="calendar"></i>
                            <?= formaterDate($tache['date_limite']) ?>
                        </span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

</div>

<script>
    lucide.createIcons();
</script>
</body>
</html>