<?php

class User
{
    public static function findByEmail(string $email): ?array
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = ?');
        $stmt->execute([$email]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function find(int $id): ?array
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE id = ?');
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function create(string $nom, string $prenom, string $email, string $password): bool
    {
        $pdo = getDatabase();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            'INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, "client")'
        );
        return $stmt->execute([$nom, $prenom, $email, $hash]);
    }

    public static function all(): array
    {
        $pdo = getDatabase();
        $stmt = $pdo->query('SELECT id, nom, prenom, email, role, date_inscription FROM utilisateurs ORDER BY date_inscription DESC');
        return $stmt->fetchAll();
    }

    public static function count(): int
    {
        $pdo = getDatabase();
        $stmt = $pdo->query('SELECT COUNT(*) FROM utilisateurs');
        return (int) $stmt->fetchColumn();
    }

    public static function authenticate(string $email, string $password): ?array
    {
        $user = self::findByEmail($email);
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            return $user;
        }
        return null;
    }

    public static function updateProfile(int $id, string $nom, string $prenom, string $email): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('UPDATE utilisateurs SET nom = ?, prenom = ?, email = ? WHERE id = ?');
        return $stmt->execute([$nom, $prenom, $email, $id]);
    }

    public static function updatePassword(int $id, string $hashedPassword): bool
    {
        $pdo = getDatabase();
        $stmt = $pdo->prepare('UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?');
        return $stmt->execute([$hashedPassword, $id]);
    }
}
