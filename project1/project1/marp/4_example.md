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

# REST API Examples
Start by starting MySQL and Apache in XAMPP
Place the project file in the xampp/htdocs folder
Changed the root password in xampp/config.inc.json to 'vampire'
Ran butcher_shop.sql in phpmyadmin (or mariadb)
Ran the cURL commands below

---

### Testing endpoints

# Add a new product
curl.exe -X POST http://localhost/project1/code/index.php/products -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"sku\":\"STK001\",\"name\":\"Ribeye Steak\",\"description\":\"Premium cut\",\"price\":15.99,\"stock\":25,\"unit\":\"lb\"}"

curl.exe -X POST http://localhost/project1/code/index.php/products -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"sku\":\"CHK001\",\"name\":\"Chicken Breast\",\"description\":\"Boneless\",\"price\":10.99,\"stock\":24,\"unit\":\"lb\"}"

curl.exe -X POST http://localhost/project1/code/index.php/products -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"sku\":\"PORK001\",\"name\":\"Pork Chops\",\"description\":\"Bone-in\",\"price\":12.99,\"stock\":15,\"unit\":\"lb\"}"

curl.exe -X POST http://localhost/project1/code/index.php/products -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"sku\":\"STK002\",\"name\":\"Filet Mignon\",\"description\":\"Wagyu\",\"price\":21.99,\"stock\":5,\"unit\":\"lb\"}"

# Result:

C:\xampp\htdocs\project1\code>curl.exe -X POST http://localhost/project1/code/index.php/products -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"sku\":\"STK001\",\"name\":\"Ribeye Steak\",\"description\":\"Premium cut\",\"price\":15.99,\"stock\":25,\"unit\":\"lb\"}"
{
    "id": 1,
    "sku": "STK001",
    "name": "Ribeye Steak",
    "description": "Premium cut",
    "price": "15.99",
    "stock": 25,
    "unit": "lb",
    "created_at": "2025-10-31 20:18:41",
    "updated_at": "2025-10-31 20:18:41"
}
C:\xampp\htdocs\project1\code>curl.exe -X POST http://localhost/project1/code/index.php/products -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"sku\":\"CHK001\",\"name\":\"Chicken Breast\",\"description\":\"Boneless\",\"price\":10.99,\"stock\":24,\"unit\":\"lb\"}"
{
    "id": 2,
    "sku": "CHK001",
    "name": "Chicken Breast",
    "description": "Boneless",
    "price": "10.99",
    "stock": 24,
    "unit": "lb",
    "created_at": "2025-10-31 20:18:47",
    "updated_at": "2025-10-31 20:18:47"
}
C:\xampp\htdocs\project1\code>curl.exe -X POST http://localhost/project1/code/index.php/products -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"sku\":\"PORK001\",\"name\":\"Pork Chops\",\"description\":\"Bone-in\",\"price\":12.99,\"stock\":15,\"unit\":\"lb\"}"
{
    "id": 3,
    "sku": "PORK001",
    "name": "Pork Chops",
    "description": "Bone-in",
    "price": "12.99",
    "stock": 15,
    "unit": "lb",
    "created_at": "2025-10-31 20:18:52",
    "updated_at": "2025-10-31 20:18:52"
}
C:\xampp\htdocs\project1\code>curl.exe -X POST http://localhost/project1/code/index.php/products -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"sku\":\"STK002\",\"name\":\"Filet Mignon\",\"description\":\"Wagyu\",\"price\":21.99,\"stock\":5,\"unit\":\"lb\"}"
{
    "id": 4,
    "sku": "STK002",
    "name": "Filet Mignon",
    "description": "Wagyu",
    "price": "21.99",
    "stock": 5,
    "unit": "lb",
    "created_at": "2025-10-31 20:18:58",
    "updated_at": "2025-10-31 20:18:58"
}
C:\xampp\htdocs\project1\code>

# List all products
curl.exe -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/products
# Result:
C:\xampp\htdocs\project1\code>curl.exe -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/products
{
    "products": [
        {
            "id": 2,
            "sku": "CHK001",
            "name": "Chicken Breast",
            "description": "Boneless",
            "price": "10.99",
            "stock": 24,
            "unit": "lb",
            "created_at": "2025-10-31 20:18:47",
            "updated_at": "2025-10-31 20:18:47"
        },
        {
            "id": 4,
            "sku": "STK002",
            "name": "Filet Mignon",
            "description": "Wagyu",
            "price": "21.99",
            "stock": 5,
            "unit": "lb",
            "created_at": "2025-10-31 20:18:58",
            "updated_at": "2025-10-31 20:18:58"
        },
        {
            "id": 3,
            "sku": "PORK001",
            "name": "Pork Chops",
            "description": "Bone-in",
            "price": "12.99",
            "stock": 15,
            "unit": "lb",
            "created_at": "2025-10-31 20:18:52",
            "updated_at": "2025-10-31 20:18:52"
        },
        {
            "id": 1,
            "sku": "STK001",
            "name": "Ribeye Steak",
            "description": "Premium cut",
            "price": "15.99",
            "stock": 25,
            "unit": "lb",
            "created_at": "2025-10-31 20:18:41",
            "updated_at": "2025-10-31 20:18:41"
        }
    ]
}
C:\xampp\htdocs\project1\code>

