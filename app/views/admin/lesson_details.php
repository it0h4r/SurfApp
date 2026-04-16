<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Cours - Taghazout Surf Expo</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/admin_nav.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>📝 <?php echo htmlspecialchars($lesson['title']); ?></h1>
            <a href="index.php?action=manage_lessons" class="btn btn-secondary">← Retour</a>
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

        <div class="lesson-details-grid">
            <!-- Informations du cours -->
            <div class="lesson-details-card">
                <h2>Informations du cours</h2>
                <div class="info-list">
                    <div class="info-item">
                        <span class="info-label">Coach:</span>
                        <span class="info-value"><?php echo htmlspecialchars($lesson['coach']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Date:</span>
                        <span class="info-value"><?php echo date('d/m/Y', strtotime($lesson['lesson_date'])); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Heure:</span>
                        <span class="info-value"><?php echo date('H:i', strtotime($lesson['lesson_time'])); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Places:</span>
                        <span class="info-value"><?php echo $lesson['enrolled_count']; ?> / <?php echo $lesson['max_students']; ?></span>
                    </div>
                </div>
            </div>

            <!-- Formulaire d'inscription -->
            <div class="lesson-details-card">
                <h2>➕ Inscrire un élève</h2>
                <form action="index.php?action=enroll_student" method="POST">
                    <input type="hidden" name="lesson_id" value="<?php echo $lesson['id']; ?>">
                    <div class="form-group">
                        <label for="student_id">Sélectionner un élève</label>
                        <select id="student_id" name="student_id" required>
                            <option value="">-- Choisir --</option>
                            <?php foreach ($allStudents as $student): ?>
                                <option value="<?php echo $student['id']; ?>">
                                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?> 
                                    (<?php echo htmlspecialchars($student['level']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Inscrire</button>
                </form>
            </div>
        </div>

        <!-- Liste des élèves inscrits -->
        <div class="section">
            <h2>👥 Élèves inscrits (<?php echo count($enrolledStudents); ?>)</h2>
            <?php if (empty($enrolledStudents)): ?>
                <p class="empty-state">Aucun élève inscrit pour le moment.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Niveau</th>
                                <th>Statut paiement</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enrolledStudents as $student): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo strtolower($student['level']); ?>">
                                        <?php echo htmlspecialchars($student['level']); ?>
                                    </span>
                                </td>
                                <td>
                                    <form action="index.php?action=update_payment_status" method="POST" class="inline-form">
                                        <input type="hidden" name="enrollment_id" value="<?php echo $student['enrollment_id']; ?>">
                                        <input type="hidden" name="lesson_id" value="<?php echo $lesson['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" class="select-small">
                                            <option value="En attente" <?php echo $student['payment_status'] === 'En attente' ? 'selected' : ''; ?>>En attente</option>
                                            <option value="Payé" <?php echo $student['payment_status'] === 'Payé' ? 'selected' : ''; ?>>Payé</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <a href="index.php?action=unenroll_student&id=<?php echo $student['enrollment_id']; ?>&lesson_id=<?php echo $lesson['id']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Désinscrire cet élève ?')">Désinscrire</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="public/js/main.js"></script>
</body>
</html>
