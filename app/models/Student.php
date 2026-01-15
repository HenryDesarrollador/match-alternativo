<?php

class Student {

    public static function create($userId, $data) {
        $db = Database::getConnection();

        $stmt = $db->prepare("
            INSERT INTO estudiantes
            (usuario_id, nombres, apellidos, rut, telefono)
            VALUES
            (:user, :nombres, :apellidos, :rut, :telefono)
        ");

        $stmt->execute([
            'user' => $userId,
            'nombres' => $data['nombres'],
            'apellidos' => $data['apellidos'],
            'rut' => $data['rut'],
            'telefono' => $data['telefono']
        ]);
    }
}