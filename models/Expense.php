<?php
// Model: expenses table (the main resource, full CRUD)
// Every query is filtered by user_id so users only see their own data.
class Expense
{
    public static function allByUser(int $userId, ?string $category = null): array
    {
        $sql = 'SELECT * FROM expenses WHERE user_id = ?';
        $params = [$userId];
        if ($category) {
            $sql .= ' AND category = ?';
            $params[] = $category;
        }
        $sql .= ' ORDER BY expense_date DESC, id DESC';
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id, int $userId): ?array
    {
        $stmt = Database::connect()->prepare('SELECT * FROM expenses WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public static function create(int $userId, array $d): void
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO expenses (user_id, title, amount, category, expense_date, note)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $d['title'], $d['amount'], $d['category'], $d['expense_date'], $d['note']]);
    }

    public static function update(int $id, int $userId, array $d): void
    {
        $stmt = Database::connect()->prepare(
            'UPDATE expenses SET title = ?, amount = ?, category = ?, expense_date = ?, note = ?
             WHERE id = ? AND user_id = ?'
        );
        $stmt->execute([$d['title'], $d['amount'], $d['category'], $d['expense_date'], $d['note'], $id, $userId]);
    }

    public static function delete(int $id, int $userId): void
    {
        $stmt = Database::connect()->prepare('DELETE FROM expenses WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
    }

    // Summary numbers for the dashboard
    public static function summary(int $userId): array
    {
        $db = Database::connect();
        $stmt = $db->prepare(
            "SELECT COALESCE(SUM(amount),0) AS total,
                    COALESCE(SUM(CASE WHEN DATE_FORMAT(expense_date,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m') THEN amount END),0) AS this_month,
                    COUNT(*) AS count
             FROM expenses WHERE user_id = ?"
        );
        $stmt->execute([$userId]);
        $summary = $stmt->fetch();

        $stmt = $db->prepare(
            'SELECT category, SUM(amount) AS total FROM expenses
             WHERE user_id = ? GROUP BY category ORDER BY total DESC'
        );
        $stmt->execute([$userId]);
        $summary['by_category'] = $stmt->fetchAll();
        return $summary;
    }
}
