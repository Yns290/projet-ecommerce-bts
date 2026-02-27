<?php

class OrderLine
{
    public static function create(int $orderId, int $productId, int $quantity, float $priceUnit): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare(
            'INSERT INTO lignes_commande (id_commande, id_produit, quantite, prix_unitaire) VALUES (?, ?, ?, ?)'
        );
        return $stmt->execute([$orderId, $productId, $quantity, $priceUnit]);
    }

    public static function findByOrder(int $orderId): array
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare(
            'SELECT lc.*, p.nom AS produit_nom, p.image AS produit_image
             FROM lignes_commande lc
             JOIN produits p ON lc.id_produit = p.id
             WHERE lc.id_commande = ?'
        );
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
}
