<?php

class Order
{
    public static function create(
        int $userId,
        float $total,
        float $fraisLivraison,
        ?int $addressId = null,
        ?int $livreurId = null
    ): int
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare(
            'INSERT INTO commandes (id_utilisateur, total, frais_livraison, id_adresse, id_livreur, statut)
             VALUES (?, ?, ?, ?, ?, "en_attente")'
        );
        $stmt->execute([$userId, $total, $fraisLivraison, $addressId, $livreurId]);
        return (int) $pdo->lastInsertId();
    }

    public static function findByUser(int $userId): array
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare(
            'SELECT * FROM commandes WHERE id_utilisateur = ? ORDER BY date_commande DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare(
            'SELECT c.*, a.nom AS adresse_nom, a.rue AS adresse_rue, a.complement AS adresse_complement,
                    a.code_postal AS adresse_code_postal, a.ville AS adresse_ville, a.pays AS adresse_pays,
                    l.nom AS livreur_nom, l.telephone AS livreur_telephone
             FROM commandes c
             LEFT JOIN adresses a ON c.id_adresse = a.id
             LEFT JOIN livreurs l ON c.id_livreur = l.id
             WHERE c.id = ?'
        );
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function all(): array
    {
        $pdo = getDatabase();
        $stmt = $pdo->query(
            'SELECT c.*, u.nom AS user_nom, u.prenom AS user_prenom, u.email AS user_email, l.nom AS livreur_nom
             FROM commandes c
             JOIN utilisateurs u ON c.id_utilisateur = u.id
             LEFT JOIN livreurs l ON c.id_livreur = l.id
             ORDER BY c.date_commande DESC'
        );
        return $stmt->fetchAll();
    }

    public static function count(): int
    {
        $pdo = getDatabase();
        $stmt = $pdo->query('SELECT COUNT(*) FROM commandes');
        return (int) $stmt->fetchColumn();
    }

    public static function totalRevenue(): float
    {
        $pdo = getDatabase();
        $stmt = $pdo->query('SELECT COALESCE(SUM(total), 0) FROM commandes');
        return (float) $stmt->fetchColumn();
    }

    public static function updateStatus(int $id, string $statut): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('UPDATE commandes SET statut = ? WHERE id = ?');
        return $stmt->execute([$statut, $id]);
    }
}
