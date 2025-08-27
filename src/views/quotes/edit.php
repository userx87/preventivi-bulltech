<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Modifica Preventivo</h1>
                <p class="text-muted">Modifica il preventivo #<?php echo sanitize($quote['quote_number']); ?></p>
            </div>
            <a href="index.php?page=quotes&action=view&id=<?php echo $quote['id']; ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Torna al preventivo
            </a>
        </div>
    </div>

    <?php if (isset($error) && $error): ?>
        <div class="alert alert-danger"><?php echo sanitize($error); ?></div>
    <?php endif; ?>

    <div class="dashboard-card">
        <form method="post" action="index.php?page=quotes&action=edit&id=<?php echo $quote['id']; ?>" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Informazioni Preventivo</h5>

                    <div class="mb-3">
                        <label for="client_id" class="form-label">Cliente <span class="text-danger">*</span></label>
                        <select class="form-select" id="client_id" name="client_id" required>
                            <option value="">Seleziona un cliente...</option>
                            <?php foreach ($clients as $client): ?>
                                <option value="<?php echo $client['id']; ?>"
                                        <?php echo ($data['client_id'] ?? $quote['client_id']) == $client['id'] ? 'selected' : ''; ?>>
                                    <?php echo sanitize($client['company_name']); ?> - <?php echo sanitize($client['contact_person']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">
                            Seleziona un cliente
                        </div>
                        <?php if (isset($data['errors']['client_id'])): ?>
                            <div class="text-danger small"><?php echo sanitize($data['errors']['client_id']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="msp_contract_id" class="form-label">Contratto MSP</label>
                        <select class="form-select" id="msp_contract_id" name="msp_contract_id">
                            <option value="">Nessun contratto MSP</option>
                            <?php foreach ($contracts as $contract): ?>
                                <option value="<?php echo $contract['id']; ?>"
                                        <?php echo ($data['msp_contract_id'] ?? $quote['msp_contract_id']) == $contract['id'] ? 'selected' : ''; ?>>
                                    <?php echo sanitize($contract['display_name']); ?> - €<?php echo number_format($contract['monthly_price'], 2); ?>/mese
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Opzionale: seleziona un contratto MSP esistente</small>
                    </div>

                    <div class="mb-3">
                        <label for="valid_until" class="form-label">Valido fino al</label>
                        <input type="date" class="form-control" id="valid_until" name="valid_until"
                               value="<?php echo sanitize($data['valid_until'] ?? $quote['valid_until']); ?>">
                        <small class="form-text text-muted">Lascia vuoto per data predefinita (30 giorni)</small>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Note</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"
                                  placeholder="Eventuali note aggiuntive..."><?php echo sanitize($data['notes'] ?? $quote['notes']); ?></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <h5 class="mb-3">Totali</h5>

                    <div class="mb-3">
                        <label for="total_monthly" class="form-label">Totale Mensile (€)</label>
                        <input type="number" class="form-control" id="total_monthly" name="total_monthly"
                               value="<?php echo sanitize($data['total_monthly'] ?? $quote['total_monthly']); ?>" step="0.01" min="0">
                        <small class="form-text text-muted">Totale mensile del preventivo</small>
                    </div>

                    <div class="mb-3">
                        <label for="total_annual" class="form-label">Totale Annuale (€)</label>
                        <input type="number" class="form-control" id="total_annual" name="total_annual"
                               value="<?php echo sanitize($data['total_annual'] ?? $quote['total_annual']); ?>" step="0.01" min="0">
                        <small class="form-text text-muted">Totale annuale del preventivo</small>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Nota:</strong> Modificando i totali qui, questi sovrascriveranno eventuali calcoli precedenti.
                    </div>

                    <div class="mt-4">
                        <h6>Informazioni Preventivo</h6>
                        <div class="row">
                            <div class="col-sm-6">
                                <small class="text-muted">Stato:</small><br>
                                <span class="badge bg-<?php echo $quote['status'] === 'accepted' ? 'success' : ($quote['status'] === 'sent' ? 'primary' : 'secondary'); ?>">
                                    <?php echo ucfirst($quote['status']); ?>
                                </span>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted">Creato il:</small><br>
                                <?php echo date('d/m/Y', strtotime($quote['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <a href="index.php?page=quotes&action=view&id=<?php echo $quote['id']; ?>" class="btn btn-secondary me-2">
                    <i class="fas fa-times"></i> Annulla
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Salva Modifiche
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calculate annual total based on monthly
    const monthlyInput = document.getElementById('total_monthly');
    const annualInput = document.getElementById('total_annual');

    if (monthlyInput && annualInput) {
        monthlyInput.addEventListener('input', function() {
            const monthly = parseFloat(this.value) || 0;
            annualInput.value = (monthly * 12).toFixed(2);
        });
    }
});
</script>

<?php include 'src/views/layout/footer.php'; ?>