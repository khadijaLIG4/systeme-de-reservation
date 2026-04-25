<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-eye"></i> Détails de la salle</h2>
    <a href="index.php?url=membre/salles" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?php echo htmlspecialchars($salle['nom']); ?></h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Type:</strong> 
                        <span class="badge bg-info"><?php echo htmlspecialchars($salle['type_salle']); ?></span>
                    </div>
                    <div class="col-md-6">
                        <strong>Capacité:</strong> <?php echo htmlspecialchars($salle['capacite']); ?> personnes
                    </div>
                </div>
                
                <div class="mb-3">
                    <strong>Équipements:</strong><br>
                    <?php echo htmlspecialchars($salle['equipements'] ?: 'Non spécifié'); ?>
                </div>
                
                <?php if (!empty($salle['description'])): ?>
                    <div class="mb-3">
                        <strong>Description:</strong><br>
                        <?php echo htmlspecialchars($salle['description']); ?>
                    </div>
                <?php endif; ?>
                
                <div class="d-flex justify-content-between">
                    <a href="index.php?url=membre/salles" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour à la liste
                    </a>
                    <a href="index.php?url=membre/addReservation&salle_id=<?php echo $salle['id']; ?>" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Réserver cette salle
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Disponibilités</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="date" class="form-label">Choisir une date:</label>
                    <input type="date" class="form-control" id="date" value="<?php echo htmlspecialchars($selectedDate); ?>" 
                           min="<?php echo date('Y-m-d'); ?>">
                </div>
                
                <div class="availability-list">
                    <h6>Créneaux disponibles:</h6>
                    <?php if (empty($reservations)): ?>
                        <p class="text-muted">Veuillez sélectionner une date</p>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($creneaux as $creneau): ?>
                                <?php
                                $isAvailable = isset($reservations[$creneau['id']]) && $reservations[$creneau['id']];
                                $badgeClass = $isAvailable ? 'success' : 'danger';
                                $icon = $isAvailable ? 'check-circle' : 'x-circle';
                                $text = $isAvailable ? 'Disponible' : 'Indisponible';
                                ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?php echo htmlspecialchars($creneau['libelle']); ?></strong><br>
                                        <small class="text-muted">
                                            <?php echo date('H:i', strtotime($creneau['heure_debut'])); ?> - 
                                            <?php echo date('H:i', strtotime($creneau['heure_fin'])); ?>
                                        </small>
                                    </div>
                                    <span class="badge bg-<?php echo $badgeClass; ?>">
                                        <i class="bi bi-<?php echo $icon; ?>"></i> <?php echo $text; ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="mt-3">
                            <a href="index.php?url=membre/addReservation&salle_id=<?php echo $salle['id']; ?>&date=<?php echo htmlspecialchars($selectedDate); ?>" 
                               class="btn btn-primary w-100">
                                <i class="bi bi-plus-circle"></i> Faire une réservation
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('date');
    
    dateInput.addEventListener('change', function() {
        const url = new URL(window.location);
        url.searchParams.set('date', this.value);
        window.location.href = url.toString();
    });
});
</script>
