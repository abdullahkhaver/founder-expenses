<?php

class Category
{
    public static function all()
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->query("SELECT * FROM categories WHERE active=1 ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public static function find($id)
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare("SELECT * FROM categories WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($name, $color = '#000000')
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare("INSERT INTO categories (name, color) VALUES (?, ?)");
        return $stmt->execute([$name, $color]);
    }

    public static function update($id, $name, $color)
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare("UPDATE categories SET name=?, color=? WHERE id=?");
        return $stmt->execute([$name, $color, $id]);
    }

    public static function archive($id)
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare("UPDATE categories SET active=0 WHERE id=?");
        return $stmt->execute([$id]);
    }
}
