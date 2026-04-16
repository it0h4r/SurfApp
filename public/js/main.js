/**
 * Taghazout Surf Expo - Main JavaScript
 */

// Auto-dismiss alerts après 5 secondes
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    });

    // Définir la date minimale pour les cours (aujourd'hui)
    const dateInput = document.getElementById('lesson_date');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    }

    // Animation au survol des cartes de cours
    const lessonCards = document.querySelectorAll('.lesson-card');
    lessonCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});

// Confirmation de suppression
function confirmDelete(message) {
    return confirm(message || 'Êtes-vous sûr de vouloir supprimer cet élément ?');
}

// Validation du formulaire de cours
function validateLessonForm(form) {
    const title = form.querySelector('#title').value;
    const coach = form.querySelector('#coach').value;
    const date = form.querySelector('#lesson_date').value;
    const time = form.querySelector('#lesson_time').value;

    if (!title || !coach || !date || !time) {
        alert('Veuillez remplir tous les champs requis.');
        return false;
    }

    const selectedDate = new Date(date);
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    if (selectedDate < today) {
        alert('La date du cours ne peut pas être dans le passé.');
        return false;
    }

    return true;
}
