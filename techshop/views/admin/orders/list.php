
<div class="container-fluid my-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 mb-4">
            <div class="admin-sidebar">
                <h5 class="mb-3"><i class="bi bi-gear me-2"></i>Administration</h5>
                <div class="list-group">
                    <a href="index.php?page=admin&action=dashboard" class="list-group-item list-group-item-action">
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
                    <a href="index.php?page=admin&action=orders" class="list-group-item list-group-item-action active">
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
            <h1 class="mb-4">Gestion des commandes</h1>

            <?php if (empty($orders)): ?>
                <div class="alert alert-info">Aucune commande enregistrée.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Client</th>
                                <th>Email</th>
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
                            foreach ($orders as $order):
                                $label = $statusLabels[$order['statut']] ?? ['Inconnu', 'secondary'];
                            ?>
                                <tr>
                                    <td>#<?= $order['id'] ?></td>
                                    <td><?= e($order['user_prenom'] . ' ' . $order['user_nom']) ?></td>
                                    <td><?= e($order['user_email']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></td>
                                    <td class="fw-bold"><?= number_format($order['total'], 2, ',', ' ') ?> &euro;</td>
                                    <td><span class="badge bg-<?= $label[1] ?>"><?= $label[0] ?></span></td>
                                    <td>
                                        <a href="index.php?page=admin&action=order_detail&id=<?= $order['id'] ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i> Détail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
