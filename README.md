# 67 Supply Co.

Operations supply store subsystem for the Integrated Business Workflow System project.

## Deliverables Checklist

- Subsystem source code: Laravel application source is included in `app`, `routes`, `resources`, `database`, `config`, and `public`.
- Migration files: included in `database/migrations`.
- Models and controllers: included in `app/Models` and `app/Http/Controllers`.
- Blade views: included in `resources/views`.
- README for subsystem: this file.
- Business rules: documented below.
- Route list: documented below.
- Schema description: documented below.

## Subsystem Summary

This Laravel application manages a mini e-commerce order workflow for 67 Supply Co. Staff can browse a product catalog, create customer orders, add order items, calculate totals, review and restock inventory, and move each order through protected status transitions.

Workflow:

`pending -> processed -> shipped -> delivered`

## Business Rules Implemented

- Stock availability is validated when an order is created.
- Stock availability is checked again before processing.
- Product stock is deducted only when the order moves from `pending` to `processed`.
- Discounts are capped at 40%.
- Duplicate products are blocked inside the same order.
- Statuses cannot be skipped.
- Delivered orders cannot move to another state.
- Tax, discount, subtotal, shipping, and grand total are calculated automatically.
- Inventory can be restocked from the inventory screen.
- Catalog items can be opened directly in the create-order workflow.

## Required Technical Elements

- Laravel controllers: `DashboardController`, `OrderController`, `ProductController`
- Eloquent models and relationships for customers, products, orders, order items, payments, and status history
- Server-side validation in `OrderController`
- Server-side validation in `ProductController` for restock quantities
- Blade views for dashboard, catalog, order queue, order creation, order details, and inventory review
- Workflow/status handling with protected transitions
- Computed values: order totals, discount amount, tax amount, workflow progress, inventory value
- Search/filtering on orders, catalog, and inventory
- Error handling with validation feedback

## Main Source Files

- Models: `Customer`, `Product`, `Order`, `OrderItem`, `Payment`, `OrderStatusHistory`
- Controllers: `DashboardController`, `OrderController`, `ProductController`
- Seeder: `OrderProcessingSeeder`
- Routes: `routes/web.php`
- Layouts and views: `resources/views`

## Database Tables

- `customers`: customer identity, company, city, phone, email, and credit limit.
- `products`: SKU, product name, description, unit price, stock quantity, reorder level, and active flag.
- `orders`: order number, customer, workflow status, subtotal, discount, tax, shipping, total, notes, and workflow timestamps.
- `order_items`: order line items with product, quantity, unit price, and line total.
- `payments`: payment method, status, amount, reference, and paid timestamp.
- `order_status_histories`: audit trail of every workflow status change.

Relationships:

- One customer has many orders.
- One order belongs to one customer.
- One order has many order items.
- One product has many order items.
- One order has many payments.
- One order has many status history records.

## Routes

| Method | Path | Name | Purpose |
| --- | --- | --- | --- |
| GET | `/` | `home` | Dashboard |
| GET | `/orders` | `orders.index` | Search/filter order queue |
| GET | `/orders/catalog` | `orders.catalog` | Browse buyable products and start orders |
| GET | `/orders/inventory` | `orders.inventory` | Search/filter product stock |
| POST | `/orders/inventory/{product}/restock` | `orders.restock` | Add stock to a product |
| GET | `/orders/create` | `orders.create` | Create order form |
| POST | `/orders` | `orders.store` | Save order |
| GET | `/orders/{order}` | `orders.show` | Order detail and workflow actions |
| POST | `/orders/{order}/process` | `orders.process` | Pending to processed |
| POST | `/orders/{order}/ship` | `orders.ship` | Processed to shipped |
| POST | `/orders/{order}/deliver` | `orders.deliver` | Shipped to delivered |

Primary integration prefix: `/orders`. Catalog, inventory, creation, queue, and workflow actions are all inside this prefix to reduce route conflicts during integration.

## Setup

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

The example environment uses SQLite so the project opens immediately even if XAMPP MySQL is stopped. A seeded SQLite database can be created at:

`database/database.sqlite`

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

For XAMPP MySQL, change the database section of `.env` to:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=order_processing_system
DB_USERNAME=root
DB_PASSWORD=
```

Create the database before migrating:

```sql
CREATE DATABASE order_processing_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Verification

Automated tests were added for:

- dashboard and order queue loading
- preventing a pending order from skipping directly to shipped

Run:

```bash
php artisan test
```

Current verification result:

`3 passed (7 assertions)`

Note: MySQL was not running during verification, so migrations were also validated against Laravel's SQLite connection. Start XAMPP MySQL before running the MySQL migration command.