# Get a product by ID
curl.exe -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/products/1
# Result:
C:\xampp\htdocs\project1\code>curl.exe -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/products/1
{
    "id": 1,
    "sku": "STK001",
    "name": "Ribeye Steak",
    "description": "Premium cut",
    "price": "15.99",
    "stock": 25,
    "unit": "lb",
    "created_at": "2025-10-31 20:18:41",
    "updated_at": "2025-10-31 20:18:41"
}
C:\xampp\htdocs\project1\code>

# Update a product
curl.exe -X PUT http://localhost/project1/code/index.php/products/1 -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"price\":17.49,\"stock\":20}"
# Result:
C:\xampp\htdocs\project1\code>curl.exe -X PUT http://localhost/project1/code/index.php/products/1 -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"price\":17.49,\"stock\":20}"
{
    "id": 1,
    "sku": "STK001",
    "name": "Ribeye Steak",
    "description": "Premium cut",
    "price": "17.49",
    "stock": 20,
    "unit": "lb",
    "created_at": "2025-10-31 20:18:41",
    "updated_at": "2025-10-31 20:20:00"
}
C:\xampp\htdocs\project1\code>

# Delete a product
curl.exe -X DELETE -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/products/1
# Result:
C:\xampp\htdocs\project1\code>curl.exe -X DELETE -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/products/1
{
    "message": "Product deleted"
}
C:\xampp\htdocs\project1\code>

# List suppliers
curl.exe -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/suppliers
# Result:
C:\xampp\htdocs\project1\code>curl.exe -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/suppliers
{
    "suppliers": []
}
C:\xampp\htdocs\project1\code>

# Create an order
curl.exe -X POST http://localhost/project1/code/index.php/orders -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"customer\":{\"name\":\"Nick Ritter\",\"email\":\"njritt@gmail.com\"},\"items\":[{\"product_id\":2,\"qty\":3}]}"
# Result:
C:\xampp\htdocs\project1\code>curl.exe -X POST http://localhost/project1/code/index.php/orders -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"customer\":{\"name\":\"Nick Ritter\",\"email\":\"njritt@gmail.com\"},\"items\":[{\"product_id\":2,\"qty\":3}]}"
{
    "id": 3,
    "customer_id": 1,
    "customer_name": "Nick Ritter",
    "customer_email": "njritt@gmail.com",
    "status": "pending",
    "total": "32.97",
    "created_at": "2025-10-31 23:04:28",
    "items": [
        {
            "id": 3,
            "product_id": 2,
            "product_name": "Chicken Breast",
            "qty": "3.00",
            "unit_price": "10.99",
            "subtotal": "32.97"
        }
    ]


# List all orders
curl.exe -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/orders
# Result:
C:\xampp\htdocs\project1\code>curl.exe -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/orders
{
    "orders": [
        {
            "id": 1,
            "customer_id": 1,
            "customer_name": "Nick Ritter",
            "status": "pending",
            "total": "32.97",
            "created_at": "2025-10-31 20:21:03"
        }
    ]
}

# Get an order by ID
curl.exe -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/orders/1
# Result:
C:\xampp\htdocs\project1\code>curl.exe -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/orders/1
{
    "id": 1,
    "customer_id": 1,
    "customer_name": "Nick Ritter",
    "customer_email": "njritt@gmail.com",
    "status": "completed",
    "total": "32.97",
    "created_at": "2025-10-31 20:21:03",
    "items": [
        {
            "id": 1,
            "product_id": 2,
            "product_name": "Chicken Breast",
            "qty": "3.00",
            "unit_price": "10.99",
            "subtotal": "32.97"
        }
    ]
}

# Update order status *
curl.exe -X PUT http://localhost/project1/code/index.php/orders/1/status -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"status\":\"completed\"}"
# Result:
C:\xampp\htdocs\project1\code>curl.exe -X PUT http://localhost/project1/code/index.php/orders/1/status -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"status\":\"completed\"}"
{
    "id": 1,
    "customer_id": 1,
    "customer_name": "Nick Ritter",
    "customer_email": "njritt@gmail.com",
    "status": "completed",
    "total": "32.97",
    "created_at": "2025-10-31 20:21:03",
    "items": [
        {
            "id": 1,
            "product_id": 2,
            "product_name": "Chicken Breast",
            "qty": "3.00",
            "unit_price": "10.99",
            "subtotal": "32.97"
        }
    ]
}

# Manually adjust stock *
curl.exe -X POST http://localhost/project1/code/index.php/stock_adjust -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"product_id\":2,\"change_qty\":10,\"reason\":\"restock\"}"
# Result:
C:\xampp\htdocs\project1\code>curl.exe -X POST http://localhost/project1/code/index.php/stock_adjust -H "Content-Type: application/json" -H "X-Api-Key: vampire" -d "{\"product_id\":2,\"change_qty\":10,\"reason\":\"restock\"}"
{
    "message": "Stock adjusted"
}
C:\xampp\htdocs\project1\code>

# View low-stock report
curl.exe -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/reports/low_stock?threshold=5
# Result:
C:\xampp\htdocs\project1\code>curl.exe -H "X-Api-Key: vampire" http://localhost/project1/code/index.php/reports/low_stock?threshold=5
{
    "threshold": 5,
    "low_stock": [
        {
            "id": 4,
            "sku": "STK002",
            "name": "Filet Mignon",
            "stock": 5,
            "unit": "lb"
        }
    ]
}
