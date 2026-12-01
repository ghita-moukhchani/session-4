<?php
   $taches= [
    [
      'id' => 1,
      'titre' => 'créer la structure HTML',
      'description' =>  'Réaliser la structure html de lapage d\'accueil',
      'date_limite' => '2026-11-15' ,
      'priorite' => 'haute',
      'terminee'=> true,
    ] ,
     [
        'id' => 2,
        'titre' => 'Intégrer les styles CSS',
        'description' => 'Appliquer les couleurs et les espacements.',
        'date_limite' => '2026-11-17',
        'priorite' => 'Moyenne',
        'terminee' => false,
    ],
    [
        'id' => 3,
        'titre' => 'Créer les fonctions PHP',
        'description' => 'Organiser les traitements de la Todo List.',
        'date_limite' => '2026-11-10',
        'priorite' => 'Haute',
        'terminee' => true,
    ],
    [
        'id' => 4,
        'titre' => 'Tester l\'application',
        'description' => 'Vérifier le bon fonctionnement et corriger les erreurs.',
        'date_limite' => '2026-11-20',
        'priorite' => 'Basse',
        'terminee' => false,
    ],
    [
        'id' => 5,
        'titre' => 'Préparer la collection des tâches',
        'description' => 'Créer un tableau multidimensionnel avec 8 tâches.',
        'date_limite' => '2026-11-12',
        'priorite' => 'Moyenne',
        'terminee' => true,
    ],
    [
        'id' => 6,
        'titre' => 'Afficher les statistiques',
        'description' => 'Calculer et afficher le total, les tâches terminées et non terminées.',
        'date_limite' => '2026-11-21',
        'priorite' => 'Haute',
        'terminee' => false,
    ],
    [
        'id' => 7,
        'titre' => 'Organiser les fichiers du projet',
        'description' => 'Créer un dossier pour le projet et y placer les fichiers (index.php, style.css).',
        'date_limite' => '2026-11-22',
        'priorite' => 'Basse',
        'terminee' => false,
    ],
    [
        'id' => 8,
        'titre' => 'Vérifier l\'affichage des tâches',
        'description' => 'Tester tous les cas (terminée et non terminée) et corriger le style.',
        'date_limite' => '2026-11-24',
        'priorite' => 'Moyenne',
        'terminee' => false,
    ],
];
     $totalTaches =count($taches);
     $tachesTerminees =0 ;

           foreach($taches as $tache) {
            if ($tache ['terminee']===true) {
                $tachesTerminees++;
            }
           }
           $tachesRestantes =$totalTaches-$tachesTerminees;


            function formaterDate($date) {
                $dt =DateTime::createFromFormat ('Y-m-d',$date);
                return $dt ? $dt ->format('d/m/Y') :$date;
            }



              function limiteDescription ($texte,$max=80){
                if (mb-strlen($texte,'UTF-8') > $max){
                    return mb_substr($texte, 0, $max, 'UTF-8') . '...';
                }
                return $texte;
              }
            ?>
            
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Ma Todo List</title>
                <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;500;700;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="style.css">
            </head>
            <body>
            <div class="container">
            <header class="header">
                <div class="header-title">
                   <i data-lucide="list-todo" class="main-icon"></i>
                <h1>Ma Todo List</h1>
                </div>
                <p class="subtitle">Gérez et suivez vos tàches quotidiennes</p>
                <header>
                    <!--les trois cartes-->
                    <section class="stats-grid">
                    <div class="start-card"> 
                        <div class="start-icon  total-icon"><i data-lucide="layers"></i></div>
                     <div>
                        <div class="stat-label">Total</div>
                        <div class="stat-value"><?= $totalTaches ?></div>
                        <div class="stat-sub">tâches</div>
                         </div>
                           </div>
                           <div class="stat-card">
                            <div class="stat-icon done-icon"><i data-lucide="chek-circle-2"></i></div>
                            <div>
                                <div class="stat-label">Non terminées</div>
                                <div class="stat-value"><?= $tachesRestantes ?></div>
                                <div class="stat-sub">tâches</div>
                            </div>
                           </div>
                        </section>
                        <!--listes des taches-->
                        <section class="tasks-section">
                            <div class="section-header">
                                <i data-lucide="list"></i>
                                <h2>Liste des tâches</h2>
                            </div>
                            <div class="tasks-list">
                                <?php foreach($taches as$tache): ?>
                            <?php 
                            $estTerminee = $tache['terminee'];
                            $estaTexte = $estTerminee ? 'teminée' :'À faire';
                            $prioriteClass = strtolower($tache['priorite']); // haute , moyenne, base
                            ?>
                            <article class="task-card <?= $estTerminee ? 'is-done' : 'is-pending' ?>"></article>
                            <div class="task-left">
                                <span class="checkbox-box <?= $estTerminnee ? 'checked' :'' ?>">
                                    <?php if ($estTerminee):?>
                                        <i data-lucide="check"></i>
                                        <?php endif;?>
                                </span>
                               <div class="task-content">
                                <h3 class="task-title"><?= htmlspecialchars($tache['titre']) ?></h3>
                                <p class="task-desc"><?= htmlspecialchars(limiterDescription($tache['description'], 80)) ?></p>
                            </div>
                        </div>

                        <div class="task-right">
                            <span class="badge priority-<?= $prioriteClass ?>">
                                <?= htmlspecialchars($tache['priorite']) ?>
                            </span>

                            <span class="badge status-badge">
                                <?= $etatTexte ?>
                            </span>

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
                            </div>
                            </div>
                        </section>

            </div>
            </body>
            </html>