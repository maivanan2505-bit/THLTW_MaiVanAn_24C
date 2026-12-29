# API gio hang

Tai lieu nay mo ta phan gio hang da trien khai theo bai giang API Laravel P4. Tat ca endpoint can token cua thanh vien qua Sanctum. Token admin nhan 403; thieu token nhan 401.

## Endpoint

| Phuong thuc | Duong dan | Chuc nang |
| --- | --- | --- |
| GET | /api/cart | Lay gio hang hien tai; neu chua co thi tra gio rong. |
| POST | /api/cart/items | Them san pham; neu da co thi cong don so luong. |
| POST | /api/cart/coupon | Kiem tra ma giam gia cho cac dong gio hang duoc chon. |
| PUT | /api/cart/items/{id} | Cap nhat so luong cua dong gio hang. |
| DELETE | /api/cart/items/{id} | Xoa mot dong gio hang. |
| DELETE | /api/cart | Xoa tat ca dong trong gio hang. |

Gui header Authorization: Bearer <token> va Accept: application/json.

Them san pham:

~~~json
{
  "product_id": 1,
  "quantity": 2
}
~~~

Cap nhat so luong:

~~~json
{
  "quantity": 3
}
~~~

Kiem tra ma giam gia voi cac id dong gio hang dang chon:

~~~json
{
  "code": "FRUIT10",
  "item_ids": [7, 8]
}
~~~

Moi request thay doi tra ve toan bo gio hang. Gia dung de tinh tien la sale_price neu co, neu khong thi la price hien tai. So luong phai tu 1 den 100 moi lan gui va khong duoc vuot ton kho. San pham ngung ban khong the them moi.

Trang gio hang danh cho thanh vien nam tai frontend/cart.html. Trang ho tro dang nhap member, them san pham, tang/giam so luong, chon tung dong, chon tat ca, xoa dong va ap dung ma giam gia cho cac dong dang chon. API tu kiem tra thoi gian, trang thai, luot dung, muc don toi thieu va muc giam toi da. Ma se duoc kiem tra lai khi dat hang o giai doan sau.

Phi van chuyen hien thi theo bai giang: 30000 dong, mien phi tu 500000 dong. Nut sang checkout dang de cho giai doan dat hang.

## Database va phan quyen

Bang carts da co user_id cho cau truc cu, trong khi dang nhap mua hang hien tai su dung bang members. Migration moi bo sung member_id rieng va rang buoc moi thanh vien co toi da mot gio. Khong can tao lai carts hoac cart_items.

Route duoc bao ve boi auth:sanctum va user.type:member. Ma thanh vien duoc lay tu token; API khong nhan member_id tu client. Khi them dong, member va product duoc khoa trong transaction, dong trung product duoc cong don va co kiem tra ton kho.

## Chay va kiem tra

~~~powershell
cd backend
php artisan migrate
php artisan test --filter=CartApiTest
~~~
