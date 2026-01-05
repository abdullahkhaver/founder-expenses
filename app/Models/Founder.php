<?php

class Founder
{
    public static function all()
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->query("SELECT * FROM founders ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public static function find($id)
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare("SELECT * FROM founders WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($data)
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare("INSERT INTO founders (name, role, share_percentage, active) VALUES (?, ?, ?, ?)");
        return $stmt->execute([
            $data['name'],
            $data['role'],
            $data['share_percentage'],
            $data['active'] ?? 1
        ]);
    }

    public static function update($id, $data)
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare("UPDATE founders SET name=?, role=?, share_percentage=?, active=? WHERE id=?");
        return $stmt->execute([
            $data['name'],
            $data['role'],
            $data['share_percentage'],
            $data['active'] ?? 1,
            $id
        ]);
    }

    public static function delete($id)
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare("DELETE FROM founders WHERE id=?");
        return $stmt->execute([$id]);
    }
}
