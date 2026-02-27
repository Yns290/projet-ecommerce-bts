<?php

class OrderController
{
    public function confirm(): void
    {
        requireLogin();

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            setFlash('danger', 'Votre panier est vide.');
            redirect('cart');
            return;
        }

        $addresses = Address::findByUser((int) $_SESSION['user']['id']);
        $livreurs = Livreur::allActifs();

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
        require BASE_PATH . '/views/cart/confirm.php';
        require BASE_PATH . '/views/layout/footer.php';
    }

    public function create(): void
    {
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('cart');
            return;
        }

        if (!verifyCsrfToken()) {
            setFlash('danger', 'Jeton de sécurité invalide.');
            redirect('cart');
            return;
        }

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            setFlash('danger', 'Votre panier est vide.');
            redirect('cart');
            return;
        }

        $addresses = Address::findByUser((int) $_SESSION['user']['id']);
        if (empty($addresses)) {
            setFlash('danger', 'Veuillez ajouter une adresse de livraison pour finaliser votre commande.');
            redirect('order', 'confirm');
            return;
        }
        if (!empty($addresses) && empty($_POST['id_adresse'])) {
            setFlash('danger', 'Veuillez sélectionner une adresse de livraison.');
            redirect('order', 'confirm');
            return;
        }

        $livreursActifs = Livreur::allActifs();
        if (empty($livreursActifs)) {
            setFlash('danger', 'Aucun mode de livraison disponible. Veuillez réessayer plus tard.');
            redirect('order', 'confirm');
            return;
        }
        if (!empty($livreursActifs) && empty($_POST['id_livreur'])) {
            setFlash('danger', 'Veuillez sélectionner un mode de livraison.');
            redirect('order', 'confirm');
            return;
        }

        $totalProduits = 0;
        $items = [];
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $subtotal = $product['prix'] * $item['quantity'];
                $items[] = [
                    'product_id' => $productId,
                    'quantity'   => $item['quantity'],
                    'price'      => $product['prix'],
                ];
                $totalProduits += $subtotal;
            }
        }

        $addressId = null;
        if (!empty($_POST['id_adresse'])) {
            $address = Address::find((int) $_POST['id_adresse']);
            if ($address && $address['id_utilisateur'] === $_SESSION['user']['id']) {
                $addressId = (int) $_POST['id_adresse'];
            }
        }
        if ($addressId === null) {
            setFlash('danger', 'Adresse de livraison invalide.');
            redirect('order', 'confirm');
            return;
        }

        $livreurId = null;
        $fraisLivraison = null;
        if (!empty($_POST['id_livreur'])) {
            $livreur = Livreur::find((int) $_POST['id_livreur']);
            if ($livreur && (int) $livreur['actif'] === 1) {
                $livreurId = (int) $livreur['id'];
                $fraisLivraison = (float) ($livreur['cout'] ?? 0);
            } else {
                setFlash('danger', 'Mode de livraison invalide.');
                redirect('order', 'confirm');
                return;
            }
        }
        if ($livreurId === null) {
            setFlash('danger', 'Mode de livraison invalide.');
            redirect('order', 'confirm');
            return;
        }
        if ($fraisLivraison === null || $fraisLivraison < 0) {
            setFlash('danger', 'Coût de livraison invalide.');
            redirect('order', 'confirm');
            return;
        }

        $totalCommande = $totalProduits + $fraisLivraison;
        $orderId = Order::create((int) $_SESSION['user']['id'], $totalCommande, $fraisLivraison, $addressId, $livreurId);

        foreach ($items as $item) {
            OrderLine::create($orderId, $item['product_id'], $item['quantity'], $item['price']);
        }

        unset($_SESSION['cart']);

        setFlash('success', 'Commande #' . $orderId . ' enregistrée avec succès !');
        redirect('user', 'orders');
    }
}
