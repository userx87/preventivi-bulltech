<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Nuovo Preventivo MSP</h1>
                <p class="text-muted">Step 3 di 6: Configurazione Dispositivi</p>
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
            <div class="wizard-step active" data-step="3">
                <div class="wizard-step-circle">3</div>
                <div class="wizard-step-label">Dispositivi</div>
            </div>
            <div class="wizard-step" data-step="4">
                <div class="wizard-step-circle">4</div>
                <div class="wizard-step-label">Servizi</div>
            </div>
            <div class="wizard-step" data-step="5">
                <div class="wizard-step-circle">5</div>
                <div class="wizard-step-label">Pacchetto Ore</div>
            </div>
            <div class="wizard-step" data-step="6">
                <div class="wizard-step-circle">6</div>
                <div class="wizard-step-label">Riepilogo</div>
            </div>
        </div>

        <!-- Step Content -->
        <div class="dashboard-card">
            <form method="post" action="index.php?page=wizard&action=next">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="row">
                    <div class="col-md-8">
                        <h5 class="mb-4">Configura i Dispositivi</h5>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Sistema a Punti:</strong> Ogni dispositivo ha un valore in punti che determina il livello di servizio MSP.
                        </div>

                        <div class="device-config">
                            <?php foreach ($device_types as $device): ?>
                                <div class="device-item mb-4 p-3 border rounded">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <h6><?php echo sanitize($device['display_name']); ?></h6>
                                            <small class="text-muted"><?php echo sanitize($device['description']); ?></small>
                                            <br>
                                            <span class="badge bg-primary"><?php echo $device['points']; ?> punti</span>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Quantità</label>
                                            <input type="number" class="form-control device-quantity"
                                                   name="device_<?php echo $device['id']; ?>"
                                                   value="<?php echo $wizard_data['devices'][$device['id']]['quantity'] ?? 0; ?>"
                                                   min="0" max="999">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Totale Punti</label>
                                            <input type="text" class="form-control device-total"
                                                   value="0" readonly>
                                            <small class="text-muted">Auto-calcolato</small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="dashboard-card sticky-top">
                            <h6 class="mb-3">Riepilogo Dispositivi</h6>

                            <div class="mb-3">
                                <strong>Totale Dispositivi:</strong>
                                <span id="total-devices" class="float-end">0</span>
                            </div>

                            <div class="mb-3">
                                <strong>Totale Punti:</strong>
                                <span id="total-points" class="float-end badge bg-primary">0</span>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <strong>Livello di Servizio:</strong>
                                <div id="service-level" class="mt-1">
                                    <span class="badge bg-secondary">Nessuno</span>
                                </div>
                            </div>

                            <div class="alert alert-light small">
                                <strong>Legenda:</strong>
                                <ul class="mb-0 mt-2">
                                    <li><span class="badge bg-light text-dark">0-50</span> Base</li>
                                    <li><span class="badge bg-info">51-150</span> Standard</li>
                                    <li><span class="badge bg-warning">151-300</span> Premium</li>
                                    <li><span class="badge bg-danger">300+</span> Enterprise</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="index.php?page=wizard&action=previous" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Indietro
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-arrow-right"></i> Avanti
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInputs = document.querySelectorAll('.device-quantity');
    const totalDevicesEl = document.getElementById('total-devices');
    const totalPointsEl = document.getElementById('total-points');
    const serviceLevelEl = document.getElementById('service-level');

    function updateTotals() {
        let totalDevices = 0;
        let totalPoints = 0;

        quantityInputs.forEach(function(input) {
            const quantity = parseInt(input.value) || 0;
            const pointsPerDevice = 15; // Default points, should be dynamic
            const deviceItem = input.closest('.device-item');
            const pointsBadge = deviceItem.querySelector('.badge');
            const pointsValue = parseInt(pointsBadge.textContent) || 0;

            // Update individual device total
            const deviceTotalEl = deviceItem.querySelector('.device-total');
            const deviceTotal = quantity * pointsValue;
            deviceTotalEl.value = deviceTotal;

            totalDevices += quantity;
            totalPoints += deviceTotal;
        });

        // Update totals
        totalDevicesEl.textContent = totalDevices;
        totalPointsEl.textContent = totalPoints;

        // Update service level
        let serviceLevel = 'Nessuno';
        let badgeClass = 'bg-secondary';

        if (totalPoints > 0 && totalPoints <= 50) {
            serviceLevel = 'Base';
            badgeClass = 'bg-light text-dark';
        } else if (totalPoints <= 150) {
            serviceLevel = 'Standard';
            badgeClass = 'bg-info';
        } else if (totalPoints <= 300) {
            serviceLevel = 'Premium';
            badgeClass = 'bg-warning';
        } else {
            serviceLevel = 'Enterprise';
            badgeClass = 'bg-danger';
        }

        serviceLevelEl.innerHTML = `<span class="badge ${badgeClass}">${serviceLevel}</span>`;
    }

    // Add event listeners
    quantityInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
        input.addEventListener('change', updateTotals);
    });

    // Initial calculation
    updateTotals();

    // Auto-save draft every 30 seconds
    setInterval(function() {
        // Could implement auto-save functionality here
        console.log('Auto-save would happen here');
    }, 30000);
});
</script>

<?php include 'src/views/layout/footer.php'; ?>