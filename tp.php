<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<?php
$taches = [];
if (file_exists("taches.json")) {
    $jsonContenu = file_get_contents("taches.json");
    $taches = json_decode($jsonContenu, true);
    if (!is_array($taches)) {
        $taches = [];
    }
}

// Calculate statistics
$total_taches = count($taches);
$taches_terminees = 0;
$taches_en_retard = 0;
$today = date('Y-m-d');
foreach ($taches as $tache) {
    if ($tache['statut'] == 'terminée') {
        $taches_terminees++;
    }
    if ($tache['statut'] != 'terminée' && $tache['date_limite'] < $today) {
        $taches_en_retard++;
    }
}
$pourcentage_terminees = $total_taches > 0 ? round(($taches_terminees / $total_taches) * 100, 2) : 0;

// Filter tasks based on GET parameters
$taches_filtrees = $taches;
if (!empty($_GET['search'])) {
    $search = strtolower($_GET['search']);
    $taches_filtrees = array_filter($taches_filtrees, function($tache) use ($search) {
        return strpos(strtolower($tache['titre']), $search) !== false || strpos(strtolower($tache['description']), $search) !== false;
    });
}
if (!empty($_GET['filter_statut'])) {
    $taches_filtrees = array_filter($taches_filtrees, function($tache) {
        return $tache['statut'] == $_GET['filter_statut'];
    });
}
if (!empty($_GET['filter_priorite'])) {
    $taches_filtrees = array_filter($taches_filtrees, function($tache) {
        return $tache['priorite'] == $_GET['filter_priorite'];
    });
}

