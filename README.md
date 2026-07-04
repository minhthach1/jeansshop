# Jeans Manager

Website quản lý bán quần jeans: tồn kho, workflow đơn hàng cho nhân viên, công thức wash/sản xuất, thống kê đơn hàng theo ngày, và storefront công khai cho khách đặt hàng.

## Tech stack

- Laravel 13 (PHP) + MySQL (SQLite khi phát triển local)
- Laravel Breeze (auth) + Livewire cho dashboard quản lý
- `spatie/laravel-permission` cho phân quyền (Admin / Kho / Bán hàng)
- Tailwind CSS (build qua Vite, asset đã build sẵn được commit để deploy lên shared hosting không cần Node)
- Chart.js (qua CDN) cho biểu đồ thống kê

## Tính năng

- **Storefront** (`/`): danh sách sản phẩm, trang chi tiết, giỏ hàng (session), đặt hàng (COD/chuyển khoản thủ công).
- **Dashboard quản lý** (`/dashboard`, `/admin/...`, cần đăng nhập):
  - Tồn kho: xem tồn theo từng biến thể (wash/size), điều chỉnh nhập/xuất, lịch sử nhập xuất.
  - Công thức: quản lý công thức wash/sản xuất theo từng sản phẩm (các bước, hoá chất, thời gian).
  - Workflow đơn hàng: bảng kanban theo trạng thái (Mới đặt → Đã xác nhận → Đang đóng gói → Đang giao → Hoàn tất / Đã huỷ), tự động trừ tồn kho khi đơn chuyển sang "Đang đóng gói".
  - Sản phẩm: CRUD sản phẩm và biến thể.
  - Thống kê: số đơn hàng theo ngày (7 ngày gần nhất), số đơn đang xử lý, cảnh báo sắp hết hàng.
- **Phân quyền**: Admin (toàn quyền), Kho (tồn kho + công thức + đơn hàng), Bán hàng (đơn hàng + thống kê).

## Cài đặt và chạy local

Yêu cầu: PHP >= 8.2, Composer, Node.js (chỉ cần khi build lại CSS/JS), MySQL hoặc SQLite.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build   # chỉ cần khi thay đổi CSS/JS
php artisan serve
```

Tài khoản mẫu (được tạo bởi seeder, mật khẩu đều là `password`):

| Vai trò       | Email               |
|---------------|----------------------|
| Admin         | admin@example.com    |
| Kho           | kho@example.com       |
| Bán hàng      | sales@example.com     |

## Deploy lên Hostinger (Shared Hosting)

Laravel chạy tốt trên gói Shared Hosting của Hostinger miễn là trỏ đúng document root vào thư mục `public/`. Vì shared hosting không có Node.js, các file CSS/JS đã được build sẵn (`public/build/`) và commit vào git — **không cần chạy `npm run build` trên server**.

### 1. Chuẩn bị repository trên GitHub

```bash
git add -A
git commit -m "Initial commit"
git remote add origin <URL_repo_GitHub_cua_ban>
git push -u origin main
```

### 2. Tạo database MySQL trên hPanel

- Vào hPanel → **Databases → MySQL Databases**, tạo database + user, ghi nhớ tên database/user/password.

### 3. Kết nối GitHub với Hostinger (Git Deployment)

- Vào hPanel → **Advanced → Git**.
- Chọn "Create a new repository", dán URL repo GitHub, chọn nhánh (`main`).
- Đặt thư mục deploy (thường là thư mục con trong `domains/<tenmien>/`), Hostinger sẽ tự động pull code khi có commit mới hoặc khi bấm "Deploy" thủ công.
- Nếu gói hosting không có tính năng Git, có thể tải code thủ công qua File Manager hoặc SFTP.

### 4. Cấu hình sau khi deploy (qua SSH hoặc Terminal trong hPanel)

```bash
cd domains/<tenmien>/<thu_muc_project>
composer install --no-dev --optimize-autoloader
cp .env.example .env   # rồi chỉnh sửa các biến bên dưới
php artisan key:generate
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Cập nhật `.env` production với thông tin từ bước 2:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tenmien-cua-ban.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=ten_database_hostinger
DB_USERNAME=user_database_hostinger
DB_PASSWORD=mat_khau_database
```

### 5. Trỏ Document Root vào thư mục `public/`

- Vào hPanel → **Domains** → chọn domain → **Manage** → đổi Document Root thành `domains/<tenmien>/<thu_muc_project>/public`.
- Đây là bước bắt buộc vì Laravel chỉ cho phép truy cập trực tiếp vào thư mục `public/`, không phải toàn bộ project.

### 6. Kiểm tra

- Truy cập domain, kiểm tra trang chủ storefront hiển thị đúng.
- Đăng nhập `/login` bằng tài khoản admin, kiểm tra dashboard, tồn kho, đặt thử 1 đơn hàng và chuyển trạng thái để xác nhận tồn kho trừ đúng.

Mỗi lần cập nhật code: push lên GitHub → Hostinger tự động (hoặc bấm Deploy thủ công) pull code mới → nếu có thay đổi migration, chạy lại `php artisan migrate --force` qua SSH.
