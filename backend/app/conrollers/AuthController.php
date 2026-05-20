<?php

require_once "../config/database.php";
require_once "../app/models/User.php";

class AuthController {

    public function login() {

        global $conn;

        $message = "";

        if ($_SERVER['REQUEST_METHOD'] == "POST") {

            $nom = $_POST['nom'];
            $password = $_POST['password'];

            $userModel = new User($conn);

            $user = $userModel->login($nom, $password);

            if ($user) {

                session_start();

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['role'] = $user['role'];

                // Vérifier rôle admin
                if ($user['role'] == 'admin') {

                    header("Location:/admin");
                    exit();

                } else {

                    header("Location:/home");
                    exit();
                }

            } else {

                $message = "Nom ou mot de passe incorrect";
            }
        }

        require_once "../app/views/login.php";
    }
}