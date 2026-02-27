<?php

class ProductController
{
    public function list(): void
    {
        $filters = [
            'category'  => $_GET['category'] ?? '',
            'price_min' => $_GET['price_min'] ?? '',
            'price_max' => $_GET['price_max'] ?? '',
            'search'    => $_GET['search'] ?? '',
        ];

        $products = Product::all($filters);
        $categories = Category::all();

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/products/list.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = Product::find($id);

        if (!$product) {
            setFlash('danger', 'Produit introuvable.');
            redirect('products');
            return;
        }

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/products/show.php';
        require BASE_PATH . '/views/layout/footer.php';
    }
}
