<?php
class AuthModel {
    private $db;

    public function __construct() {
        $this->db = new PDO('mysql:host=localhost;dbname=php_crud', 'root', '');
    }

    public function getUserByUsername($username) {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->execute(['username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
