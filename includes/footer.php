<!-- Pied de page du tableau de bord -->
<footer class="footer mt-5 pt-3 border-top">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <p class="text-muted">
                    <small>
                        &copy; <?php echo date('Y'); ?> École Excellence - Tableau de Bord Scolaire v2.1.0
                    </small>
                </p>
            </div>
            <div class="col-md-6 text-end">
                <p class="text-muted">
                    <small>
                        Connecté en tant que <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></strong> | 
                        <span id="currentTime"><?php echo date('H:i'); ?></span> | 
                        <span id="currentDate"><?php echo date('d/m/Y'); ?></span>
                    </small>
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-12 text-center">
                <small class="text-muted">
                    <i class="fas fa-shield-alt me-1"></i> Session sécurisée | 
                    <i class="fas fa-database ms-2 me-1"></i> <?php echo $total_eleves ?? '0'; ?> élèves enregistrés
                </small>
            </div>
        </div>
    </div>
</footer>

<!-- Script pour l'heure et date en temps réel -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    function updateDateTime() {
        const now = new Date();
        const timeElement = document.getElementById('currentTime');
        const dateElement = document.getElementById('currentDate');
        
        if (timeElement) {
            timeElement.textContent = now.toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'});
        }
        
        if (dateElement) {
            dateElement.textContent = now.toLocaleDateString('fr-FR');
        }
    }
    
    // Mettre à jour toutes les minutes
    updateDateTime();
    setInterval(updateDateTime, 60000);
});
</script>