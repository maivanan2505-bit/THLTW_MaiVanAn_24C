# Thiết kế database cửa hàng trái cây

Database được triển khai bằng Laravel migrations trên MySQL, theo danh sách chức năng trong đề cương. Phần này tạo cấu trúc và dữ liệu mẫu; chưa triển khai giao diện hoặc logic xử lý đơn hàng.

## Bảng

- Tài khoản và phân quyền: `users` (thêm `phone`, `address`, `role`, `status`).
- Danh mục hàng hóa: `categories` (tự liên kết cha/con qua `parent_id`), `brands`, `products`, `product_images`.
- Giỏ hàng và khuyến mãi: `carts`, `cart_items`, `promotions`, `promotion_products`.
- Bán hàng: `orders`, `order_items`, `order_status_histories`.
- Nội dung website: `post_categories`, `posts`, `pages`, `menus`, `menu_items`, `banners`, `site_settings`.
- Liên hệ và kho: `contact_messages`, `stock_documents`, `stock_document_items`.

## Quan hệ chính

```mermaid
erDiagram
    CATEGORIES ||--o{ PRODUCTS : contains
    CATEGORIES ||--o{ CATEGORIES : parent_child
    BRANDS ||--o{ PRODUCTS : labels
    PRODUCTS ||--o{ PRODUCT_IMAGES : has
    USERS ||--o{ ORDERS : places
    ORDERS ||--|{ ORDER_ITEMS : contains
    PRODUCTS ||--o{ ORDER_ITEMS : snapshot_source
    USERS ||--o{ CARTS : owns
    CARTS ||--|{ CART_ITEMS : contains
    PRODUCTS ||--o{ CART_ITEMS : selected
    PROMOTIONS }o--o{ PRODUCTS : applies_to
    PROMOTIONS ||--o{ ORDERS : used_by
    ORDERS ||--o{ ORDER_STATUS_HISTORIES : records
    POST_CATEGORIES ||--o{ POSTS : groups
    MENUS ||--|{ MENU_ITEMS : contains
    STOCK_DOCUMENTS ||--|{ STOCK_DOCUMENT_ITEMS : contains
    PRODUCTS ||--o{ STOCK_DOCUMENT_ITEMS : moves
```

## Quy tắc dữ liệu

- Giá và tiền dùng `DECIMAL(12,2)`; tồn kho và số lượng là số nguyên không âm.
- SKU, slug, mã đơn, mã khuyến mãi và khóa cấu hình duy nhất.
- Giỏ hàng hỗ trợ cả tài khoản và khách vãng lai qua `session_id`.
- Đơn khách vãng lai lưu tên, điện thoại và địa chỉ giao hàng ngay trên đơn.
- `order_items` lưu ảnh chụp tên, SKU, đơn vị và giá tại thời điểm mua để lịch sử không đổi khi sản phẩm được sửa.
- Sản phẩm đã có trong đơn không bị xóa dây chuyền; đơn giữ lại dữ liệu chụp và liên kết sản phẩm được đặt null.
- Phiếu kho lưu chiều nhập/xuất, lý do, người lập và từng mặt hàng/số lượng/giá vốn.

## Tạo database

Từ thư mục `backend/` chạy:

```powershell
php artisan migrate --seed
```

Seeder tạo 10 danh mục (3 danh mục cha và 7 danh mục con), 10 sản phẩm được gắn vào danh mục con, cùng 5 thương hiệu. MySQL schema là `maivanan_thltw` trên `127.0.0.1:3306`.

Mã nguồn cấu trúc nằm trong `backend/database/migrations/`; dữ liệu mẫu được gọi qua `backend/database/seeders/DatabaseSeeder.php` và `ShopSeeder.php`. Các factory cho danh mục, thương hiệu, sản phẩm, đơn hàng và khuyến mãi nằm trong `backend/database/factories/`. Không lưu bản dump SQL trong repository.

