<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Nuovo Preventivo MSP</h1>
                <p class="text-muted">Step 1 di 6: Selezione Cliente</p>
            </div>
            <a href="index.php?page=wizard&action=cancel" class="btn btn-secondary">
                <i class="fas fa-times"></i> Annulla
            </a>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="wizard-container">
        <div class="wizard-progress">
            <div class="wizard-step active" data-step="1">
                <div class="wizard-step-circle">1</div>
                <div class="wizard-step-label">Cliente</div>
            </div>
            <div class="wizard-step" data-step="2">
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
                <div class="col-md-8">
                    <h5 class="mb-4">Seleziona il Cliente</h5>

                    <form method="post" action="index.php?page=wizard&action=next">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <div class="mb-3">
                            <label for="client_search" class="form-label">Cerca Cliente</label>
                            <input type="text" class="form-control" id="client_search"
                                   placeholder="Digita il nome dell'azienda o del referente...">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Seleziona Cliente <span class="text-danger">*</span></label>
                            <div class="client-list" style="max-height: 300px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 0.375rem; padding: 1rem;">
                                <?php if (empty($clients)): ?>
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-users fa-2x mb-2"></i>
                                        <p>Nessun cliente trovato</p>
                                        <a href="index.php?page=clients&action=create" class="btn btn-primary btn-sm" target="_blank">
                                            <i class="fas fa-plus"></i> Crea Nuovo Cliente
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($clients as $client): ?>
                                        <div class="form-check client-item mb-3">
                                            <input class="form-check-input" type="radio" name="client_id"
                                                   value="<?php echo $client['id']; ?>" id="client_<?php echo $client['id']; ?>"
                                                   <?php echo ($wizard_data['client_id'] ?? '') == $client['id'] ? 'checked' : ''; ?>>
                                            <label class="form-check-label w-100" for="client_<?php echo $client['id']; ?>">
                                                <div class="client-info">
                                                    <strong><?php echo sanitize($client['company_name']); ?></strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-user"></i> <?php echo sanitize($client['contact_person']); ?>
                                                    </small>
                                                </div>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <div></div> <!-- Empty div for spacing -->
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-arrow-right"></i> Avanti
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-md-4">
                    <div class="dashboard-card">
                        <h6 class="mb-3">Informazioni</h6>
                        <div class="text-muted">
                            <p><i class="fas fa-info-circle"></i> Seleziona il cliente per cui vuoi creare il preventivo MSP.</p>
                            <p><i class="fas fa-user-plus"></i> Se il cliente non è presente nell'elenco, puoi crearlo prima di continuare.</p>
                            <hr>
                            <p><strong>Step successivi:</strong></p>
                            <ul class="list-unstyled small">
                                <li><i class="fas fa-check text-muted"></i> Selezione contratto MSP</li>
                                <li><i class="fas fa-check text-muted"></i> Configurazione dispositivi</li>
                                <li><i class="fas fa-check text-muted"></i> Servizi aggiuntivi</li>
                                <li><i class="fas fa-check text-muted"></i> Pacchetto ore assistenza</li>
                                <li><i class="fas fa-check text-muted"></i> Riepilogo e conferma</li>
                            </ul>
                        </div>
                    </div>

                    <?php if (!empty($clients)): ?>
                        <div class="dashboard-card mt-3">
                            <h6 class="mb-3">Clienti Recenti</h6>
                            <?php foreach (array_slice($clients, 0, 3) as $client): ?>
                                <div class="d-flex align-items-center mb-2">
                                    <div class="flex-grow-1">
                                        <small><strong><?php echo sanitize($client['company_name']); ?></strong></small><br>
                                        <small class="text-muted"><?php echo sanitize($client['contact_person']); ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Client search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('client_search');
    const clientItems = document.querySelectorAll('.client-item');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();

            clientItems.forEach(function(item) {
                const clientName = item.querySelector('.client-info strong').textContent.toLowerCase();
                const contactName = item.querySelector('.client-info small').textContent.toLowerCase();

                if (clientName.includes(searchTerm) || contactName.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }

    // Auto-refresh client list if new client was created
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('refreshed') === '1') {
        location.reload();
    }
});
</script>

<?php include 'src/views/layout/footer.php'; ?>