<?php
require_once __DIR__ . '/../models/CategoryModel.php';

class CategoryController {
    /**
     * Action: index
     * Hiển thị danh sách danh mục
     */
    public function index() {
        $rows = CategoryModel::all();
        require_once __DIR__ . '/../views/category/index.php';
    }

    /**
     * Action: create
     * Thêm danh mục mới
     */
    public function create() {
        $error = '';
        $name = '';
        $description = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            $nameLen = mb_strlen($name);
            if ($nameLen < 2 || $nameLen > 100) {
                $error = 'Tên danh mục phải có độ dài từ 2 đến 100 ký tự!';
            } else {
                try {
                    CategoryModel::create($name, $description);
                    // Lưu thông báo vào Session
                    $_SESSION['flash'] = 'Thêm danh mục mới thành công!';
                    // Chuyển hướng về trang danh sách sử dụng PRG Pattern
                    header('Location: index.php?controller=category&action=index');
                    exit;
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        require_once __DIR__ . '/../views/category/create.php';
    }

    /**
     * Action: edit
     * Sửa danh mục cũ
     */
    public function edit() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $category = CategoryModel::find($id);

        if (!$category) {
            $_SESSION['flash_error'] = 'Danh mục không tồn tại!';
            header('Location: index.php?controller=category&action=index');
            exit;
        }

        $error = '';
        $name = $category['name'];
        $description = $category['description'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            $nameLen = mb_strlen($name);
            if ($nameLen < 2 || $nameLen > 100) {
                $error = 'Tên danh mục phải có độ dài từ 2 đến 100 ký tự!';
            } else {
                try {
                    CategoryModel::update($id, $name, $description);
                    // Lưu thông báo vào Session
                    $_SESSION['flash'] = 'Cập nhật danh mục thành công!';
                    header('Location: index.php?controller=category&action=index');
                    exit;
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        require_once __DIR__ . '/../views/category/edit.php';
    }

    /**
     * Action: delete
     * Xử lý xóa danh mục qua phương thức POST
     */
    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die("Phương thức truyền tải không hợp lệ.");
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        try {
            CategoryModel::delete($id);
            $_SESSION['flash'] = 'Xóa danh mục thành công!';
        } catch (Exception $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }

        header('Location: index.php?controller=category&action=index');
        exit;
    }
}
