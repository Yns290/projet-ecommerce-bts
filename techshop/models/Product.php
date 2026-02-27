<?php

class Product
{
    public static function all(array $filters = []): array
    {
        $pdo = getDatabase();
        $sql = 'SELECT p.*, c.nom AS categorie_nom
                FROM produits p
                JOIN categories c ON p.id_categorie = c.id
                WHERE 1=1';
        $params = [];

        if (!empty($filters['category'])) {
            $sql .= ' AND p.id_categorie = ?';
            $params[] = (int) $filters['category'];
        }

        if (!empty($filters['price_min'])) {
            $sql .= ' AND p.prix >= ?';
            $params[] = (float) $filters['price_min'];
        }

        if (!empty($filters['price_max'])) {
            $sql .= ' AND p.prix <= ?';
            $params[] = (float) $filters['price_max'];
        }

        if (!empty($filters['search'])) {
            $sql .= ' AND (p.nom LIKE ? OR p.description LIKE ?)';
            $term = '%' . $filters['search'] . '%';
            $params[] = $term;
            $params[] = $term;
        }

        $sql .= ' ORDER BY p.date_ajout DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare(
            'SELECT p.*, c.nom AS categorie_nom
             FROM produits p
             JOIN categories c ON p.id_categorie = c.id
             WHERE p.id = ?'
        );
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function featured(int $limit = 6): array
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare(
            'SELECT p.*, c.nom AS categorie_nom
             FROM produits p
             JOIN categories c ON p.id_categorie = c.id
             ORDER BY p.date_ajout DESC
             LIMIT ?'
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public static function create(string $nom, string $description, float $prix, string $image, int $idCategorie): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare(
            'INSERT INTO produits (nom, description, prix, image, id_categorie) VALUES (?, ?, ?, ?, ?)'
        );
        return $stmt->execute([$nom, $description, $prix, $image, $idCategorie]);
    }

    public static function update(int $id, string $nom, string $description, float $prix, string $image, int $idCategorie): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare(
            'UPDATE produits SET nom = ?, description = ?, prix = ?, image = ?, id_categorie = ? WHERE id = ?'
        );
        return $stmt->execute([$nom, $description, $prix, $image, $idCategorie, $id]);
    }

    public static function delete(int $id): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('DELETE FROM produits WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function count(): int
    {
        $pdo = getDatabase();
        $stmt = $pdo->query('SELECT COUNT(*) FROM produits');
        return (int) $stmt->fetchColumn();
    }
}
