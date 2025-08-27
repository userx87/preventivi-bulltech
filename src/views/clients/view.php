<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title"><?php echo sanitize($client['company_name']); ?></h1>
                <p class="text-muted">Dettagli cliente</p>
            </div>
            <div>
                <a href="index.php?page=wizard&client_id=<?php echo $client['id']; ?>" class="btn btn-success me-2">
                    <i class="fas fa-plus"></i> Nuovo Preventivo
                </a>
                <a href="index.php?page=clients&action=edit&id=<?php echo $client['id']; ?>" class="btn btn-primary me-2">
                    <i class="fas fa-edit"></i> Modifica
                </a>
                <a href="index.php?page=clients" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Torna alla lista
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Client Information -->
        <div class="col-md-8">
            <div class="dashboard-card">
                <h5 class="mb-4">Informazioni Cliente</h5>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nome Azienda</label>
                            <p class="mb-0"><?php echo sanitize($client['company_name']); ?></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Referente</label>
                            <p class="mb-0"><?php echo sanitize($client['contact_person']); ?></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <p class="mb-0">
                                <a href="mailto:<?php echo sanitize($client['email']); ?>">
                                    <?php echo sanitize($client['email']); ?>
                                </a>
                            </p>
                        </div>

                        <?php if (!empty($client['phone'])): ?>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Telefono</label>
                                <p class="mb-0">
                                    <a href="tel:<?php echo sanitize($client['phone']); ?>">
                                        <?php echo sanitize($client['phone']); ?>
                                    </a>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <?php if (!empty($client['address'])): ?>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Indirizzo</label>
                                <p class="mb-0"><?php echo sanitize($client['address']); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($client['city'])): ?>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Città</label>
                                <p class="mb-0"><?php echo sanitize($client['city']); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($client['postal_code'])): ?>
                            <div class="mb-3">
                                <label class="form-label fw-bold">CAP</label>
                                <p class="mb-0"><?php echo sanitize($client['postal_code']); ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Data Creazione</label>
                            <p class="mb-0"><?php echo formatDate($client['created_at']); ?></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Ultimo Aggiornamento</label>
                            <p class="mb-0"><?php echo formatDate($client['updated_at']); ?></p>
                        </div>
                    </div>
                </div>

                <?php if (!empty($client['notes'])): ?>
                    <div class="mt-4">
                        <label class="form-label fw-bold">Note</label>
                        <p class="mb-0"><?php echo nl2br(sanitize($client['notes'])); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="col-md-4">
            <div class="dashboard-card">
                <h5 class="mb-3">Statistiche</h5>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Preventivi Totali</span>
                        <span class="badge bg-primary"><?php echo count($quotes); ?></span>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Preventivi Accettati</span>
                        <span class="badge bg-success">
                            <?php echo count(array_filter($quotes, function($q) { return $q['status'] === 'accepted'; })); ?>
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Valore Totale</span>
                        <span class="fw-bold">
                            <?php
                            $total_value = array_sum(array_column($quotes, 'total_monthly'));
                            echo formatCurrency($total_value);
                            ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-card">
                <h5 class="mb-3">Azioni Rapide</h5>

                <div class="d-grid gap-2">
                    <a href="index.php?page=wizard&client_id=<?php echo $client['id']; ?>" class="btn btn-success">
                        <i class="fas fa-plus"></i> Nuovo Preventivo
                    </a>
                    <a href="index.php?page=clients&action=edit&id=<?php echo $client['id']; ?>" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Modifica Cliente
                    </a>
                    <a href="mailto:<?php echo sanitize($client['email']); ?>" class="btn btn-outline-info">
                        <i class="fas fa-envelope"></i> Invia Email
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Quotes -->
    <?php if (!empty($quotes)): ?>
        <div class="row mt-4">
            <div class="col-12">
                <div class="dashboard-card">
                    <h5 class="mb-3">Preventivi Recenti</h5>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Numero</th>
                                    <th>Importo Mensile</th>
                                    <th>Stato</th>
                                    <th>Data Creazione</th>
                                    <th>Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($quotes as $quote): ?>
                                    <tr>
                                        <td><?php echo sanitize($quote['quote_number']); ?></td>
                                        <td><?php echo formatCurrency($quote['total_monthly']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php
                                                echo match($quote['status']) {
                                                    'draft' => 'secondary',
                                                    'sent' => 'warning',
                                                    'accepted' => 'success',
                                                    'rejected' => 'danger',
                                                    default => 'secondary'
                                                };
                                            ?>">
                                                <?php echo match($quote['status']) {
                                                    'draft' => 'Bozza',
                                                    'sent' => 'Inviato',
                                                    'accepted' => 'Accettato',
                                                    'rejected' => 'Rifiutato',
                                                    default => 'Sconosciuto'
                                                }; ?>
                                            </span>
                                        </td>
                                        <td><?php echo formatDate($quote['created_at']); ?></td>
                                        <td>
                                            <a href="index.php?page=quotes&action=view&id=<?php echo $quote['id']; ?>"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'src/views/layout/footer.php'; ?>