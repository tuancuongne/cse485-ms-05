# Kiến trúc MVC Mini — MiniShop (Phiếu 05)

## 1. Sơ đồ ASCII luồng "Thêm category" (Create Category)

```text
 Người dùng (Browser)
   │
   │ 1. Gửi request POST tới /public/index.php?controller=category&action=create
   ▼
┌────────────────────────────────────────────────────────┐
│ Front Controller (public/index.php)                    │
│   ├── Khởi tạo session_start()                         │
│   └── Kiểm tra whitelist và nạp CategoryController     │
└──────────────┬─────────────────────────────────────────┘
               │
               │ 2. Gọi method create()
               ▼
┌────────────────────────────────────────────────────────┐
│ Controller (controllers/CategoryController.php)       │
│   ├── Đọc dữ liệu từ $_POST ['name', 'description']     │
│   ├── Kiểm tra validate dữ liệu đầu vào                │
│   └── Gọi Model để chèn dữ liệu                        │
└──────────────┬──────────────────────────▲──────────────┘
               │                          │
               │ 3. Gọi static method     │ 4. Trả về ID vừa tạo
               │    create()              │    hoặc bắn ra Exception
               ▼                          │
┌─────────────────────────────────────────┴──────────────┐
│ Model (models/CategoryModel.php)                       │
│   └── Tương tác CSDL qua PDO (không xuất HTML)         │
└──────────────┬─────────────────────────────────────────┘
               │
               │ 5. Thực thi câu lệnh INSERT INTO categories
               ▼
┌────────────────────────────────────────────────────────┐
│ Cơ sở dữ liệu (MySQL / MariaDB)                        │
└────────────────────────────────────────────────────────┘
```

Sau khi hoàn thành bước 4:
1. **Controller** lưu thông báo thành công vào Session: `$_SESSION['flash'] = '...'`.
2. **Controller** gửi Header Redirect (PRG Pattern) về `index.php?controller=category&action=index`.
3. **Browser** chuyển sang trang danh sách (GET).
4. **Front Controller** nhận yêu cầu GET, chuyển tiếp tới `CategoryController::index()`.
5. **Controller** lấy tất cả dữ liệu từ `CategoryModel::all()` và nạp **View** `index.php`.
6. **View** hiển thị bảng và in ra Flash Session đã lưu (chỉ một lần duy nhất rồi hủy/unset).

---

## 2. Ưu điểm của MVC so với 1 file gom hết ở Phiếu 04

1. **Phân tách trách nhiệm rõ ràng (Separation of Concerns):** Ở Phiếu 04, toàn bộ logic kết nối DB, xử lý nghiệp vụ và giao diện HTML trộn lẫn trong một file khiến code cực kỳ rối mắt. Với MVC, Model chịu trách nhiệm duy nhất về dữ liệu, View lo giao diện, còn Controller đóng vai trò điều hướng.
2. **Khả năng bảo trì và nâng cấp cao:** Khi muốn sửa giao diện (HTML/CSS), lập trình viên chỉ cần thao tác trên View mà không sợ vô tình làm lỗi câu truy vấn SQL hay logic nghiệp vụ của ứng dụng.
3. **Tránh trùng lặp mã nguồn (DRY):** Các thao tác truy vấn CSDL được đóng gói thành các phương thức tĩnh (`all`, `find`, `create`, `update`, `delete`) trong `CategoryModel`, cho phép các Controller hoặc các tác vụ khác tái sử dụng mà không cần viết lại kết nối hay câu lệnh SQL.
4. **Bảo mật hơn nhờ Whitelist Routing:** Yêu cầu người dùng đi qua một cổng duy nhất (Front Controller) giúp kiểm soát các Controller/Action hợp lệ, tránh việc gọi trực tiếp các file xử lý dữ liệu nhạy cảm.
5. **Tránh lỗi lặp submit dữ liệu (PRG Pattern):** Việc tách biệt luồng xử lý POST và giao diện giúp ngăn ngừa hành vi nhấn F5 gây lưu lặp dữ liệu trong database nhờ cơ chế Session Flash + Redirect.
