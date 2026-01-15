<?php

class User {
    public static function create($email, $password) {
        $db = Database::getConnection();

        $stmt = $db->prepare("INSERT INTO usuarios (email, password_hash,estado) VALUES (:, :password_hash,'ACTIVO')");
        $stmt->execute([
            ':email' => $email,
            ':password_hash' => password_hash($password, PASSWORD_BCRYPT)
        ]);

        return $db->lastInsertId();
    }

    public static function findByEmail($email) {
        $db = Database::getConnection();

        $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute([':email' => $email]);

        return $stmt->fetch();
    }

    public static function assignRole($userId, $roleName) {
        $db = Database::getConnection();

        $stmt = $db->prepare("INSERT INTO usuario_rol (usuario_id,rol_id) SELECT:user, id FROM roles WHERE nombre = :rol");
        $stmt->execute([
            ':user' => $userId,    
            ':role' => $roleName
        ]);
    }

    public static function getRoles($userId) {
        $db = Database::getConnection();

        $stmt = $db->prepare("SELECT r.nombre FROM roles r JOIN usuario_rol ur ON r.id = ur.rol_id WHERE ur.usuario_id = :id");
        $stmt->execute([':id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}