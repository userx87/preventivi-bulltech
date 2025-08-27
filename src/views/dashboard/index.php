<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
        <p class="text-muted">Panoramica del sistema MSP Preventivi</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="stat-number"><?php echo $stats['total_clients']; ?></div>
                <div class="stat-label">Clienti Totali</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="stat-number"><?php echo $stats['total_quotes']; ?></div>
                <div class="stat-label">Preventivi Totali</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="stat-number"><?php echo formatCurrency($stats['monthly_revenue']); ?></div>
                <div class="stat-label">Ricavo Mensile</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card">
                <div class="stat-number">
                    <?php echo isset($stats['quotes_by_status']['accepted']) ? $stats['quotes_by_status']['accepted'] : 0; ?>
                </div>
                <div class="stat-label">Preventivi Accettati</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Quotes -->
        <div class="col-md-8">
            <div class="dashboard-card">
                <h5 class="mb-3">Preventivi Recenti</h5>
                <?php if (empty($recent_quotes)): ?>
                    <p class="text-muted">Nessun preventivo trovato.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Numero</th>
                                    <th>Cliente</th>
                                    <th>Importo Mensile</th>
                                    <th>Stato</th>
                                    <th>Data</th>
                                    <th>Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_quotes as $quote): ?>
                                    <tr>
                                        <td><?php echo sanitize($quote['quote_number']); ?></td>
                                        <td><?php echo sanitize($quote['company_name']); ?></td>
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
                                        <td><?php echo isset($quote['created_at']) ? formatDate($quote['created_at']) : 'N/A'; ?></td>
                                        <td>
                                            <a href="index.php?page=quotes&action=view&id=<?php echo $quote['id']; ?>"
                                               class="btn btn-sm btn-outline-primary">Visualizza</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Clients -->
        <div class="col-md-4">
            <div class="dashboard-card">
                <h5 class="mb-3">Clienti Recenti</h5>
                <?php if (empty($recent_clients)): ?>
                    <p class="text-muted">Nessun cliente trovato.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recent_clients as $client): ?>
                            <div class="list-group-item border-0 px-0">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1"><?php echo sanitize($client['company_name']); ?></h6>
                                    <small><?php echo formatDate($client['created_at']); ?></small>
                                </div>
                                <p class="mb-1 text-muted"><?php echo sanitize($client['contact_person']); ?></p>
                                <small class="text-muted"><?php echo sanitize($client['email']); ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="mt-3">
                    <a href="index.php?page=clients" class="btn btn-outline-primary btn-sm w-100">
                        Gestisci Clienti
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="dashboard-card">
                <h5 class="mb-3">Azioni Rapide</h5>
                <div class="row">
                    <div class="col-md-3">
                        <a href="index.php?page=wizard" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-plus"></i> Nuovo Preventivo
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="index.php?page=clients&action=create" class="btn btn-secondary w-100 mb-2">
                            <i class="fas fa-user-plus"></i> Nuovo Cliente
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="index.php?page=quotes" class="btn btn-success w-100 mb-2">
                            <i class="fas fa-list"></i> Tutti i Preventivi
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="index.php?page=login&action=changePassword" class="btn btn-warning w-100 mb-2">
                            <i class="fas fa-key"></i> Cambia Password
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'src/views/layout/footer.php'; ?>