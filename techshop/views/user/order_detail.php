
<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
            <li class="breadcrumb-item"><a href="index.php?page=user&action=orders">Mes commandes</a></li>
            <li class="breadcrumb-item active">Commande #<?= $order['id'] ?></li>
        </ol>
    </nav>

    <h1 class="mb-4">Commande #<?= $order['id'] ?></h1>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Informations</h5>
                    <p><strong>Date :</strong> <?= date('d/m/Y à H:i', strtotime($order['date_commande'])) ?></p>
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
                    <p><strong>Statut :</strong> <span class="badge bg-<?= $label[1] ?>"><?= $label[0] ?></span></p>
                    <?php if (isset($order['frais_livraison'])): ?>
                        <p class="mb-1"><strong>Frais de livraison :</strong> <?= number_format((float) $order['frais_livraison'], 2, ',', ' ') ?> &euro;</p>
                    <?php endif; ?>
                    <p class="mb-0"><strong>Total :</strong> <span class="price-tag"><?= number_format($order['total'], 2, ',', ' ') ?> &euro;</span></p>
                </div>
            </div>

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
                <div class="card-body">
                    <h5 class="card-title">Articles commandés</h5>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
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
                                <tr>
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
