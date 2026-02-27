<?php

class AdminController
{
    public function dashboard(): void
    {
        $stats = [
            'products'   => Product::count(),
            'categories' => Category::count(),
            'users'      => User::count(),
            'orders'     => Order::count(),
            'revenue'    => Order::totalRevenue(),
        ];

        $recentOrders = array_slice(Order::all(), 0, 5);

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/admin/dashboard.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    // --- Produits ---

    public function products(): void
    {
        $products = Product::all();
        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/admin/products/list.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function productForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $id ? Product::find($id) : null;
        $categories = Category::all();

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/admin/products/form.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function productSave(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken()) {
            setFlash('danger', 'Requête invalide.');
            redirect('admin', 'products');
            return;
        }

        $id          = (int) ($_POST['id'] ?? 0);
        $nom         = trim($_POST['nom'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $prix        = (float) ($_POST['prix'] ?? 0);
        $idCategorie = (int) ($_POST['id_categorie'] ?? 0);
        $image       = trim($_POST['image'] ?? 'default.jpg');

        if (empty($nom) || $prix <= 0 || $idCategorie === 0) {
            setFlash('danger', 'Veuillez remplir tous les champs obligatoires.');
            redirect('admin', 'product_form', $id ? ['id' => $id] : []);
            return;
        }

        // Upload image if provided
        if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $filename = uniqid('prod_') . '.' . $ext;
                $dest = BASE_PATH . '/public/images/products/' . $filename;
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $dest)) {
                    $image = $filename;
                }
            }
        }

        if ($id > 0) {
            Product::update($id, $nom, $description, $prix, $image, $idCategorie);
            setFlash('success', 'Produit modifié avec succès.');
        } else {
            Product::create($nom, $description, $prix, $image, $idCategorie);
            setFlash('success', 'Produit ajouté avec succès.');
        }

        redirect('admin', 'products');
    }

    public function productDelete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            Product::delete($id);
            setFlash('success', 'Produit supprimé.');
        }
        redirect('admin', 'products');
    }

    // --- Catégories ---

    public function categories(): void
    {
        $categories = Category::all();
        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/admin/categories/list.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function categoryForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $category = $id ? Category::find($id) : null;

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/admin/categories/form.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function categorySave(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken()) {
            setFlash('danger', 'Requête invalide.');
            redirect('admin', 'categories');
            return;
        }

        $id          = (int) ($_POST['id'] ?? 0);
        $nom         = trim($_POST['nom'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($nom)) {
            setFlash('danger', 'Le nom est obligatoire.');
            redirect('admin', 'category_form', $id ? ['id' => $id] : []);
            return;
        }

        if ($id > 0) {
            Category::update($id, $nom, $description);
            setFlash('success', 'Catégorie modifiée avec succès.');
        } else {
            Category::create($nom, $description);
            setFlash('success', 'Catégorie ajoutée avec succès.');
        }

        redirect('admin', 'categories');
    }

    public function categoryDelete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            Category::delete($id);
            setFlash('success', 'Catégorie supprimée.');
        }
        redirect('admin', 'categories');
    }

    // --- Utilisateurs ---

    public function users(): void
    {
        $users = User::all();
        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/admin/users/list.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    // --- Livreurs ---

    public function livreurs(): void
    {
        $livreurs = Livreur::all();
        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/admin/livreurs/list.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function livreurForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $livreur = $id ? Livreur::find($id) : null;

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/admin/livreurs/form.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function livreurSave(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken()) {
            setFlash('danger', 'Requête invalide.');
            redirect('admin', 'livreurs');
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $cout = (float) ($_POST['cout'] ?? 0);
        $actif = isset($_POST['actif']);

        if (empty($nom)) {
            setFlash('danger', 'Le nom est obligatoire.');
            redirect('admin', 'livreur_form', $id ? ['id' => $id] : []);
            return;
        }

        if ($cout < 0) {
            setFlash('danger', 'Le coût de livraison doit être positif.');
            redirect('admin', 'livreur_form', $id ? ['id' => $id] : []);
            return;
        }

        if ($id > 0) {
            Livreur::update($id, $nom, $telephone ?: null, $cout, $actif);
            setFlash('success', 'Livreur modifié avec succès.');
        } else {
            Livreur::create($nom, $telephone ?: null, $cout, $actif);
            setFlash('success', 'Livreur ajouté avec succès.');
        }

        redirect('admin', 'livreurs');
    }

    public function livreurDelete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            Livreur::delete($id);
            setFlash('success', 'Livreur supprimé.');
        }
        redirect('admin', 'livreurs');
    }

    // --- Commandes ---

    public function orders(): void
    {
        $orders = Order::all();
        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/admin/orders/list.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function orderDetail(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $order = Order::find($id);

        if (!$order) {
            setFlash('danger', 'Commande introuvable.');
            redirect('admin', 'orders');
            return;
        }

        $lines = OrderLine::findByOrder($id);
        $user = User::find($order['id_utilisateur']);

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/admin/orders/show.php';
        require BASE_PATH . '/views/layout/footer.php';
    }
}
