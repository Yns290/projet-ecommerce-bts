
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
                    <a href="index.php?page=admin&action=orders" class="list-group-item list-group-item-action">
                        <i class="bi bi-receipt me-2"></i>Commandes
                    </a>
                    <a href="index.php?page=admin&action=livreurs" class="list-group-item list-group-item-action active">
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
                <h1 class="mb-0">Gestion des livreurs</h1>
                <a href="index.php?page=admin&action=livreur_form" class="btn btn-success">
                    <i class="bi bi-plus-lg me-2"></i>Ajouter
                </a>
            </div>

            <?php if (empty($livreurs)): ?>
                <div class="alert alert-info">Aucun livreur enregistré.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nom</th>
                                <th>Téléphone</th>
                                <th>Coût</th>
                                <th>Actif</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($livreurs as $l): ?>
                                <tr>
                                    <td>#<?= (int) $l['id'] ?></td>
                                    <td class="fw-bold"><?= e($l['nom']) ?></td>
                                    <td><?= e($l['telephone'] ?? '') ?></td>
                                    <td class="fw-bold"><?= number_format((float) ($l['cout'] ?? 0), 2, ',', ' ') ?> &euro;</td>
                                    <td>
                                        <?php if ((int) $l['actif'] === 1): ?>
                                            <span class="badge bg-success">Oui</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Non</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="d-flex gap-2">
                                        <a href="index.php?page=admin&action=livreur_form&id=<?= (int) $l['id'] ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-pencil"></i> Modifier
                                        </a>
                                        <a href="index.php?page=admin&action=livreur_delete&id=<?= (int) $l['id'] ?>"
                                           class="btn btn-outline-danger btn-sm"
                                           onclick="return confirm('Supprimer ce livreur ?');">
                                            <i class="bi bi-trash"></i> Supprimer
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

