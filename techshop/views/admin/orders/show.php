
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="mb-0">Commande #<?= $order['id'] ?></h1>
                <a href="index.php?page=admin&action=orders" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Retour
                </a>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Informations</h5>
                            <p><strong>Date :</strong><br><?= date('d/m/Y à H:i', strtotime($order['date_commande'])) ?></p>
                            <?php
                            $statusLabels = [
                                'en_attente' => ['En attente', 'warning'],
                                'validee'    => ['Validée', 'success'],
                                'expediee'   => ['Expédiée', 'info'],
                                'livree'     => ['Livrée', 'primary'],
                                'annulee'    => ['Annulée', 'danger'],
                            ];
                            $label = $statusLabels[$order['statut']] ?? ['Inconnu', 'secondary'];
                            ?>
                            <p><strong>Statut :</strong><br><span class="badge bg-<?= $label[1] ?>"><?= $label[0] ?></span></p>
                            <?php if (isset($order['frais_livraison'])): ?>
                                <p class="mb-1"><strong>Frais de livraison :</strong><br><?= number_format((float) $order['frais_livraison'], 2, ',', ' ') ?> &euro;</p>
                            <?php endif; ?>
                            <p class="mb-0"><strong>Total :</strong><br><span class="price-tag"><?= number_format($order['total'], 2, ',', ' ') ?> &euro;</span></p>
                        </div>
                    </div>

                    <?php if ($user): ?>
                        <div class="card mt-3">
                            <div class="card-body">
                                <h5 class="card-title">Client</h5>
                                <p><strong>Nom :</strong> <?= e($user['prenom'] . ' ' . $user['nom']) ?></p>
                                <p class="mb-0"><strong>Email :</strong> <?= e($user['email']) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($order['livreur_nom']) || !empty($order['adresse_rue'])): ?>
                        <div class="card mt-3">
                            <div class="card-body">
                                <h5 class="card-title">Livraison</h5>
                                <?php if (!empty($order['livreur_nom'])): ?>
                                    <p class="mb-1"><strong>Mode :</strong> <?= e($order['livreur_nom']) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($order['adresse_rue'])): ?>
                                    <p class="mb-0">
                                        <strong>Adresse :</strong><br>
                                        <?= e($order['adresse_nom'] ?? '') ?><br>
                                        <?= e($order['adresse_rue']) ?><br>
                                        <?php if (!empty($order['adresse_complement'])): ?>
                                            <?= e($order['adresse_complement']) ?><br>
                                        <?php endif; ?>
                                        <?= e(($order['adresse_code_postal'] ?? '') . ' ' . ($order['adresse_ville'] ?? '')) ?><br>
                                        <?= e($order['adresse_pays'] ?? '') ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Articles commandés</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th>Prix unitaire</th>
                                        <th>Quantité</th>
                                        <th>Sous-total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($lines as $line): ?>
                                        <tr>
                                            <td><?= e($line['produit_nom']) ?></td>
                                            <td><?= number_format($line['prix_unitaire'], 2, ',', ' ') ?> &euro;</td>
                                            <td><?= $line['quantite'] ?></td>
                                            <td class="fw-bold"><?= number_format($line['prix_unitaire'] * $line['quantite'], 2, ',', ' ') ?> &euro;</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-primary">
                                        <td colspan="3" class="text-end fw-bold">Total :</td>
                                        <td class="price-tag"><?= number_format($order['total'], 2, ',', ' ') ?> &euro;</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
