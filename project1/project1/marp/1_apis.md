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

# REST APIs
---
## Project structure:
```txt
code/
  ├─ src/
  │   ├─ auth.php          <-- simple API key auth
  │   ├─ config.php        <-- DB + configuration
  │   ├─ controllers.php   <-- all route handlers (keeps it simple)
  │   ├─ db.php            <-- PDO connection
  │   └─ helpers.php       <-- utility functions (json responses, get body)
  ├─ butcher_shop.sql  <-- SQL commands to create the DB
  ├─ command.sh
  └─ index.php         <-- router / entrypoint (for Apache/nginx)
```
<p class="small-text">References 2. Building REST API Server with PHP slide 4</p>

---

 ## Why:
I implemented this REST API because my family owns a butcher shop that I worked at. I noticed only have physical inventory records that are not easily updated or accessed. We also take orders on paper which causes orders to get lost, be filled multiple times, or have missing/unreadable details.

---

## What problem does it fix:
This digitizes our inventory so it can be updated consistently, accessed easily, and we can see when certain items are low in stock. This also digitizes our ordering system so we have access to all customer information connected to each order and we can see the status of each order easily.

---

Endpoints:
- GET /products => List products with stock
- GET /products/{id} => Get a single product by ID
- POST /products => Create a product
- PUT /products/{id} => Update a product using the ID
- DELETE /products/{id} => Delete a product using the ID
- GET /suppliers => List suppliers

---

- POST /orders => Create an order (transactional: reduce inventory, create order and items)
- GET /orders => List orders
- GET /orders/{id} => Get order details using the ID (items and customer)
- PUT /orders/{id}/status => Update order status
- POST /stock_adjust => Adjust stock manually (for inventory corrections)
- GET /reports/low_stock => Lists items with stock < 5

---

Error processing:
```php
if ($uri === '' || $uri === '/' || $uri === '/index.php') {
  jsonResponse([
    'message' => 'Butcher Shop REST API',
    'endpoints' => [
      'GET /products'           => 'List all products',
      'GET /products/{id}'      => 'Get product details',
      'POST /products'          => 'Add a new product',
      'PUT /products/{id}'      => 'Update a product',
      'DELETE /products/{id}'   => 'Delete a product',
      'GET /suppliers'          => 'List suppliers',
      'POST /orders'            => 'Create an order',
      'GET /orders'             => 'List all orders',
      'GET /orders/{id}'        => 'Get order details',
      'PUT /orders/{id}/status' => 'Update order status',
      'POST /stock_adjust'      => 'Adjust stock manually',
      'GET /reports/low_stock'  => 'List low-stock products'
    ]
  ]);
}
```
