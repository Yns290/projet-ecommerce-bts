<?php

class Address
{
    public static function findByUser(int $userId): array
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('SELECT * FROM adresses WHERE id_utilisateur = ? ORDER BY id DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('SELECT * FROM adresses WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(
        int $userId,
        string $nom,
        string $rue,
        ?string $complement,
        string $codePostal,
        string $ville,
        string $pays
    ): bool {
        $pdo = getDatabase();
        $stmt = $pdo->prepare(
            'INSERT INTO adresses (id_utilisateur, nom, rue, complement, code_postal, ville, pays)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        return $stmt->execute([$userId, $nom, $rue, $complement, $codePostal, $ville, $pays]);
    }

    public static function update(
        int $id,
        int $userId,
        string $nom,
        string $rue,
        ?string $complement,
        string $codePostal,
        string $ville,
        string $pays
    ): bool {
        $pdo = getDatabase();
        $stmt = $pdo->prepare(
            'UPDATE adresses
             SET nom = ?, rue = ?, complement = ?, code_postal = ?, ville = ?, pays = ?
             WHERE id = ? AND id_utilisateur = ?'
        );
        return $stmt->execute([$nom, $rue, $complement, $codePostal, $ville, $pays, $id, $userId]);
    }

    public static function delete(int $id, int $userId): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('DELETE FROM adresses WHERE id = ? AND id_utilisateur = ?');
        return $stmt->execute([$id, $userId]);
    }
}

