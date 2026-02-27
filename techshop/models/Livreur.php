<?php

class Livreur
{
    public static function all(): array
    {
        $pdo = getDatabase();
        return $pdo->query('SELECT * FROM livreurs ORDER BY nom')->fetchAll();
    }

    public static function allActifs(): array
    {
        $pdo = getDatabase();
        return $pdo->query('SELECT * FROM livreurs WHERE actif = 1 ORDER BY nom')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('SELECT * FROM livreurs WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $nom, ?string $telephone, float $cout, bool $actif): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('INSERT INTO livreurs (nom, telephone, cout, actif) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$nom, $telephone, $cout, $actif ? 1 : 0]);
    }

    public static function update(int $id, string $nom, ?string $telephone, float $cout, bool $actif): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('UPDATE livreurs SET nom = ?, telephone = ?, cout = ?, actif = ? WHERE id = ?');
        return $stmt->execute([$nom, $telephone, $cout, $actif ? 1 : 0, $id]);
    }

    public static function delete(int $id): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('DELETE FROM livreurs WHERE id = ?');
        return $stmt->execute([$id]);
    }
}

