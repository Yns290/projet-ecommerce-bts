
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
                    <a href="index.php?page=admin&action=users" class="list-group-item list-group-item-action active">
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
            <h1 class="mb-4">Gestion des utilisateurs</h1>

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Inscription</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= e($u['nom']) ?></td>
                                <td><?= e($u['prenom']) ?></td>
                                <td><?= e($u['email']) ?></td>
                                <td>
                                    <?php if ($u['role'] === 'admin'): ?>
                                        <span class="badge bg-danger">Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary">Client</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d/m/Y', strtotime($u['date_inscription'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
