<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Taghazout Surf Expo</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/admin_nav.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>📊 Tableau de Bord Administrateur</h1>
            <p>Bienvenue, <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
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

        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <h3><?php echo $totalStudents; ?></h3>
                    <p>Élèves inscrits</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🏄</div>
                <div class="stat-content">
                    <h3><?php echo $totalLessons; ?></h3>
                    <p>Cours programmés</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📈</div>
                <div class="stat-content">
                    <h3><?php echo $avgFillRate; ?></h3>
                    <p>Moyenne élèves/cours</p>
                </div>
            </div>
        </div>

        <!-- Liste des élèves -->
        <div class="section">
            <h2>👥 Tous les élèves</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nom complet</th>
                            <th>Email</th>
                            <th>Pays</th>
                            <th>Niveau</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                            <td><?php echo htmlspecialchars($student['country']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($student['level']); ?>">
                                    <?php echo htmlspecialchars($student['level']); ?>
                                </span>
                            </td>
                            <td>
                                <form action="index.php?action=update_student_level" method="POST" class="inline-form">
                                    <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                    <select name="level" onchange="this.form.submit()" class="select-small">
                                        <option value="Débutant" <?php echo $student['level'] === 'Débutant' ? 'selected' : ''; ?>>Débutant</option>
                                        <option value="Intermédiaire" <?php echo $student['level'] === 'Intermédiaire' ? 'selected' : ''; ?>>Intermédiaire</option>
                                        <option value="Avancé" <?php echo $student['level'] === 'Avancé' ? 'selected' : ''; ?>>Avancé</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Liste des cours -->
        <div class="section">
            <div class="section-header">
                <h2>🏄 Tous les cours</h2>
                <a href="index.php?action=manage_lessons" class="btn btn-primary">Gérer les cours</a>
            </div>
            <div class="lessons-grid">
                <?php foreach ($lessons as $lesson): ?>
                <div class="lesson-card">
                    <h3><?php echo htmlspecialchars($lesson['title']); ?></h3>
                    <div class="lesson-info">
                        <p><strong>Coach:</strong> <?php echo htmlspecialchars($lesson['coach']); ?></p>
                        <p><strong>Date:</strong> <?php echo date('d/m/Y', strtotime($lesson['lesson_date'])); ?></p>
                        <p><strong>Heure:</strong> <?php echo date('H:i', strtotime($lesson['lesson_time'])); ?></p>
                        <p><strong>Inscrits:</strong> <?php echo $lesson['enrolled_count']; ?> / <?php echo $lesson['max_students']; ?></p>
                    </div>
                    <a href="index.php?action=lesson_details&id=<?php echo $lesson['id']; ?>" class="btn btn-secondary btn-sm">Détails</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script src="public/js/main.js"></script>
</body>
</html>
