<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Nuovo Preventivo MSP</h1>
                <p class="text-muted">Step 2 di 6: Selezione Contratto MSP</p>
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
            <div class="wizard-step active" data-step="2">
                <div class="wizard-step-circle">2</div>
                <div class="wizard-step-label">Contratto</div>
            </div>
            <div class="wizard-step" data-step="3">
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

        <?php if (isset($error) && $error): ?>
            <div class="alert alert-danger"><?php echo sanitize($error); ?></div>
        <?php endif; ?>

        <!-- Step Content -->
        <div class="dashboard-card">
            <div class="row">
                <div class="col-12">
                    <h5 class="mb-4">Seleziona il Contratto MSP</h5>

                    <form method="post" action="index.php?page=wizard&action=next">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <!-- No Contract Option -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="msp_contract_id"
                                       value="" id="no_contract"
                                       <?php echo empty($wizard_data['msp_contract_id'] ?? '') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="no_contract">
                                    <strong>Nessun contratto MSP</strong>
                                    <br>
                                    <small class="text-muted">Configura solo dispositivi e servizi aggiuntivi</small>
                                </label>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h6 class="mb-3">Contratti MSP Disponibili</h6>

                        <div class="row">
                            <?php foreach ($contracts as $contract): ?>
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100 <?php echo ($wizard_data['msp_contract_id'] ?? '') == $contract['id'] ? 'border-primary' : ''; ?>">
                                        <div class="card-header">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="msp_contract_id"
                                                       value="<?php echo $contract['id']; ?>" id="contract_<?php echo $contract['id']; ?>"
                                                       <?php echo ($wizard_data['msp_contract_id'] ?? '') == $contract['id'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label fw-bold" for="contract_<?php echo $contract['id']; ?>">
                                                    <?php echo sanitize($contract['display_name']); ?>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <span class="badge bg-success fs-6"><?php echo formatCurrency($contract['monthly_price']); ?>/mese</span>
                                            </div>

                                            <?php if (!empty($contract['description'])): ?>
                                                <p class="card-text small text-muted"><?php echo sanitize($contract['description']); ?></p>
                                            <?php endif; ?>

                                            <div class="contract-features">
                                                <?php
                                                // Get contract features from JSON field in msp_contracts table
                                                $contract_features = json_decode($contract['features'] ?? '[]', true);
                                                if (!empty($contract_features)):
                                                ?>
                                                    <ul class="list-unstyled small mb-0">
                                                        <?php foreach ($contract_features as $feature): ?>
                                                            <li><i class="fas fa-check text-success"></i> <?php echo sanitize($feature); ?></li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php else: ?>
                                                    <!-- Default features based on contract type -->
                                                    <?php if ($contract['name'] === 'basic'): ?>
                                                        <ul class="list-unstyled small mb-0">
                                                            <li><i class="fas fa-check text-success"></i> 2 interventi inclusi</li>
                                                            <li><i class="fas fa-check text-success"></i> SLA 4h</li>
                                                            <li><i class="fas fa-check text-success"></i> Assistenza remota</li>
                                                            <li><i class="fas fa-check text-success"></i> Monitoraggio base</li>
                                                        </ul>
                                                    <?php elseif ($contract['name'] === 'medium'): ?>
                                                        <ul class="list-unstyled small mb-0">
                                                            <li><i class="fas fa-check text-success"></i> 4 interventi inclusi</li>
                                                            <li><i class="fas fa-check text-success"></i> SLA 4h</li>
                                                            <li><i class="fas fa-check text-success"></i> Tutto Basic +</li>
                                                            <li><i class="fas fa-check text-success"></i> RMM obbligatorio</li>
                                                        </ul>
                                                    <?php elseif ($contract['name'] === 'premium'): ?>
                                                        <ul class="list-unstyled small mb-0">
                                                            <li><i class="fas fa-check text-success"></i> 6 interventi inclusi</li>
                                                            <li><i class="fas fa-check text-success"></i> SLA 1-2h</li>
                                                            <li><i class="fas fa-check text-success"></i> Tutto Medium +</li>
                                                            <li><i class="fas fa-check text-success"></i> Assistenza 24/7</li>
                                                        </ul>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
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

        <!-- Contract Details Modal -->
        <div class="modal fade" id="contractDetailsModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Dettagli Contratto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="contractDetailsContent">
                        <!-- Content will be loaded dynamically -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Highlight selected contract card
    const contractRadios = document.querySelectorAll('input[name="msp_contract_id"]');
    const contractCards = document.querySelectorAll('.card');

    contractRadios.forEach(function(radio) {
        radio.addEventListener('change', function() {
            // Remove border from all cards
            contractCards.forEach(function(card) {
                card.classList.remove('border-primary');
            });

            // Add border to selected card
            if (this.checked && this.value !== '') {
                this.closest('.card').classList.add('border-primary');
            }
        });
    });

    // Show contract details on card click
    contractCards.forEach(function(card) {
        card.addEventListener('click', function(e) {
            // Don't trigger if clicking on radio button
            if (e.target.type === 'radio') return;

            const radio = this.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
                radio.dispatchEvent(new Event('change'));
            }
        });
    });
});
</script>

<?php include 'src/views/layout/footer.php'; ?>