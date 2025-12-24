<?php
// Récupérer le nom d'utilisateur depuis la session
$username = $_SESSION['username'] ?? 'Administrateur';
$initial = strtoupper(substr($username, 0, 1));
?>
<!-- Top bar -->
<div class="top-bar">
    <button class="sidebar-toggle" id="sidebar-toggle">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="d-flex align-items-center">
        <div class="input-group" style="width: 300px;">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" class="form-control" placeholder="Rechercher...">
        </div>
    </div>
    
    <div class="user-info">
        <div class="user-avatar"><?php echo $initial; ?></div>
        <div>
            <div class="fw-bold"><?php echo htmlspecialchars($username); ?></div>
            <div class="small text-muted"><?php echo $_SESSION['role'] ?? 'Administrateur'; ?></div>
        </div>
        <div class="dropdown ms-3">
            <button class="btn btn-link text-dark" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-chevron-down"></i>
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Mon profil</a></li>
                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Paramètres</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Déconnexion</a></li>
            </ul>
        </div>
    </div>
</div>