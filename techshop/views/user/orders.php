
<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-bag me-2"></i>Mes commandes</h1>

    <?php if (empty($orders)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>Vous n'avez pas encore passé de commande.
        </div>
        <a href="index.php?page=products" class="btn btn-primary">Découvrir le catalogue</a>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>N° Commande</th>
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
                            <td><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></td>
                            <td class="fw-bold"><?= number_format($order['total'], 2, ',', ' ') ?> &euro;</td>
                            <td><span class="badge bg-<?= $label[1] ?>"><?= $label[0] ?></span></td>
                            <td>
                                <a href="index.php?page=user&action=order_detail&id=<?= $order['id'] ?>" class="btn btn-outline-primary btn-sm">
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
