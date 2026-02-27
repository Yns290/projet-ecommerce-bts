
<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-check-circle me-2"></i>Confirmation de commande</h1>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Récapitulatif de votre commande</h5>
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
                            <?php foreach ($cartItems as $item): ?>
                                <tr>
                                    <td><?= e($item['product']['nom']) ?></td>
                                    <td><?= number_format($item['product']['prix'], 2, ',', ' ') ?> &euro;</td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td class="fw-bold"><?= number_format($item['subtotal'], 2, ',', ' ') ?> &euro;</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total produits :</td>
                                <td class="fw-bold"><?= number_format($total, 2, ',', ' ') ?> &euro;</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Frais de livraison :</td>
                                <td class="text-muted">selon mode choisi</td>
                            </tr>
                            <tr class="table-primary">
                                <td colspan="3" class="text-end fw-bold fs-5">Total à payer :</td>
                                <td class="price-tag fs-5"><?= number_format($total, 2, ',', ' ') ?> &euro; <span class="text-muted small">(hors livraison)</span></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Informations client</h5>
                    <p><strong>Nom :</strong> <?= e($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?></p>
                    <p><strong>Email :</strong> <?= e($_SESSION['user']['email']) ?></p>
                    <hr>
                    <p class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        Ceci est une simulation de commande. Aucun paiement réel ne sera effectué.
                    </p>

                    <form method="post" action="index.php?page=order">
                        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">

                        <h6 class="mt-3">Adresse de livraison</h6>
                        <?php if (!empty($addresses)): ?>
                            <select name="id_adresse" class="form-select" required>
                                <option value="">-- Choisir une adresse --</option>
                                <?php foreach ($addresses as $a): ?>
                                    <option value="<?= (int) $a['id'] ?>">
                                        <?= e($a['nom']) ?> — <?= e($a['rue']) ?>, <?= e($a['code_postal'] . ' ' . $a['ville']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="mt-2">
                                <a href="index.php?page=user&action=addresses" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-geo-alt me-1"></i>Gérer mes adresses
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning small mb-2">
                                Aucune adresse enregistrée. Ajoutez-en une pour finaliser la commande.
                            </div>
                            <a href="index.php?page=user&action=address_form" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-plus-lg me-1"></i>Ajouter une adresse
                            </a>
                        <?php endif; ?>

                        <h6 class="mt-4">Mode de livraison</h6>
                        <?php if (!empty($livreurs)): ?>
                            <?php foreach ($livreurs as $l): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="id_livreur"
                                           id="livreur-<?= (int) $l['id'] ?>" value="<?= (int) $l['id'] ?>" required>
                                    <label class="form-check-label" for="livreur-<?= (int) $l['id'] ?>">
                                        <?= e($l['nom']) ?> — <span class="fw-bold"><?= number_format((float) ($l['cout'] ?? 0), 2, ',', ' ') ?> &euro;</span>
                                        <?php if (!empty($l['telephone'])): ?>
                                            <span class="text-muted small">(<?= e($l['telephone']) ?>)</span>
                                        <?php endif; ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-warning small">
                                Aucun mode de livraison disponible. Contactez l’administrateur.
                            </div>
                        <?php endif; ?>

                        <button type="submit" class="btn btn-success w-100 btn-lg mt-4" <?= (empty($addresses) || empty($livreurs)) ? 'disabled' : '' ?>>
                            <i class="bi bi-check-lg me-2"></i>Confirmer la commande
                        </button>
                    </form>

                    <a href="index.php?page=cart" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left me-2"></i>Retour au panier
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
