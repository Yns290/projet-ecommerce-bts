
<div class="container-fluid my-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 mb-4">
            <div class="admin-sidebar">
                <h5 class="mb-3"><i class="bi bi-gear me-2"></i>Administration</h5>
                <div class="list-group">
                    <a href="index.php?page=admin&action=dashboard" class="list-group-item list-group-item-action active">
                        <i class="bi bi-speedometer2 me-2"></i>Tableau de bord
                    </a>
                    <a href="index.php?page=admin&action=products" class="list-group-item list-group-item-action">
                        <i class="bi bi-box-seam me-2"></i>Produits
                    </a>
                    <a href="index.php?page=admin&action=categories" class="list-group-item list-group-item-action">
                        <i class="bi bi-tags me-2"></i>Catégories
                    </a>
                    <a href="index.php?page=admin&action=users" class="list-group-item list-group-item-action">
                        <i class="bi bi-people me-2"></i>Utilisateurs
                    </a>
                    <a href="index.php?page=admin&action=orders" class="list-group-item list-group-item-action">
                        <i class="bi bi-receipt me-2"></i>Commandes
                    </a>
                    <a href="index.php?page=admin&action=livreurs" class="list-group-item list-group-item-action">
                        <i class="bi bi-truck me-2"></i>Livreurs
                    </a>
                    <a href="index.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-arrow-left me-2"></i>Retour au site
                    </a>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="col-lg-10">
            <h1 class="mb-4">Tableau de bord</h1>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-0">Produits</h6>
                                    <h2 class="mb-0"><?= $stats['products'] ?></h2>
                                </div>
                                <i class="bi bi-box-seam fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-0">Commandes</h6>
                                    <h2 class="mb-0"><?= $stats['orders'] ?></h2>
                                </div>
                                <i class="bi bi-receipt fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-0">Utilisateurs</h6>
                                    <h2 class="mb-0"><?= $stats['users'] ?></h2>
                                </div>
                                <i class="bi bi-people fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-0">Chiffre d'affaires</h6>
                                    <h2 class="mb-0"><?= number_format($stats['revenue'], 2, ',', ' ') ?> &euro;</h2>
                                </div>
                                <i class="bi bi-currency-euro fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dernières commandes -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Dernières commandes</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($recentOrders)): ?>
                        <p class="text-muted p-3">Aucune commande pour le moment.</p>
                    <?php else: ?>
                        <table class="table table-striped mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Client</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Statut</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $statusLabels = [
                                    'en_attente' => ['En attente', 'warning'],
                                    'validee'    => ['Validée', 'success'],
                                    'expediee'   => ['Expédiée', 'info'],
                                    'livree'     => ['Livrée', 'primary'],
                                    'annulee'    => ['Annulée', 'danger'],
                                ];
                                foreach ($recentOrders as $order):
                                    $label = $statusLabels[$order['statut']] ?? ['Inconnu', 'secondary'];
                                ?>
                                    <tr>
                                        <td>#<?= $order['id'] ?></td>
                                        <td><?= e($order['user_prenom'] . ' ' . $order['user_nom']) ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></td>
                                        <td class="fw-bold"><?= number_format($order['total'], 2, ',', ' ') ?> &euro;</td>
                                        <td><span class="badge bg-<?= $label[1] ?>"><?= $label[0] ?></span></td>
                                        <td>
                                            <a href="index.php?page=admin&action=order_detail&id=<?= $order['id'] ?>" class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
