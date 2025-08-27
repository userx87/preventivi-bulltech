<?php include 'src/views/layout/header.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Gestione Clienti</h1>
                <p class="text-muted">Visualizza e gestisci tutti i clienti</p>
            </div>
            <a href="index.php?page=clients&action=create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuovo Cliente
            </a>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?php echo sanitize($_GET['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?php echo sanitize($_GET['error']); ?></div>
    <?php endif; ?>

    <!-- Search and Filters -->
    <div class="dashboard-card mb-4">
        <form method="get" action="index.php">
            <input type="hidden" name="page" value="clients">
            <div class="row">
                <div class="col-md-6">
                    <label for="search" class="form-label">Cerca cliente</label>
                    <input type="text" class="form-control" id="search" name="search"
                           placeholder="Nome azienda, referente o email..."
                           value="<?php echo sanitize($search ?? ''); ?>">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="fas fa-search"></i> Cerca
                    </button>
                    <?php if (!empty($search)): ?>
                        <a href="index.php?page=clients" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Cancella
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <!-- Clients Table -->
    <div class="dashboard-card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Azienda</th>
                        <th>Referente</th>
                        <th>Contatti</th>
                        <th>Città</th>
                        <th>Data Creazione</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($clients)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-users fa-2x mb-2"></i>
                                    <p>Nessun cliente trovato</p>
                                    <?php if (!empty($search)): ?>
                                        <p>Riprova con una ricerca diversa</p>
                                    <?php else: ?>
                                        <a href="index.php?page=clients&action=create" class="btn btn-primary">
                                            Crea il primo cliente
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td>
                                    <strong><?php echo sanitize($client['company_name']); ?></strong>
                                </td>
                                <td><?php echo sanitize($client['contact_person']); ?></td>
                                <td>
                                    <div>
                                        <small class="text-muted d-block">
                                            <i class="fas fa-envelope"></i> <?php echo sanitize($client['email']); ?>
                                        </small>
                                        <?php if (!empty($client['phone'])): ?>
                                            <small class="text-muted d-block">
                                                <i class="fas fa-phone"></i> <?php echo sanitize($client['phone']); ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?php echo sanitize($client['city']); ?></td>
                                <td><?php echo formatDate($client['created_at']); ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="index.php?page=clients&action=view&id=<?php echo $client['id']; ?>"
                                           class="btn btn-outline-info" title="Visualizza">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="index.php?page=clients&action=edit&id=<?php echo $client['id']; ?>"
                                           class="btn btn-outline-primary" title="Modifica">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="index.php?page=clients&action=delete&id=<?php echo $client['id']; ?>"
                                           class="btn btn-outline-danger"
                                           onclick="return confirm('Sei sicuro di voler eliminare questo cliente?')"
                                           title="Elimina">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="d-flex justify-content-center mt-4">
                <nav aria-label="Client pagination">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=clients&page_num=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                    Precedente
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=clients&page_num=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=clients&page_num=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                    Successivo
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'src/views/layout/footer.php'; ?>