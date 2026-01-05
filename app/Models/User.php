<?php

class User
{
    public static function findByEmail($email)
    {
        $db = Database::getInstance()->pdo();

        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND active = 1 LIMIT 1");
        $stmt->execute([$email]);

        return $stmt->fetch();
    }
}
