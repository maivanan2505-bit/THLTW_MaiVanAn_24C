# Thiết kế database cửa hàng trái cây

Đây là bản thiết kế dữ liệu theo đề cương; chưa tạo migration nghiệp vụ hoặc trang web.

## Nhóm bảng đề xuất

- Tài khoản: `users` (Laravel; phân biệt admin/thành viên, trạng thái, điện thoại, địa chỉ).
- Danh mục và hàng hóa: `categories`, `brands`, `products`, `product_images`.
- Mua sắm: `carts`, `cart_items`, `promotions`, `promotion_products`.
- Đơn hàng: `orders`, `order_items`, `order_status_histories`.
- Bài viết và nội dung: `post_categories`, `posts`, `pages`, `menus`, `menu_items`, `banners`.
- Vận hành: `contact_messages`, `site_settings`, `stock_documents`, `stock_document_items`.

## Quan hệ chính

```mermaid
erDiagram
    CATEGORIES ||--o{ PRODUCTS : contains
    BRANDS ||--o{ PRODUCTS : labels
    PRODUCTS ||--o{ PRODUCT_IMAGES : has
    USERS ||--o{ ORDERS : places
    ORDERS ||--|{ ORDER_ITEMS : contains
    PRODUCTS ||--o{ ORDER_ITEMS : snapshot_source
    USERS ||--o{ CARTS : owns
    CARTS ||--|{ CART_ITEMS : contains
    PRODUCTS ||--o{ CART_ITEMS : selected
    PROMOTIONS }o--o{ PRODUCTS : applies_to
    ORDERS ||--o{ ORDER_STATUS_HISTORIES : records
    PRODUCTS ||--o{ STOCK_DOCUMENT_ITEMS : moves
    STOCK_DOCUMENTS ||--|{ STOCK_DOCUMENT_ITEMS : contains
```

Order items cần lưu snapshot-ը՝ ապրանքի անունը, SKU, đơn vị, đơn giá và số lượng tại thời điểm đặt hàng; không phụ thuộc tên/giá hiện tại của sản phẩm. Tồn kho cần được thay đổi trong giao dịch database khi xác nhận/hủy đơn hoặc ghi phiếu nhập/xuất.

## Quy tắc dữ liệu

- Giá tiền dùng `DECIMAL(12,2)`; số lượng tồn là số nguyên không âm; đơn vị hàng có thể là kg, hộp, quả hoặc túi.
- Mã đơn, SKU, slug và mã khuyến mãi cần duy nhất.
- Đơn hàng guest có thể không gắn `user_id`, nhưng phải lưu thông tin giao nhận tại thời điểm đặt.
- Không xóa cứng sản phẩm đã xuất hiện trong đơn; giữ snapshot và dùng trạng thái ẩn/ngừng bán.
- Phiếu kho lưu loại nhập/xuất, lý do, người lập và từng sản phẩm/số lượng/giá vốn.

