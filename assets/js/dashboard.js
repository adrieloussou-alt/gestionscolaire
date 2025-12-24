document.addEventListener('DOMContentLoaded', function() {
    // Toggle de la sidebar sur mobile
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }
    
    // Recherche dans le tableau des élèves
    const searchInput = document.getElementById('searchStudents');
    const studentsTable = document.getElementById('studentsTable');
    
    if (searchInput && studentsTable) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = studentsTable.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const rowText = row.textContent.toLowerCase();
                if (rowText.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    // Actions sur les boutons du tableau
    const viewButtons = document.querySelectorAll('.view-student');
    const editButtons = document.querySelectorAll('.edit-student');
    const deleteButtons = document.querySelectorAll('.delete-student');
    
    // Visualiser un élève
    viewButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const studentId = this.getAttribute('data-id');
            alert(`Visualiser l'élève ID: ${studentId}\n(Fonctionnalité à implémenter)`);
        });
    });
    
    // Modifier un élève
    editButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const studentId = this.getAttribute('data-id');
            alert(`Modifier l'élève ID: ${studentId}\n(Fonctionnalité à implémenter)`);
        });
    });
    
    // Supprimer un élève
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const studentId = this.getAttribute('data-id');
            if (confirm(`Voulez-vous vraiment supprimer l'élève ID: ${studentId} ?`)) {
                alert(`Élève ID: ${studentId} supprimé (simulation)`);
                // Ici, vous feriez une requête AJAX pour supprimer de la base de données
            }
        });
    });
    
    // Mise à jour périodique des statistiques (simulation)
    function updateStats() {
        console.log('Mise à jour des statistiques...');
        // Ici, vous feriez une requête AJAX pour récupérer les données actualisées
    }
    
    // Mettre à jour toutes les 60 secondes
    setInterval(updateStats, 60000);
    
    // Afficher l'heure actuelle dans la console (pour démonstration)
    function updateClock() {
        const now = new Date();
        console.log(`Tableau de bord actif - ${now.toLocaleTimeString('fr-FR')}`);
    }
    
    setInterval(updateClock, 30000);
    updateClock(); // Appel initial
});