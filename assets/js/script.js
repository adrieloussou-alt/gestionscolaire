// Script JavaScript général pour l'application

document.addEventListener('DOMContentLoaded', function() {
    // Initialiser les tooltips Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialiser les popovers Bootstrap
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    const popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Gestionnaire pour tous les boutons de suppression avec confirmation
    document.querySelectorAll('.btn-confirm-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.')) {
                e.preventDefault();
                return false;
            }
        });
    });
    
    // Mettre en surbrillance les champs requis non remplis
    const forms = document.querySelectorAll('form[needs-validation]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
    
    // Auto-hide des alertes après 5 secondes
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
    
    // Gestion du thème sombre/clair (exemple)
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
        });
        
        // Charger le thème sauvegardé
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') {
            document.body.classList.add('dark-mode');
        }
    }
    
    // Fonction pour formater les dates
    window.formatDate = function(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('fr-FR', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
    };
    
    // Fonction pour générer un badge selon le statut
    window.getStatusBadge = function(status) {
        const statusMap = {
            'actif': 'success',
            'inactif': 'secondary',
            'en attente': 'warning',
            'suspendu': 'danger',
            'diplômé': 'info'
        };
        
        const color = statusMap[status.toLowerCase()] || 'secondary';
        return `<span class="badge bg-${color}">${status}</span>`;
    };
    
    // Logout automatique après inactivité (30 minutes)
    let inactivityTime = function() {
        let time;
        window.onload = resetTimer;
        document.onmousemove = resetTimer;
        document.onkeypress = resetTimer;
        
        function logout() {
            // Vérifier si l'utilisateur est sur la page de connexion
            if (!window.location.href.includes('index.php') && 
                !window.location.href.includes('login')) {
                window.location.href = 'logout.php?reason=inactivity';
            }
        }
        
        function resetTimer() {
            clearTimeout(time);
            time = setTimeout(logout, 30 * 60 * 1000); // 30 minutes
        }
    };
    
    // Démarrer le timer d'inactivité
    inactivityTime();
    
    console.log('Application scolaire chargée avec succès');
});