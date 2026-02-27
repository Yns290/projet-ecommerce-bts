<?php

class CartController
{
    public function index(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $subtotal = $product['prix'] * $item['quantity'];
                $cartItems[] = [
                    'product'  => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                ];
                $total += $subtotal;
            }
        }

        require BASE_PATH . '/views/layout/header.php';
        require BASE_PATH . '/views/cart/index.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function add(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = Product::find($id);

        if (!$product) {
            setFlash('danger', 'Produit introuvable.');
            redirect('products');
            return;
        }

        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$id] = ['quantity' => $quantity];
        }

        setFlash('success', e($product['nom']) . ' ajouté au panier.');
        redirect('cart');
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);

        if ($quantity < 1) {
            unset($_SESSION['cart'][$id]);
            setFlash('success', 'Produit retiré du panier.');
        } else {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity'] = $quantity;
                setFlash('success', 'Quantité mise à jour.');
            }
        }

        redirect('cart');
    }

    public function remove(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        unset($_SESSION['cart'][$id]);
        setFlash('success', 'Produit retiré du panier.');
        redirect('cart');
    }
}
