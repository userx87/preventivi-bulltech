<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Nuovo Preventivo MSP</h1>
                <p class="text-muted">Step 6 di 6: Riepilogo Finale</p>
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
            <div class="wizard-step completed" data-step="5">
                <div class="wizard-step-circle">5</div>
                <div class="wizard-step-label">Pacchetto Ore</div>
            </div>
            <div class="wizard-step active" data-step="6">
                <div class="wizard-step-circle">6</div>
                <div class="wizard-step-label">Riepilogo</div>
            </div>
        </div>

        <?php if (isset($error) && $error): ?>
            <div class="alert alert-danger"><?php echo sanitize($error); ?></div>
        <?php endif; ?>

        <!-- Step Content -->
        <div class="row">
            <div class="col-lg-8">
                <form id="wizard-form" method="post" action="index.php?page=wizard&action=next">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <!-- Client Information -->
                    <div class="dashboard-card mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-user"></i> Informazioni Cliente
                        </h5>
                        <?php
                        $client = dbFetch("SELECT * FROM clients WHERE id = ?", [$wizard_data['client_id']]);
                        if ($client):
                        ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong><?php echo sanitize($client['company_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo sanitize($client['contact_person']); ?></small>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <small class="text-muted">
                                        <i class="fas fa-envelope"></i> <?php echo sanitize($client['email']); ?><br>
                                        <?php if (!empty($client['phone'])): ?>
                                            <i class="fas fa-phone"></i> <?php echo sanitize($client['phone']); ?>
                                        <?php endif; ?>
                                    </small>
                                </div>
                            </div>
                        <?php else: ?>
                            <p class="text-danger">Cliente non selezionato</p>
                        <?php endif; ?>
                    </div>

                    <!-- MSP Contract -->
                    <div class="dashboard-card mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-file-contract"></i> Contratto MSP
                        </h5>
                        <?php if (!empty($wizard_data['msp_contract_id'])): ?>
                            <?php
                            $contract = dbFetch("SELECT * FROM msp_contracts WHERE id = ?", [$wizard_data['msp_contract_id']]);
                            if ($contract):
                            ?>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?php echo sanitize($contract['display_name']); ?></strong><br>
                                        <small class="text-muted"><?php echo sanitize($contract['description']); ?></small>
                                    </div>
                                    <span class="badge bg-success fs-6"><?php echo formatCurrency($contract['monthly_price']); ?>/mese</span>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="text-muted">Nessun contratto MSP selezionato</p>
                        <?php endif; ?>
                    </div>

                    <!-- Devices -->
                    <div class="dashboard-card mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-desktop"></i> Dispositivi Configurati
                        </h5>
                        <?php if (!empty($wizard_data['devices'])): ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Dispositivo</th>
                                            <th class="text-center">Quantità</th>
                                            <th class="text-center">Punti</th>
                                            <th class="text-end">Totale</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $totalDevicePoints = 0;
                                        foreach ($wizard_data['devices'] as $device_id => $device_data):
                                            if ($device_data['quantity'] > 0):
                                                $device = dbFetch("SELECT display_name, points FROM device_types WHERE id = ?", [$device_id]);
                                                $totalDevicePoints += $device_data['points'];
                                        ?>
                                            <tr>
                                                <td><?php echo sanitize($device['display_name']); ?></td>
                                                <td class="text-center"><?php echo $device_data['quantity']; ?></td>
                                                <td class="text-center"><?php echo $device['points']; ?> × <?php echo $device_data['quantity']; ?></td>
                                                <td class="text-end"><?php echo $device_data['points']; ?></td>
                                            </tr>
                                        <?php
                                            endif;
                                        endforeach;
                                        ?>
                                        <tr class="table-light fw-bold">
                                            <td>Totale</td>
                                            <td class="text-center">
                                                <?php echo array_sum(array_column($wizard_data['devices'], 'quantity')); ?>
                                            </td>
                                            <td class="text-center"><?php echo $totalDevicePoints; ?> punti</td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">Nessun dispositivo configurato</p>
                        <?php endif; ?>
                    </div>

                    <!-- Additional Services -->
                    <div class="dashboard-card mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-concierge-bell"></i> Servizi Aggiuntivi
                        </h5>
                        <?php if (!empty($wizard_data['services'])): ?>
                            <div class="row">
                                <?php
                                $totalServices = 0;
                                foreach ($wizard_data['services'] as $service_data):
                                    // Handle both array format (from step 4) and scalar format (backward compatibility)
                                    $service_id = is_array($service_data) ? $service_data['id'] : $service_data;
                                    $licenses = is_array($service_data) ? ($service_data['licenses'] ?? 1) : 1;

                                    $service = dbFetch("SELECT display_name, monthly_price FROM additional_services WHERE id = ?", [$service_id]);
                                    if ($service && isset($service['monthly_price']) && is_numeric($service['monthly_price'])) {
                                        $totalServices += $service['monthly_price'] * $licenses;
                                    } else {
                                        // Log error for monitoring but continue processing to prevent crashes
                                        error_log("[STEP6] Service calculation skipped - ID: " . ($service_id ?? 'unknown') . ", Service: " . json_encode($service));
                                        continue;
                                    }
                                ?>
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex justify-content-between">
                                            <span><?php echo sanitize($service['display_name'] ?? 'Servizio sconosciuto'); ?></span>
                                            <span class="badge bg-info"><?php echo formatCurrency(($service['monthly_price'] ?? 0) * $licenses); ?>/mese</span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">Nessun servizio aggiuntivo selezionato</p>
                        <?php endif; ?>
                    </div>

                    <!-- Hours Package -->
                    <div class="dashboard-card">
                        <h5 class="mb-3">
                            <i class="fas fa-clock"></i> Pacchetto Ore Assistenza
                        </h5>
                        <?php if (!empty($wizard_data['hours'])): ?>
                            <?php
                            $selected_package = dbFetch("SELECT * FROM hour_packages WHERE hours = ? AND is_active = 1", [$wizard_data['hours']]);
                            if ($selected_package):
                                $base_cost = $selected_package['hours'] * HOURLY_RATE;
                                $discount = $base_cost * ($selected_package['discount_percentage'] / 100);
                                $final_cost = $base_cost - $discount;
                            ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong><?php echo $selected_package['hours']; ?> ore assistenza</strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($selected_package['description'] ?? 'Pacchetto ore di assistenza tecnica'); ?></small>
                                    </div>
                                    <div class="col-md-6 text-md-end">
                                        <span class="badge bg-success"><?php echo formatCurrency($final_cost); ?>/mese</span>
                                        <?php if ($selected_package['discount_percentage'] > 0): ?>
                                            <br><small class="text-muted"><?php echo $selected_package['discount_percentage']; ?>% sconto applicato</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="text-muted">Nessun pacchetto ore selezionato</p>
                        <?php endif; ?>

                        <!-- Notes -->
                        <?php if (!empty($wizard_data['notes'])): ?>
                            <hr>
                            <h6>Note aggiuntive:</h6>
                            <p class="text-muted"><?php echo nl2br(sanitize($wizard_data['notes'])); ?></p>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Summary Sidebar -->
            <div class="col-lg-4">
                <div class="dashboard-card sticky-top">
                    <h5 class="mb-3">
                        <i class="fas fa-calculator"></i> Riepilogo Costi
                    </h5>

                    <div class="cost-breakdown">
                        <!-- MSP Contract -->
                        <?php if (!empty($wizard_data['msp_contract_id'])): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Contratto MSP</span>
                                <span><?php echo formatCurrency($contract['monthly_price'] ?? 0); ?>/mese</span>
                            </div>
                        <?php endif; ?>

                        <!-- RMM Costs for Medium/Premium -->
                        <?php if (!empty($wizard_data['msp_contract_id']) && $wizard_data['msp_contract_id'] >= 2): ?>
                            <?php
                            $rmm_devices = 0;
                            foreach (['PC', 'Server'] as $device_type_name) {
                                $device_type = dbFetch("SELECT id FROM device_types WHERE name = ?", [$device_type_name]);
                                if ($device_type && isset($wizard_data['devices'][$device_type['id']])) {
                                    $rmm_devices += $wizard_data['devices'][$device_type['id']]['quantity'];
                                }
                            }
                            $rmm_cost = $rmm_devices * RMM_COST_PER_DEVICE;
                            ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span>RMM (<?php echo $rmm_devices; ?> dispositivi)</span>
                                <span><?php echo formatCurrency($rmm_cost); ?>/mese</span>
                            </div>
                        <?php endif; ?>

                        <!-- Additional Services -->
                        <?php if (!empty($wizard_data['services'])): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Servizi aggiuntivi</span>
                                <span><?php echo formatCurrency($totalServices); ?>/mese</span>
                            </div>
                        <?php endif; ?>

                        <!-- Hours Package -->
                        <?php if (!empty($wizard_data['hours'])): ?>
                            <?php
                            // Find the selected hour package from the pre-loaded data
                            $selected_hour_package = null;
                            if (!empty($hour_packages)) {
                                foreach ($hour_packages as $package) {
                                    if ($package['hours'] == $wizard_data['hours']) {
                                        $selected_hour_package = $package;
                                        break;
                                    }
                                }
                            }

                            if ($selected_hour_package) {
                                $hours_cost = $selected_hour_package['hours'] * HOURLY_RATE;
                                $discount = $hours_cost * ($selected_hour_package['discount_percentage'] / 100);
                                $final_hours_cost = $hours_cost - $discount;
                            ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><?php echo $selected_hour_package['hours']; ?> ore assistenza (<?php echo $selected_hour_package['discount_percentage']; ?>% sconto)</span>
                                    <span><?php echo formatCurrency($final_hours_cost); ?>/mese</span>
                                </div>
                            <?php } ?>
                        <?php endif; ?>

                        <hr class="my-3">

                        <div class="d-flex justify-content-between mb-2 fw-bold">
                            <span>Totale Mensile</span>
                            <span class="text-success"><?php echo formatCurrency($totals['monthly']); ?>/mese</span>
                        </div>

                        <div class="d-flex justify-content-between fw-bold">
                            <span>Totale Annuale</span>
                            <span class="text-primary"><?php echo formatCurrency($totals['annual']); ?>/anno</span>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-grid gap-2">
                        <button type="submit" form="wizard-form" class="btn btn-success btn-lg">
                            <i class="fas fa-check"></i> Crea Preventivo
                        </button>
                        <a href="index.php?page=wizard&action=previous" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Modifica
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirm before creating quote
    const createButton = document.querySelector('button[type="submit"]');
    if (createButton) {
        createButton.addEventListener('click', function(e) {
            if (!confirm('Sei sicuro di voler creare questo preventivo?')) {
                e.preventDefault();
                return false;
            }
        });
    }
});
</script>

<?php include 'src/views/layout/footer.php'; ?>