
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
                    <a href="index.php?page=admin&action=products" class="list-group-item list-group-item-action active">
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="mb-0">Gestion des produits</h1>
                <a href="index.php?page=admin&action=product_form" class="btn btn-success">
                    <i class="bi bi-plus-circle me-2"></i>Ajouter un produit
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Date d'ajout</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= $product['id'] ?></td>
                                <td>
                                    <?php if (file_exists('public/images/products/' . $product['image'])): ?>
                                        <img src="public/images/products/<?= e($product['image']) ?>" alt="" style="width:50px;height:50px;object-fit:cover;border-radius:4px;">
                                    <?php else: ?>
                                        <div class="img-placeholder" style="width:50px;height:50px;border-radius:4px;font-size:1.2rem;">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?= e($product['nom']) ?></td>
                                <td><span class="badge bg-secondary"><?= e($product['categorie_nom']) ?></span></td>
                                <td class="fw-bold"><?= number_format($product['prix'], 2, ',', ' ') ?> &euro;</td>
                                <td><?= date('d/m/Y', strtotime($product['date_ajout'])) ?></td>
                                <td>
                                    <a href="index.php?page=admin&action=product_form&id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-sm me-1" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="index.php?page=admin&action=product_delete&id=<?= $product['id'] ?>" class="btn btn-outline-danger btn-sm"
                                       onclick="return confirm('Supprimer ce produit ?')" title="Supprimer">
                                        <i class="bi bi-trash"></i>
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
