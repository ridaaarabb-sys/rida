<?php

class UserController {

    public function home() {
     
        session_start();
    
        if (!isset($_SESSION['user_id'])) {
    
            header("Location: /login");
            exit();
        }

        require_once "../app/views/home.php";
    }
}