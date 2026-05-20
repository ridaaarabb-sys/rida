<?php

class User {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($nom, $password) {

        $sql = "SELECT * FROM users WHERE nom = ?";
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $nom);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }

        return false;
    }
}