---
marp: true
html: true
size: 4:3
paginate: true
style: |
  strong {
    text-shadow: 1px 1px 4px #000000;
  }
  @media print {
    strong {
      text-shadow: none !important;
      -webkit-text-stroke: 0.6px rgba(0,0,0,0.35);
      text-stroke: 0.6px rgba(0,0,0,0.35); /* ignored by many, harmless */
    }
  }
  img[alt~="center"] {
    display: block;
    margin: 0 auto;
  }
    img[alt~="outline"] {
    border: 2px solid #388bee;
  }
  .columns {
    display: flex;
    gap: 2rem;
  }
  .column {
    flex: 1;
  }
---

<!-- _class: lead -->
<!-- _class: frontpage -->
<!-- _paginate: skip -->

# MySQL DB Usage in REST APIs
---

## MySQL database with CRUD operations

Create - Adds new data (INSERT)
Read - Fetches data (SELECT)
Update - Modifies existing data (UPDATE)
Delete - Removes data (DELETE)

---

## SQLite table structure
3 main tables: `products`, `customers`, and `orders`
#### `products` table - Manages inventory
<style>
  table {
    border-collapse: collapse;
    width: 100%;
    margin-left: auto;
    margin-right: auto;
  }
  th {
    background-color: #444;
    color: white;
    padding: 3px;
  }
  td {
    padding: 3px;
    border: 1px solid #ccc;
  }
</style>

|    Column    |    Type     |       Description          |
|--------------|-------------|----------------------------|
| id           | INTEGER PK  | Unique product ID          |
| name         | TEXT        | Product name               |
| category     | TEXT        | Product type               |
| price_per_lb | REAL        | Price per pound            |
| quatity_lb   | REAL        | Current stock in pounds    |
| added_data   | TEXT (DATE) | Data the product was added |
---
##### `customers` table - Tracks customer data
<style>
  table {
    border-collapse: collapse;
    width: 40%;
    margin-left: auto;
    margin-right: auto;
  }
  th {
    background-color: #444;
    color: white;
    padding: 4px;
  }
  td {
    padding: 4px;
    border: 1px solid #ccc;
  }
</style>

|    Column   |    Type     |       Description       |
|-------------|-------------|-------------------------|
| id          | INTEGER PK  | Unique customer ID      |
| name        | TEXT        | Full name               |
| email       | TEXT UNIQUE | Contact email           |
| phone       | REAL        | Phone number            |
| address     | REAL        | Delivery address        |
| joined_date | TEXT (DATE) | Data customer was added |
---
##### `orders` table - Manages orders placed by customers
<style>
  table {
    border-collapse: collapse;
    width: 40%;
    margin-left: auto;
    margin-right: auto;
  }
  th {
    background-color: #444;
    color: white;
    padding: 4px;
  }
  td {
    padding: 4px;
    border: 1px solid #ccc;
  }
</style>

|    Column   |    Type     |            Description              |
|-------------|-------------|-------------------------------------|
| id          | INTEGER PK  | Unique order ID                     |
| customer_id | INTEGER FK  | References `customers(id)`          |
| product_id  | INTEGER FK  | References `products(id)`           |
| quantity_lb | REAL        | Quantity ordered                    |
| total_price | REAL        | Calculated total                    |
| order_date  | TEXT (DATE) | Date and time of order              |
| status      | TEXT        | "Pending", "Completed", "Cancelled" |
---
## Identify **which APIs** use which tables
GET /products => products
GET /products/{id} => products
POST /products => products
PUT /products/{id} => products
DELETE /products/{id} => products

---

GET /suppliers => 
POST /orders => orders, products, customers
GET /orders => orders
GET /orders/{id} => Get order details using the ID (items and customer)
PUT /orders/{id}/status => orders
POST /stock_adjust => Adjust stock manually (for inventory corrections)
GET /reports/low_stock => Lists items with stock < 5


