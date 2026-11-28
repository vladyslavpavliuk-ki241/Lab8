<?php
class LoginHelper {
    public static function isLoggedIn() {
        return isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] === true;
    }

    public static function login($username, $password, $pdo) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = :username AND password = MD5(:password)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['loggedIn'] = true;
            $_SESSION['username'] = $user['login'];
            return true;
        }
        return false;
    }

    public static function logout() {
        $_SESSION = [];
        session_destroy();
    }
}