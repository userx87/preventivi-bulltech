<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Nuovo Preventivo MSP</h1>
                <p class="text-muted">Step 5 di 6: Pacchetto Ore e Note</p>
            </div>
            <a href="index.php?page=wizard&action=cancel" class="btn btn-secondary">
                <i class="fas fa-times"></i> Annulla
            </a>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="wizard-container">
        <div class="wizard-progress">
            <div class="wizard-step completed" data-step="1">
                <div class="wizard-step-circle">1</div>
                <div class="wizard-step-label">Cliente</div>
            </div>
            <div class="wizard-step completed" data-step="2">
                <div class="wizard-step-circle">2</div>
                <div class="wizard-step-label">Contratto</div>
            </div>
            <div class="wizard-step completed" data-step="3">
                <div class="wizard-step-circle">3</div>
                <div class="wizard-step-label">Dispositivi</div>
            </div>
            <div class="wizard-step completed" data-step="4">
                <div class="wizard-step-circle">4</div>
                <div class="wizard-step-label">Servizi</div>
            </div>
            <div class="wizard-step active" data-step="5">
                <div class="wizard-step-circle">5</div>
                <div class="wizard-step-label">Pacchetto Ore</div>
            </div>
            <div class="wizard-step" data-step="6">
                <div class="wizard-step-circle">6</div>
                <div class="wizard-step-label">Riepilogo</div>
            </div>
        </div>

        <!-- Step Content -->
        <div class="row">
            <div class="col-lg-8">
                <form id="wizard-form" method="post" action="index.php?page=wizard&action=next">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                    <!-- Hours & Notes -->
                    <div class="dashboard-card">
                        <h5 class="mb-3">
                            <i class="fas fa-clock"></i> Pacchetto Ore Assistenza
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Pacchetto Ore Assistenza</label>
                                <select class="form-control" name="hours" id="hours-select">
                                    <option value="">Nessuno</option>
                                    <?php
                                    $hour_packages = dbFetchAll("SELECT * FROM hour_packages WHERE is_active = 1 ORDER BY hours ASC");
                                    foreach ($hour_packages as $package):
                                        $base_cost = $package['hours'] * HOURLY_RATE;
                                        $discount = $base_cost * ($package['discount_percentage'] / 100);
                                        $final_cost = $base_cost - $discount;
                                    ?>
                                        <option value="<?php echo $package['hours']; ?>"
                                                data-description="<?php echo htmlspecialchars($package['description'] ?? ''); ?>"
                                                data-cost="<?php echo $final_cost; ?>"
                                                <?php echo ($wizard_data['hours'] ?? '') == $package['hours'] ? 'selected' : ''; ?>>
                                            <?php echo $package['hours']; ?> ore - <?php echo formatCurrency($final_cost); ?>/mese (<?php echo $package['discount_percentage']; ?>% sconto)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="form-text text-muted mt-1" id="hours-description">
                                    <?php if (!empty($wizard_data['hours'])): ?>
                                        <?php
                                        $selected_package = dbFetch("SELECT description FROM hour_packages WHERE hours = ? AND is_active = 1", [$wizard_data['hours']]);
                                        echo htmlspecialchars($selected_package['description'] ?? 'Pacchetto ore di assistenza tecnica');
                                        ?>
                                    <?php else: ?>
                                        Seleziona un pacchetto per vedere i dettagli
                                    <?php endif; ?>
                                </small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Valido fino</label>
                                <input type="date" class="form-control" name="valid_until"
                                       value="<?php echo $wizard_data['valid_until']; ?>">
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="form-label">Note aggiuntive</label>
                            <textarea class="form-control" name="notes" rows="3"
                                      placeholder="Eventuali note per il preventivo..."><?php echo sanitize($wizard_data['notes'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Navigation -->
            <div class="col-lg-4">
                <div class="dashboard-card sticky-top">
                    <div class="d-grid gap-2">
                        <button type="submit" form="wizard-form" class="btn btn-primary btn-lg">
                            <i class="fas fa-arrow-right"></i> Avanti
                        </button>
                        <a href="index.php?page=wizard&action=previous" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Indietro
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enhanced hours package selection with real-time feedback
    const hoursSelect = document.querySelector('select[name="hours"]');
    const hoursDescription = document.getElementById('hours-description');

    if (hoursSelect && hoursDescription) {
        hoursSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (this.value) {
                const description = selectedOption.getAttribute('data-description') || 'Pacchetto ore di assistenza tecnica';
                hoursDescription.textContent = description;
                console.log('Pacchetto ore selezionato:', selectedOption.text);
            } else {
                hoursDescription.textContent = 'Seleziona un pacchetto per vedere i dettagli';
            }
        });
    }
});
</script>

<?php include 'src/views/layout/footer.php'; ?>