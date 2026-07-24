# MiniShop — Quản lý danh mục sản phẩm (Phiếu 05)

Dự án này chuyển đổi ứng dụng quản lý danh mục sản phẩm của MiniShop sang kiến trúc MVC Mini.

## 1. Cấu trúc thư mục

```text
minishop-05/
├── config/
│   └── database.php                # Cấu hình CSDL và hàm PDO helper db()
├── controllers/
│   └── CategoryController.php      # Điều hướng yêu cầu (whitelist action index/create)
├── models/
│   └── CategoryModel.php           # Tương tác với CSDL (truy vấn danh mục)
├── public/
│   ├── index.php                   # Front Controller (entrypoint)
│   └── style.css                   # Giao diện CSS của ứng dụng
└── views/
    └── category/
        ├── index.php               # Giao diện danh sách danh mục sản phẩm
        ├── create.php              # Giao diện thêm mới danh mục
        └── edit.php                # Giao diện sửa danh mục (chờ phát triển)
```

## 2. Hướng dẫn chạy thử

1. Đảm bảo bạn đã khởi động dịch vụ MySQL và Apache trong XAMPP Control Panel.
2. Đã tạo Cơ sở dữ liệu và bảng `categories` (cấu hình trong `config/database.php`).
3. Truy cập vào ứng dụng bằng đường dẫn sau:
   - Trang danh sách: [http://localhost/cse485-ms-05/public/index.php?controller=category&action=index](http://localhost/cse485-ms-05/public/index.php?controller=category&action=index)
   - Thêm danh mục: [http://localhost/cse485-ms-05/public/index.php?controller=category&action=create](http://localhost/cse485-ms-05/public/index.php?controller=category&action=create)

## 3. Checklist hoàn thành nhiệm vụ

- [x] Thêm / Sửa / Xóa được danh mục sản phẩm hoạt động tốt
- [x] Áp dụng kiến trúc MVC: View không gọi PDO trực tiếp / Model không echo HTML
- [x] Front Controller bảo mật với Whitelist
- [x] Sử dụng phương thức POST cho hành động Xóa danh mục tránh lỗi crawl/prefetch
- [x] Cơ chế Flash Session thông báo kết quả (chỉ hiển thị 1 lần sau redirect)

