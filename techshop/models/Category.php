<?php

class Category
{
    public static function all(): array
    {
        $pdo = getDatabase();
        $stmt = $pdo->query('SELECT * FROM categories ORDER BY nom');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function create(string $nom, string $description): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('INSERT INTO categories (nom, description) VALUES (?, ?)');
        return $stmt->execute([$nom, $description]);
    }

    public static function update(int $id, string $nom, string $description): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('UPDATE categories SET nom = ?, description = ? WHERE id = ?');
        return $stmt->execute([$nom, $description, $id]);
    }

    public static function delete(int $id): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function count(): int
    {
        $pdo = getDatabase();
        $stmt = $pdo->query('SELECT COUNT(*) FROM categories');
        return (int) $stmt->fetchColumn();
    }
}
