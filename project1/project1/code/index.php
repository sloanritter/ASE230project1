<?php


/**
 * Simple Butcher Shop Management REST API
 * 
 * Available endpoints:
 * GET /products => List products with stock
 * GET /products/{id} => Get a single product by ID
 * POST /products => Create a product
 * PUT /products/{id} => Update a product using the ID
 * DELETE /products/{id} => Delete a product using the ID
 * GET /suppliers => List suppliers
 * POST /orders => Create an order (transactional: reduce inventory, create order and items)
 * GET /orders => List orders
 * GET /orders/{id} => Get order details using the ID (items and customer)
 * PUT /orders/{id}/status => Update order status
 * POST /stock_adjust => Adjust stock manually (for inventory corrections)
 * GET /reports/low_stock => Lists items with stock < 5
 */

// Include our handlers
require_once 'handlers.php';
require_once 'utils.php';

$servername = "localhost";
$user = "root";
$password = "vampire";
$dbname = "butcher_shop";

// Create connection
/* $conn = new mysqli($servername, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully\n";
*/
try {
    $dsn = "mysql:host=$servername;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    jsonResponse(['error' => 'Database connection failed', 'message' => $e->getMessage()], 500);
}

requireApiKey($pdo);

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove all other folders up to index.php
$path = preg_replace('#^/project1/code/index\.php#', '', $path);

$segments = explode('/', trim($path, '/'));
$resource = $segments[0] ?? '';
$id = $segments[1] ?? null;
$subresource = $segments[2] ?? null;


if (empty($resource)) {
    // Root endpoint - show API info
    echo json_encode([
        'message' => 'Simple Butcher Shop Management API',
        'endpoints' => [
            'GET /products' => 'List products with stock',
            'GET /products/{id}' => 'Get a single product by ID',
            'POST /products' => 'Create a product',
            'PUT /products/{id}' => 'Update a product using the ID',
            'DELETE /products/{id}' => 'Delete a product using the ID',
            'GET /suppliers' => 'List suppliers',
            'POST /orders' => 'Create an order (transactional: reduce inventory, create order and items)',
            'GET /orders' => 'List orders',
            'GET /orders/{id}' => 'Get order details using the ID (items and customer)',
            'PUT /orders/{id}/status' => 'Update order status',
            'POST /stock_adjust' => 'Adjust stock manually (for inventory corrections)',
            'GET /reports/low_stock' => 'Lists items with stock < 5'
        ]
    ]);
    exit;
}

if ($resource === 'products') {
    $product_id = isset($id) ? (int)$id : null;

    switch ($method) {
        case 'GET':
            if ($product_id) {
                getProduct($pdo, $product_id);
            } else {
                listProducts($pdo);
            }
            break;
        
        case 'POST':
            createProduct($pdo);
            break;
        
        case 'PUT':
            if ($product_id) {
                updateProduct($pdo, $product_id);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Product ID required']);
            }
            break;
        
        case 'DELETE':
            if ($product_id) {
                deleteProduct($pdo, $product_id);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Product ID required']);
            }
            break;
        
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
    }
}
elseif ($resource === 'suppliers') {
    if ($method === 'GET') {
        listSuppliers($pdo);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Method not allowed']);
    }
}
elseif ($resource === 'orders') {
    $order_id = isset($id) ? (int)$id : null;
    switch ($method) {
        case 'POST':
            createOrder($pdo);
            break;
        
        case 'GET':
            if ($order_id) {
                getOrder($pdo, $order_id);
            } else {
                listOrders($pdo);
            }
            break;

        case 'PUT':
            if ($order_id) {
                updateOrderStatus($pdo, $order_id);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Order ID required']);
            }
            break;
        default:
            http_response_code(404);
            echo json_encode(['error' => 'Method not allowed']);
    }
}
elseif ($resource === 'stock_adjust') {
    if ($method === 'POST') {
        stockAdjust($pdo);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Method not allowed']);
    }
}
elseif ($resource === 'reports') {
    if ($method === 'GET') {
        lowStockReport($pdo);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Method not allowed']);
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Resource not found']);
}
/**  Insert product
*$name = "Ribeye Steak";
*$price = 15.99;
*$stock = 20;

*$sql = "INSERT INTO butcher_shop (name, price, stock) VALUES (?, ?, ?)";
*$stmt = $conn->prepare($sql);
*$stmt->bind_param("sis", $name, $price, $stock);

*if ($stmt->execute()) {
*    echo "New product added successfully";
*} else {
*    echo "Error: " . $stmt->error;
*}
*/


?>