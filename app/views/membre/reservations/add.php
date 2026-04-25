<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-plus-circle"></i> Nouvelle réservation</h2>
    <a href="index.php?url=membre/salles" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="index.php?url=membre/addReservation" id="reservationForm">
            <input type="hidden" name="csrf_token" value="<?php echo Session::generateCSRFToken(); ?>">
            
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="salle_id" class="form-label">Salle *</label>
                        <select class="form-select" id="salle_id" name="salle_id" required>
                            <option value="">Sélectionner une salle...</option>
                            <?php foreach ($salles as $salle): ?>
                                <option value="<?php echo $salle['id']; ?>" 
                                        <?php echo ($old['salle_id'] ?? ($selectedSalle['id'] ?? '')) == $salle['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($salle['nom']); ?> (<?php echo htmlspecialchars($salle['capacite']); ?> pers.)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['salle_id'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['salle_id']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="date_reservation" class="form-label">Date *</label>
                        <input type="date" class="form-control" id="date_reservation" name="date_reservation" 
                               value="<?php echo htmlspecialchars($old['date_reservation'] ?? ''); ?>" 
                               min="<?php echo date('Y-m-d'); ?>" required>
                        <?php if (isset($errors['date_reservation'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['date_reservation']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="creneau_id" class="form-label">Créneau *</label>
                        <select class="form-select" id="creneau_id" name="creneau_id" required disabled>
                            <option value="">Sélectionner d'abord une salle et une date...</option>
                        </select>
                        <?php if (isset($errors['creneau_id'])): ?>
                            <div class="text-danger small"><?php echo htmlspecialchars($errors['creneau_id']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($errors['general']); ?></div>
            <?php endif; ?>
            
            <div class="d-flex justify-content-between">
                <a href="index.php?url=membre/salles" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Créer la réservation
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const salleSelect = document.getElementById('salle_id');
    const dateInput = document.getElementById('date_reservation');
    const creneauSelect = document.getElementById('creneau_id');
    
    function loadAvailableSlots() {
        const salleId = salleSelect.value;
        const date = dateInput.value;
        
        if (salleId && date) {
            fetch(`index.php?url=membre/getAvailableSlots&salle_id=${salleId}&date=${date}`)
                .then(response => response.json())
                .then(data => {
                    creneauSelect.innerHTML = '<option value="">Sélectionner un créneau...</option>';
                    creneauSelect.disabled = false;
                    
                    data.forEach(slot => {
                        const option = document.createElement('option');
                        option.value = slot.id;
                        option.textContent = `${slot.libelle} (${slot.heure_debut} - ${slot.heure_fin})`;
                        creneauSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    creneauSelect.innerHTML = '<option value="">Erreur lors du chargement</option>';
                    creneauSelect.disabled = true;
                });
        } else {
            creneauSelect.innerHTML = '<option value="">Sélectionner d\'abord une salle et une date...</option>';
            creneauSelect.disabled = true;
        }
    }
    
    salleSelect.addEventListener('change', loadAvailableSlots);
    dateInput.addEventListener('change', loadAvailableSlots);
});
</script>
