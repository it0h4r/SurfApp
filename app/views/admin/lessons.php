<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Cours - Taghazout Surf Expo</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/admin_nav.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>🏄 Gestion des Cours</h1>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Formulaire de création -->
        <div class="section">
            <h2>➕ Créer une nouvelle session</h2>
            <form action="index.php?action=create_lesson" method="POST" class="lesson-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="title">Titre du cours</label>
                        <input type="text" id="title" name="title" required placeholder="Ex: Morning Wave Session">
                    </div>

                    <div class="form-group">
                        <label for="coach">Nom du coach</label>
                        <input type="text" id="coach" name="coach" required placeholder="Ex: Ahmed Bennani">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="lesson_date">Date</label>
                        <input type="date" id="lesson_date" name="lesson_date" required>
                    </div>

                    <div class="form-group">
                        <label for="lesson_time">Heure</label>
                        <input type="time" id="lesson_time" name="lesson_time" required>
                    </div>

                    <div class="form-group">
                        <label for="max_students">Max élèves</label>
                        <input type="number" id="max_students" name="max_students" value="10" min="1" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Créer le cours</button>
            </form>
        </div>

        <!-- Liste des cours -->
        <div class="section">
            <h2>📋 Liste des cours</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Coach</th>
                            <th>Date & Heure</th>
                            <th>Inscrits</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lessons as $lesson): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($lesson['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($lesson['coach']); ?></td>
                            <td>
                                <?php echo date('d/m/Y', strtotime($lesson['lesson_date'])); ?> 
                                à <?php echo date('H:i', strtotime($lesson['lesson_time'])); ?>
                            </td>
                            <td>
                                <span class="badge">
                                    <?php echo $lesson['enrolled_count']; ?> / <?php echo $lesson['max_students']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="index.php?action=lesson_details&id=<?php echo $lesson['id']; ?>" class="btn btn-secondary btn-sm">Détails</a>
                                <a href="index.php?action=delete_lesson&id=<?php echo $lesson['id']; ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Supprimer ce cours ?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="public/js/main.js"></script>
</body>
</html>
