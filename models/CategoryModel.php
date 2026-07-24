<?php
require_once __DIR__ . '/../config/database.php';

class CategoryModel {
    /**
     * Lấy tất cả các danh mục
     * @return array
     */
    public static function all(): array {
        try {
            $stmt = db()->query('SELECT id, name, description, created_at FROM categories ORDER BY id');
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            die("Lỗi truy vấn CSDL: " . htmlspecialchars($e->getMessage()));
        }
    }

    /**
     * Tìm danh mục theo ID
     * @param int $id
     * @return array|null
     */
    public static function find(int $id): ?array {
        try {
            $stmt = db()->prepare('SELECT id, name, description, created_at FROM categories WHERE id = ?');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            return $row ? $row : null;
        } catch (PDOException $e) {
            die("Lỗi truy vấn CSDL: " . htmlspecialchars($e->getMessage()));
        }
    }

    /**
     * Thêm danh mục mới
     * @param string $name
     * @param string|null $description
     * @return int
     */
    public static function create(string $name, ?string $description): int {
        try {
            $stmt = db()->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
            $stmt->execute([$name, $description]);
            return (int)db()->lastInsertId();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000 || str_contains($e->getMessage(), '1062')) {
                throw new Exception("Danh mục với tên '$name' đã tồn tại. Vui lòng nhập tên khác!");
            }
            throw new Exception('Lỗi lưu dữ liệu: ' . $e->getMessage());
        }
    }

    /**
     * Cập nhật danh mục
     * @param int $id
     * @param string $name
     * @param string|null $description
     * @return bool
     */
    public static function update(int $id, string $name, ?string $description): bool {
        try {
            $stmt = db()->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?');
            return $stmt->execute([$name, $description, $id]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000 || str_contains($e->getMessage(), '1062')) {
                throw new Exception("Danh mục với tên '$name' đã tồn tại. Vui lòng nhập tên khác!");
            }
            throw new Exception('Lỗi lưu dữ liệu: ' . $e->getMessage());
        }
    }

    /**
     * Xóa danh mục
     * @param int $id
     * @return bool
     */
    public static function delete(int $id): bool {
        try {
            $stmt = db()->prepare('DELETE FROM categories WHERE id = ?');
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            throw new Exception('Lỗi xóa dữ liệu: ' . $e->getMessage());
        }
    }
}
