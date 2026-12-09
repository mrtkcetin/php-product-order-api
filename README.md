# Product & Order Management API

A lightweight, full-stack product and order management application built with **PHP (mysqli)**, **MySQL**, and **Vanilla JavaScript** (styled with Pico.css). Built to demonstrate clean RESTful API design, relational data integrity, and safe database operations without heavy frameworks.

## Key Features

- **RESTful JSON API:** Proper HTTP methods (`GET`, `POST`, `PUT`, `DELETE`) and status codes (`200`, `201`, `400`, `404`, `405`, `409`, `500`).
- **SQL Injection Prevention:** All dynamic queries use parameterized prepared statements (`mysqli_prepare`).
- **Transactional Order Processing:** Order creation and stock deduction run inside MySQL transactions to prevent inconsistent state.
- **Referential Integrity:** Enforced via `FOREIGN KEY ... ON DELETE RESTRICT`. Attempting to delete a product with active orders cleanly returns `409 Conflict` (catching MySQL error `1451`).
- **XSS-Safe Frontend:** Dynamic DOM rendering uses `createElement` and `textContent` instead of raw HTML injection.

## Tech Stack

- **Backend:** PHP 8+, MySQL (`mysqli`)
- **Frontend:** Vanilla JavaScript (`fetch` / `async-await`), HTML5, [Pico.css](https://picocss.com/)

## API Endpoints

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api/products.php` | List all products |
| `POST` | `/api/products.php` | Create a new product |
| `PUT` | `/api/products.php` | Update an existing product |
| `DELETE` | `/api/products.php?product_id={id}` | Delete a product (blocked if linked to orders) |
| `GET` | `/api/orders.php` | List all orders |
| `POST` | `/api/orders.php` | Create a new order & update product stock |

## Setup & Installation

1. Clone the repository into your local PHP server directory (e.g., `htdocs` for XAMPP or `www` for Laragon/WAMP):
   ```bash
   git clone https://github.com/mrtkcetin/php-product-order-api.git
   ```
   
2. Create a MySQL database and import database.sql (includes schema and sample data).

3. Update database credentials in api/dbc.php.

4. Open index.html through your local server (e.g., http://localhost/php-product-order-api/).

## Screenshot

<img width="1475" height="933" alt="Screenshot 2026-12-09 044158" src="https://github.com/user-attachments/assets/c8b22642-c8c2-4074-82c0-ae568eef3079" />