if (isset($_POST['btnAjout'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $priorite = $_POST['priorite'];
    $statut = $_POST['statut'];
    $date_creation = $_POST['date_creation'];
    $date_limite = $_POST['date_limite'];

    $tache = [
        "titre" => $titre,
        "description" => $description,
        "priorite" => $priorite,
        "statut" => $statut,
        "date_creation" => $date_creation,
        "date_limite" => $date_limite
    ];

    $taches[] = $tache;

    $nouveaujson = json_encode($taches, JSON_PRETTY_PRINT);
    file_put_contents("taches.json", $nouveaujson);

    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_POST['btnSupprimer'])) {
    $index = $_POST['index'];
    unset($taches[$index]);
    $taches = array_values($taches);

    $nouveaujson = json_encode($taches, JSON_PRETTY_PRINT);
    file_put_contents("taches.json", $nouveaujson);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_POST['btnChangerStatut'])) {
    $index = $_POST['index'];
    $statut_actuel = $taches[$index]['statut'];
    if ($statut_actuel == 'a_faire') {
        $taches[$index]['statut'] = 'en_cours';
    } elseif ($statut_actuel == 'en_cours') {
        $taches[$index]['statut'] = 'terminée';
    } elseif ($statut_actuel == 'terminée') {
        $taches[$index]['statut'] = 'a_faire';
    }

    $nouveaujson = json_encode($taches, JSON_PRETTY_PRINT);
    file_put_contents("taches.json", $nouveaujson);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>
<body>
    <div class="container-fluid mt-4">
        <h1 class="text-center mb-4">Gestion des Tâches</h1>

        <!-- Statistics Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header h4 bg-info text-white">Statistiques</div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <h5><?php echo $total_taches; ?></h5>
                                <p>Total de tâches</p>
                            </div>
                            <div class="col-md-3">
                                <h5><?php echo $taches_terminees; ?></h5>
                                <p>Tâches terminées</p>
                            </div>
                            <div class="col-md-3">
                                <h5><?php echo $pourcentage_terminees; ?>%</h5>
                                <p>Pourcentage terminé</p>
                            </div>
                            <div class="col-md-3">
                                <h5><?php echo $taches_en_retard; ?></h5>
                                <p>Tâches en retard</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
      
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header h4 bg-primary text-white">Ajouter une tâche</div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label for="titre" class="form-label">Titre</label>
                                <input type="text" name="titre" class="form-control" id="titre" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" class="form-control" id="description" rows="4"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="priorité" class="form-label">Priorité</label>
                                <select name="priorite" id="Priorité" class="form-select">
                                    <option value="basse">Basse</option>
                                    <option value="moyenne">Moyenne</option>
                                    <option value="haute">Haute</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="statut" class="form-label">Statut</label>
                                <select name="statut" id="Statut" class="form-select">
                                    <option value="a_faire">à faire</option>
                                    <option value="en_cours">en cours</option>
                                    <option value="terminée">Terminée</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Date</label>
                                <div class="row">
                                    <div class="col-6">
                                        <label>Date de création :</label><br>
                                        <input type="date" name="date_creation" value="2026-02-04" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label>Date limite :</label><br>
                                        <input type="date" name="date_limite" required>

                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" name="btnAjout" class="btn btn-success w-100">Enregistrer</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <!-- Search and Filter Form -->
                <div class="card mb-3">
                    <div class="card-header h5 bg-light">Recherche et Filtrage</div>
                    <div class="card-body">
                        <form method="get" class="row g-3">
                            <div class="col-md-4">
                                <label for="search" class="form-label">Mot-clé (Titre ou Description)</label>
                                <input type="text" name="search" id="search" class="form-control" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" placeholder="Rechercher...">
                            </div>
                            <div class="col-md-4">
                                <label for="filter_statut" class="form-label">Filtre par Statut</label>
                                <select name="filter_statut" id="filter_statut" class="form-select">
                                    <option value="">Tous</option>
                                    <option value="a_faire" <?php echo ($_GET['filter_statut'] ?? '') == 'a_faire' ? 'selected' : ''; ?>>À Faire</option>
                                    <option value="en_cours" <?php echo ($_GET['filter_statut'] ?? '') == 'en_cours' ? 'selected' : ''; ?>>En Cours</option>
                                    <option value="terminée" <?php echo ($_GET['filter_statut'] ?? '') == 'terminée' ? 'selected' : ''; ?>>Terminée</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="filter_priorite" class="form-label">Filtre par Priorité</label>
                                <select name="filter_priorite" id="filter_priorite" class="form-select">
                                    <option value="">Tous</option>
                                    <option value="basse" <?php echo ($_GET['filter_priorite'] ?? '') == 'basse' ? 'selected' : ''; ?>>Basse</option>
                                    <option value="moyenne" <?php echo ($_GET['filter_priorite'] ?? '') == 'moyenne' ? 'selected' : ''; ?>>Moyenne</option>
                                    <option value="haute" <?php echo ($_GET['filter_priorite'] ?? '') == 'haute' ? 'selected' : ''; ?>>Haute</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Filtrer</button>
                                <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary">Réinitialiser</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header h4 bg-secondary text-white">Liste des tâches</div>
                    <div class="card-body">
                        <?php if (empty($taches_filtrees)): ?>
                            <p class="text-muted text-center">Aucune tâche pour le moment.</p>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($taches_filtrees as $index => $tache): ?>
                                    <?php $is_overdue = ($tache['statut'] != 'terminée' && $tache['date_limite'] < $today); ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100 <?php echo $is_overdue ? 'border-danger' : ''; ?>">
                                            <div class="card-body">
                                                <h5 class="card-title"><?php echo htmlspecialchars($tache['titre']); ?></h5>
                                                <p class="card-text text-muted small"><?php echo htmlspecialchars($tache['description']); ?></p>

                                                <div class="mb-2">
                                                    <?php if ($tache['statut'] == 'a_faire'): ?>
                                                        <span class="badge bg-secondary">À Faire</span>
                                                    <?php elseif ($tache['statut'] == 'en_cours'): ?>
                                                        <span class="badge bg-warning text-dark">En Cours</span>
                                                    <?php elseif ($tache['statut'] == 'terminée'): ?>
                                                        <span class="badge bg-success">Terminée</span>
                                                    <?php endif; ?>
                                                    <?php if ($is_overdue): ?>
                                                        <span class="badge bg-danger">En retard</span>
                                                    <?php endif; ?>
                                                </div>

                                                <p class="mb-2">
                                                    <strong>Priorité:</strong> <?php echo htmlspecialchars($tache['priorite']); ?><br>
                                                    <strong>Date limite:</strong> <?php echo htmlspecialchars($tache['date_limite']); ?>
                                                </p>

                                                <div class="mt-3">
                                                    <form method="post" style="display: inline;">
                                                        <input type="hidden" name="index" value="<?php echo $index; ?>">
                                                        <button type="submit" name="btnChangerStatut" class="btn btn-primary btn-sm">Changer Statut</button>
                                                    </form>
                                                    <form method="post" style="display: inline;">
                                                        <input type="hidden" name="index" value="<?php echo $index; ?>">
                                                        <button type="submit" name="btnSupprimer" class="btn btn-danger btn-sm">Supprimer</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>