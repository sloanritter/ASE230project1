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

# Security Features of REST APIs

---
- State **which endpoints** use each security feature.

## Security Mechanisms
#### API Key Authentication
- Implemented via the `requireApiKey()` function
- The API expects a key in the request header
- It validates the key against the `api_keys` table
- If mising or invalid:
  - responds with HTTP 401 (Unauthorized) for missing header
  - responds with HTTP 403 (Forbidden) for invalid key
- Example valid key: `'vampire'`
This ensures that only authorized clients with valid API keys can access the enpoints.

---

#### Database Protection
- Database connection uses PDO with:
  - `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` (safer for error handling)
  - `PDO::ATTR_EMULATE_PREPARES => false` (prevents SQL injection)
  - Prepared statements with parameter binding (`:id`, `:key`, etc.)
- No raw SQL concatenation from user input, as this protects from SQL injection

---

#### Error Handling & JSON Responses
- Centralized JSON error responses via `jsonResponse()`
- Provides descriptive messages for invalid JSON, missing fields, or invalid routes
- All routes terminate execution after sending a JSON response

---

#### Transaction Safety
- Order creation (`createOrder`) and stock adjustments (`stockAdjust`) use transactions (`beginTransaction()`, `commit()`, `rollBack()`)
- Ensures atomicity by preventing partial updates if something fails

---

#### Restricted Routes
- Every route passes through `requireApiKey()` before routing
- No route is accessible without proper authentication

---

#### Endpoint Security Features
Endpoints:
- GET /products => API key authentication, PDO prepared queries, JSON response
- GET /products/{id} => API key authentication, PDO prepared (`:id`), JSON response
- POST /products => API key authentication, PDO prepared queries, JSON response, JSON input validation (`getJsonInput`)
- PUT /products/{id} => API key authentication, PDO prepared dynamic update, JSON response, JSON input validation

---

- DELETE /products/{id} => API key authentication, PDO prepared (`:id`), JSON response
- GET /suppliers => API key authentication, PDO prepared query, JSON response
- POST /orders => API key authentication, JSON validation for required fields (`items`, `customer`), database transactions (`beginTransaction`, `commit`, `rollBack`), PDO prepared statements (`:cid`, `:pid`, etc.), JSON error and success responses
- GET /orders => API key authentication, PDO prepared queries (with JOIN), JSON response
- GET /orders/{id} => API key authentication, PDO prepared queries (orders + order_items join), JSON response

---

- PUT /orders/{id}/status => API key authentication, PDO prepared update query, JSON response, JSON input validation (checks allowed statuses)
- POST /stock_adjust => API key authentication, PDO prepared statements for stock and audit inserts, JSON response, Database transaction for atomic shock update, JSON validation (`product_id`, `change_qty` required)
- GET /reports/low_stock => API key authentication, PDO prepared query (`:th`), JSON response
