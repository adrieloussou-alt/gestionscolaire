document.addEventListener('DOMContentLoaded', function() {
    // Initialiser Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%'
    });
    
    // Variables globales
    let selectedStudents = new Set();
    
    // =================== RECHERCHE EN TEMPS RÉEL ===================
    const globalSearch = document.getElementById('globalSearch');
    const clearSearch = document.getElementById('clearSearch');
    let searchTimeout;
    
    if (globalSearch) {
        globalSearch.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (this.value.length >= 2 || this.value.length === 0) {
                    applySearch(this.value);
                }
            }, 500);
        });
        
        globalSearch.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applySearch(this.value);
            }
        });
    }
    
    if (clearSearch) {
        clearSearch.addEventListener('click', function() {
            globalSearch.value = '';
            applySearch('');
        });
    }
    
    function applySearch(searchTerm) {
        const url = new URL(window.location);
        if (searchTerm) {
            url.searchParams.set('search', searchTerm);
        } else {
            url.searchParams.delete('search');
        }
        url.searchParams.set('page', 1); // Retour à la première page
        window.location.href = url.toString();
    }
    
    // =================== FILTRES ===================
    const filterForm = document.getElementById('filterForm');
    const resetFilters = document.getElementById('resetFilters');
    
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const params = new URLSearchParams();
            
            for (let [key, value] of formData.entries()) {
                if (value && value !== 'all') {
                    params.append(key, value);
                }
            }
            
            // Ajouter la recherche si elle existe
            if (globalSearch.value) {
                params.append('search', globalSearch.value);
            }
            
            window.location.href = 'eleves.php?' + params.toString();
        });
    }
    
    if (resetFilters) {
        resetFilters.addEventListener('click', function() {
            window.location.href = 'eleves.php';
        });
    }
    
    // =================== BOUTON EXPORT PDF ===================
    const exportPdfBtn = document.getElementById('exportPdfBtn');
    if (exportPdfBtn) {
        exportPdfBtn.addEventListener('click', function(e) {
            e.preventDefault();
            showExportOptions();
        });
    }
    
    function showExportOptions() {
        const exportModal = `
            <div class="modal fade" id="exportOptionsModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Options d'export PDF</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Inclure les colonnes :</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="colNom" checked>
                                    <label class="form-check-label" for="colNom">Nom & Prénom</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="colClasse" checked>
                                    <label class="form-check-label" for="colClasse">Classe</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="colDateNaiss" checked>
                                    <label class="form-check-label" for="colDateNaiss">Date de naissance</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="colStatut" checked>
                                    <label class="form-check-label" for="colStatut">Statut</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="colParents">
                                    <label class="form-check-label" for="colParents">Parents</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Format :</label>
                                <select class="form-select" id="pdfFormat">
                                    <option value="A4">A4 Portrait</option>
                                    <option value="A4-landscape">A4 Paysage</option>
                                    <option value="A3">A3</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-primary" id="generatePdfBtn">Générer PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', exportModal);
        const modal = new bootstrap.Modal(document.getElementById('exportOptionsModal'));
        modal.show();
        
        document.getElementById('generatePdfBtn').addEventListener('click', function() {
            // Ici, vous feriez un appel AJAX pour générer le PDF
            // Pour l'instant, simulation
            alert('Génération du PDF en cours...\n\nDans une vraie application, cela téléchargerait un PDF avec les données filtrées.');
            modal.hide();
            setTimeout(() => {
                document.getElementById('exportOptionsModal').remove();
            }, 500);
        });
        
        // Nettoyer le modal quand il est fermé
        document.getElementById('exportOptionsModal').addEventListener('hidden.bs.modal', function() {
            this.remove();
        });
    }
    
    // =================== AJOUT D'ÉLÈVE ===================
    const addStudentBtn = document.getElementById('addStudentBtn');
    if (addStudentBtn) {
        addStudentBtn.addEventListener('click', function() {
            const modal = new bootstrap.Modal(document.getElementById('addStudentModal'));
            modal.show();
        });
    }
    
    // Gestion des parents dans le formulaire d'ajout
    const addParentBtn = document.getElementById('addParentBtn');
    const parentsContainer = document.getElementById('parentsContainer');
    let parentIndex = 1;
    
    if (addParentBtn && parentsContainer) {
        addParentBtn.addEventListener('click', function() {
            const newParent = document.querySelector('.parent-form').cloneNode(true);
            newParent.querySelectorAll('input, select').forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    input.setAttribute('name', name.replace('[0]', `[${parentIndex}]`));
                    input.value = '';
                }
            });
            
            const removeBtn = newParent.querySelector('.remove-parent');
            removeBtn.style.display = 'block';
            removeBtn.addEventListener('click', function() {
                newParent.remove();
            });
            
            parentsContainer.appendChild(newParent);
            parentIndex++;
        });
        
        // Initialiser le bouton de suppression pour le premier parent
        document.querySelector('.remove-parent').addEventListener('click', function() {
            if (document.querySelectorAll('.parent-form').length > 1) {
                this.closest('.parent-form').remove();
            } else {
                alert('Au moins un parent doit être renseigné');
            }
        });
    }
    
    // Soumission du formulaire d'ajout
    const addStudentForm = document.getElementById('addStudentForm');
    if (addStudentForm) {
        addStudentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitStudentBtn');
            const spinner = submitBtn.querySelector('.spinner-border');
            submitBtn.disabled = true;
            spinner.classList.remove('d-none');
            
            const formData = new FormData(this);
            
            fetch('actions/eleve_action.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addStudentModal'));
                    modal.hide();
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('❌ Une erreur est survenue');
            })
            .finally(() => {
                submitBtn.disabled = false;
                spinner.classList.add('d-none');
            });
        });
    }
    
    // =================== SÉLECTION MULTIPLE ===================
    const selectAll = document.getElementById('selectAll');
    const studentCheckboxes = document.querySelectorAll('.student-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCount = document.getElementById('selectedCount');
    const cancelSelection = document.getElementById('cancelSelection');
    
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            const isChecked = this.checked;
            studentCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
                if (isChecked) {
                    selectedStudents.add(parseInt(checkbox.value));
                } else {
                    selectedStudents.delete(parseInt(checkbox.value));
                }
            });
            updateBulkActions();
        });
    }
    
    studentCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const id = parseInt(this.value);
            if (this.checked) {
                selectedStudents.add(id);
            } else {
                selectedStudents.delete(id);
                selectAll.checked = false;
            }
            updateBulkActions();
        });
    });
    
    function updateBulkActions() {
        const count = selectedStudents.size;
        if (count > 0) {
            selectedCount.textContent = count;
            bulkActions.classList.add('show');
            
            // Faire défiler jusqu'aux actions groupées
            bulkActions.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } else {
            bulkActions.classList.remove('show');
        }
    }
    
    if (cancelSelection) {
        cancelSelection.addEventListener('click', function() {
            selectedStudents.clear();
            studentCheckboxes.forEach(cb => cb.checked = false);
            selectAll.checked = false;
            updateBulkActions();
        });
    }
    
    // =================== ACTIONS GROUPÉES ===================
    const bulkDelete = document.getElementById('bulkDelete');
    const bulkEdit = document.getElementById('bulkEdit');
    const bulkEmail = document.getElementById('bulkEmail');
    
    if (bulkDelete) {
        bulkDelete.addEventListener('click', function() {
            if (selectedStudents.size === 0) return;
            
            if (confirm(`Voulez-vous vraiment supprimer ${selectedStudents.size} élève(s) ?\nCette action est irréversible.`)) {
                fetch('actions/eleve_action.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'bulk_delete',
                        ids: Array.from(selectedStudents)
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ ' + data.message);
                        window.location.reload();
                    } else {
                        alert('❌ ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('❌ Une erreur est survenue');
                });
            }
        });
    }
    
    if (bulkEdit) {
        bulkEdit.addEventListener('click', function() {
            if (selectedStudents.size === 0) return;
            
            const modalHtml = `
                <div class="modal fade" id="bulkStatusModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Modifier le statut de ${selectedStudents.size} élève(s)</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nouveau statut :</label>
                                    <select class="form-select" id="newStatus">
                                        <option value="actif">Actif</option>
                                        <option value="inactif">Inactif</option>
                                        <option value="diplomé">Diplômé</option>
                                        <option value="abandon">Abandon</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="button" class="btn btn-primary" id="confirmBulkStatus">Mettre à jour</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            const modal = new bootstrap.Modal(document.getElementById('bulkStatusModal'));
            modal.show();
            
            document.getElementById('confirmBulkStatus').addEventListener('click', function() {
                const newStatus = document.getElementById('newStatus').value;
                
                fetch('actions/eleve_action.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'bulk_update_status',
                        ids: Array.from(selectedStudents),
                        statut: newStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ ' + data.message);
                        modal.hide();
                        setTimeout(() => {
                            window.location.reload();
                        }, 500);
                    } else {
                        alert('❌ ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('❌ Une erreur est survenue');
                });
            });
            
            document.getElementById('bulkStatusModal').addEventListener('hidden.bs.modal', function() {
                this.remove();
            });
        });
    }
    
    if (bulkEmail) {
        bulkEmail.addEventListener('click', function() {
            if (selectedStudents.size === 0) return;
            alert(`Fonctionnalité d'envoi d'email groupé à implémenter pour ${selectedStudents.size} élève(s)`);
        });
    }
    
    // =================== ACTIONS PAR ÉLÈVE ===================
    // Visualiser un élève
    document.querySelectorAll('.view-student').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            viewStudent(id);
        });
    });
    
    // Modifier un élève
    document.querySelectorAll('.edit-student').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            editStudent(id);
        });
    });
    
    // Supprimer un élève
    document.querySelectorAll('.delete-student').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            confirmDeleteStudent(id);
        });
    });
    
    function viewStudent(id) {
        fetch(`actions/eleve_action.php?action=view&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const eleve = data.eleve;
                const content = `
                    <div class="row">
                        <div class="col-md-3 text-center mb-4">
                            ${generateAvatarHTML(eleve.nom, eleve.prenom, 100)}
                            <h4 class="mt-3">${eleve.prenom} ${eleve.nom}</h4>
                            <span class="badge bg-primary">${eleve.code_eleve}</span>
                        </div>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>Date de naissance :</strong><br>
                                    ${eleve.date_naissance_formatted} (${eleve.age} ans)
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Genre :</strong><br>
                                    ${eleve.genre_text}
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Classe :</strong><br>
                                    <span class="badge bg-primary">${eleve.classe}</span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Statut :</strong><br>
                                    <span class="status-badge status-${eleve.statut}">${eleve.statut_text}</span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Date d'inscription :</strong><br>
                                    ${eleve.date_inscription_formatted}
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Email :</strong><br>
                                    ${eleve.email || '<span class="text-muted">Non renseigné</span>'}
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Téléphone :</strong><br>
                                    ${eleve.telephone || '<span class="text-muted">Non renseigné</span>'}
                                </div>
                                <div class="col-12 mb-3">
                                    <strong>Adresse :</strong><br>
                                    ${eleve.adresse || '<span class="text-muted">Non renseignée</span>'}
                                </div>
                                ${eleve.parents_details ? `
                                <div class="col-12">
                                    <strong>Parents / Tuteurs :</strong><br>
                                    <div class="bg-light p-3 rounded mt-2">
                                        ${eleve.parents_details.replace(/\n/g, '<br>')}
                                    </div>
                                </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                `;
                
                document.getElementById('studentDetailsContent').innerHTML = content;
                const modal = new bootstrap.Modal(document.getElementById('viewStudentModal'));
                modal.show();
            } else {
                alert('❌ ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('❌ Une erreur est survenue lors du chargement');
        });
    }
    
    function editStudent(id) {
        // Pour l'instant, rediriger vers une page d'édition
        // Vous pourriez aussi charger le formulaire dans un modal
        window.location.href = `edit_eleve.php?id=${id}`;
    }
    
    function confirmDeleteStudent(id) {
        document.getElementById('deleteStudentId').value = id;
        const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        modal.show();
    }
    
    // Confirmation de suppression
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function() {
            const id = document.getElementById('deleteStudentId').value;
            
            fetch('actions/eleve_action.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=delete&id=${id}`
            })
            .then(response => response.json())
            .then(data => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal'));
                modal.hide();
                
                if (data.success) {
                    alert('✅ ' + data.message);
                    // Supprimer la ligne du tableau
                    document.querySelector(`tr[data-id="${id}"]`).remove();
                    
                    // Mettre à jour le compteur
                    const countElement = document.querySelector('.text-muted');
                    if (countElement) {
                        const text = countElement.textContent;
                        const match = text.match(/sur (\d+) élève/);
                        if (match) {
                            const newTotal = parseInt(match[1]) - 1;
                            countElement.textContent = text.replace(/sur \d+ élève/, `sur ${newTotal} élève`);
                        }
                    }
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('❌ Une erreur est survenue');
            });
        });
    }
    
    function generateAvatarHTML(nom, prenom, size = 40) {
        const initial = (prenom.charAt(0) + nom.charAt(0)).toUpperCase();
        const colors = ['#4361ee', '#3a0ca3', '#f72585', '#4cc9f0', '#7209b7'];
        const color = colors[Math.floor(Math.random() * colors.length)];
        
        return `
            <div style="width: ${size}px; height: ${size}px; background-color: ${color}; 
                        color: white; border-radius: 50%; display: inline-flex; 
                        align-items: center; justify-content: center; 
                        font-weight: bold; font-size: ${size * 0.4}px;">
                ${initial}
            </div>
        `;
    }
    
    // =================== PAGINATION ===================
    // La pagination fonctionne avec les liens HTML standards
    // Vous pourriez ajouter du AJAX pour une pagination sans rechargement
    
    // =================== TOOLTIPS ===================
    // Initialiser les tooltips Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});