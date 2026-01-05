<?php

class Expense
{
    public static function all($filters = [])
    {
        $db = Database::getInstance()->pdo();
        $sql = "SELECT e.*, f.name as founder_name, c.name as category_name
                FROM expenses e
                JOIN founders f ON e.paid_by=f.id
                JOIN categories c ON e.category_id=c.id
                WHERE 1=1";

        $params = [];

        if (!empty($filters['founder'])) {
            $sql .= " AND f.id=?";
            $params[] = $filters['founder'];
        }

        if (!empty($filters['category'])) {
            $sql .= " AND c.id=?";
            $params[] = $filters['category'];
        }

        if (!empty($filters['month'])) {
            $sql .= " AND MONTH(e.expense_date)=? AND YEAR(e.expense_date)=?";
            $params[] = $filters['month']['month'];
            $params[] = $filters['month']['year'];
        }

        $sql .= " ORDER BY e.expense_date DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find($id)
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare("SELECT * FROM expenses WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($data)
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare("INSERT INTO expenses (title, amount, category_id, paid_by, expense_date, notes, receipt) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['title'],
            $data['amount'],
            $data['category_id'],
            $data['paid_by'],
            $data['expense_date'],
            $data['notes'] ?? null,
            $data['receipt'] ?? null
        ]);
    }

    public static function update($id, $data)
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare("UPDATE expenses SET title=?, amount=?, category_id=?, paid_by=?, expense_date=?, notes=?, receipt=? WHERE id=?");
        return $stmt->execute([
            $data['title'],
            $data['amount'],
            $data['category_id'],
            $data['paid_by'],
            $data['expense_date'],
            $data['notes'] ?? null,
            $data['receipt'] ?? null,
            $id
        ]);
    }

    public static function delete($id)
    {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare("DELETE FROM expenses WHERE id=?");
        return $stmt->execute([$id]);
    }
}
