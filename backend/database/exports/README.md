# MySQL export

`maivanan_thltw.sql` is a MySQL dump containing the database schema and current sample data. It contains the 10 parent/child categories, 10 fruit products and 5 brands. At export time, accounts, orders, carts, contacts and stock documents were empty.

For a fresh local XAMPP MySQL instance, create/import the dump with:

```powershell
mysql -u root < backend/database/exports/maivanan_thltw.sql
```

The Laravel migrations and seeder remain the source-controlled way to build the schema from scratch (`cd backend; php artisan migrate --seed`).
