<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace - Taghazout Surf Expo</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/student_nav.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>🏄 Bienvenue, <?php echo htmlspecialchars($studentData['first_name']); ?> !</h1>
            <p>Voici votre agenda de surf</p>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <!-- Profil -->
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($studentData['first_name'], 0, 1)); ?>
                </div>
                <div class="profile-info">
                    <h2><?php echo htmlspecialchars($studentData['first_name'] . ' ' . $studentData['last_name']); ?></h2>
                    <p><?php echo htmlspecialchars($studentData['country']); ?></p>
                    <span class="badge badge-<?php echo strtolower($studentData['level']); ?>">
                        Niveau: <?php echo htmlspecialchars($studentData['level']); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Mes cours à venir -->
        <div class="section">
            <h2>📅 Mes cours à venir</h2>
            <?php if (empty($myLessons)): ?>
                <div class="empty-state">
                    <p>Vous n'êtes inscrit à aucun cours pour le moment.</p>
                    <p>Contactez l'école pour vous inscrire à une session !</p>
                </div>
            <?php else: ?>
                <div class="lessons-grid">
                    <?php foreach ($myLessons as $lesson): ?>
                    <div class="lesson-card student-lesson">
                        <div class="lesson-header">
                            <h3><?php echo htmlspecialchars($lesson['title']); ?></h3>
                            <?php if ($lesson['payment_status'] === 'Payé'): ?>
                                <span class="status-badge status-paid">✓ Payé</span>
                            <?php else: ?>
                                <span class="status-badge status-pending">⏳ En attente</span>
                            <?php endif; ?>
                        </div>
                        <div class="lesson-info">
                            <p><strong>🧑‍🏫 Coach:</strong> <?php echo htmlspecialchars($lesson['coach']); ?></p>
                            <p><strong>📅 Date:</strong> <?php echo date('d/m/Y', strtotime($lesson['lesson_date'])); ?></p>
                            <p><strong>🕐 Heure:</strong> <?php echo date('H:i', strtotime($lesson['lesson_time'])); ?></p>
                        </div>
                        <?php if ($lesson['payment_status'] === 'En attente'): ?>
                            <div class="lesson-warning">
                                <small>⚠️ Pensez à régulariser votre paiement avant le cours</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="public/js/main.js"></script>
</body>
</html>
