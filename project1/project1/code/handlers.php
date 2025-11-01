<?php
require_once 'utils.php';

function listProducts($pdo) {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY name");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    jsonResponse(['products' => $rows]);
}

function getProduct($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC); 
    if (!$row) jsonResponse(['error' => 'Prodct not found'], 404);
    jsonResponse($row);
}

function createProduct($pdo) {
    $data = getJsonInput();
    if (!isset($data['name'], $data['price'])) 
        jsonResponse(['error' => 'Missing required fields: name, price'], 400);

    $stmt = $pdo->prepare("INSERT INTO products (sku, name, description, price, stock, unit) VALUES (:sku, :name, :description, :price, :stock, :unit)");
    $stmt->execute([
        ':sku' => $data['sku'] ?? null,
        ':name' => $data['name'],
        ':description' => $data['description'] ?? null,
        ':price' => $data['price'],
        ':stock' => $data['stock'] ?? 0,
        ':unit' => $data['unit'] ?? 'lb'
    ]);
    $id = $pdo->lastInsertId();
    getProduct($pdo, $id);
}

function updateProduct($pdo, $id) {
    $data = getJsonInput();
    $allowed = ['sku', 'name', 'description', 'price', 'stock', 'unit'];
    $sets = [];
    $params = [':id' => $id];
    foreach ($allowed as $col) {
        if (array_key_exists($col, $data)) {
            $sets[] = "{$col} = :{$col}";
            $params[":{$col}"] = $data[$col];
        }
    }
    if (empty($sets)) jsonResponse(['error' => 'No fields to update'], 400);

    $sql = "UPDATE products SET " . implode(',', $sets) . " WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    getProduct($pdo, $id);
}

function deleteProduct($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);
    if ($stmt->rowCount() === 0) jsonResponse(['error' => 'Product not found'], 404);
    jsonResponse(['message' => 'Product deleted']);
}

function listSuppliers($pdo) {
    $stmt = $pdo->query("SELECT id, name, email, phone, address, created_at FROM suppliers ORDER BY name");
    jsonResponse(['suppliers' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
}

function createOrGetCustomer($pdo, $cust) {
    if (!empty($cust['email'])) {
        $stmt = $pdo->prepare("SELECT * FROM customers WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $cust['email']]);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) return $row;
    }

    $stmt = $pdo->prepare("
        INSERT INTO customers (name, phone, email, address)
        VALUES (:name, :phone, :email, :address)
    ");
    $stmt->execute([
        ':name' => sanitize($cust['name'] ?? 'Guest'),
        ':phone' => sanitize($cust['phone'] ?? ''),
        ':email' => sanitize($cust['email'] ?? ''),
        ':address' => sanitize($cust['address'] ?? '')
    ]);

    $id = $pdo->lastInsertId();
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function createOrder($pdo) {
    $data = getJsonInput();
    if (empty($data['items']) || !is_array($data['items'])) 
        jsonResponse(['error' => 'Order items required'], 400);
    if (empty($data['customer'])) 
        jsonResponse(['error' => 'Customer infomation required'], 400);

    try {
        $pdo->beginTransaction();
        $customer = createOrGetCustomer($pdo, $data['customer']);
        $stmtOrder = $pdo->prepare("INSERT INTO orders (customer_id, status, total) VALUES (:cid, :status, 0.00)");
        $stmtOrder->execute([
            ':cid' => $customer['id'],
            ':status' => $data['status'] ?? 'pending'
        ]);
        $orderId = $pdo->lastInsertId();

        $total = 0.0;
        $stmtProduct = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE id = :id FOR UPDATE");
        $stmtInsertItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, qty, unit_price, subtotal) VALUES (:oid, :pid, :qty, :price, :subtotal)");
        $stmtUpdateStock = $pdo->prepare("UPDATE products SET stock = stock + :delta WHERE id = :id");

        foreach ($data['items'] as $it) {
            $prodId = (int)$it['product_id'];
            $qty = (float)$it['qty'];

            $stmtProduct->execute([':id' => $prodId]);
            $prod = $stmtProduct->fetch(PDO::FETCH_ASSOC);
            if (!$prod) throw new Exception("Product ID {$prodId} not found");
            if ($prod['stock'] < $qty) {
                throw new Exception("Insufficient stock for product {$prod['name']} (id {$prodId})");
            }

            $unitPrice = $it['unit_price'] ?? $prod['price'];
            $subtotal = round($unitPrice * $qty, 2);
            $total += $subtotal;

            $stmtInsertItem->execute([
                'oid' => $orderId,
                ':pid' => $prodId,
                ':qty' => $qty,
                ':price' => $unitPrice,
                ':subtotal' => $subtotal
            ]);

            $stmtUpdateStock->execute([':delta' => -1 * $qty, ':id' => $prodId]);
        }

        $stmtTotal = $pdo->prepare("UPDATE orders SET total = :total WHERE id = :id");
        $stmtTotal->execute([':total' => $total, ':id' => $orderId]);

        $pdo->commit();
        getOrder($pdo, $orderId);

    } catch (Exception $e) {
        $pdo->rollBack();
        jsonResponse(['error' => 'Order creation failed', 'message' => $e->getMessage()], 400);
    }
}

function listOrders($pdo) {
    $stmt = $pdo->query("SELECT o.id, o.customer_id, c.name as customer_name, o.status, o.total, o.created_at FROM orders o LEFT JOIN customers c ON c.id = o.customer_id ORDER BY o.created_at DESC");
    jsonResponse(['orders' => $stmt->fetchAll()]);
}

function getOrder($pdo, $id) {
    $stmt = $pdo->prepare("SELECT o.id, o.customer_id, c.name as customer_name, c.email as customer_email, o.status, o.total, o.created_at FROM orders o LEFT JOIN customers c ON c.id = o.customer_id WHERE o.id = :id");
    $stmt->execute([':id' => $id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$order) jsonResponse(['error' => 'Order not found'], 404);
    
    // Fixed: Removed the '<' before oi.id
    $stmtItems = $pdo->prepare("SELECT oi.id, oi.product_id, p.name as product_name, oi.qty, oi.unit_price, oi.subtotal FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = :oid");
    
    // Fixed: Changed ':id' to ':oid' to match the placeholder in the query
    $stmtItems->execute([':oid' => $id]);
    
    $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
    $order['items'] = $items;
    jsonResponse($order);
}

function updateOrderStatus($pdo, $id) {
    $data = getJsonInput();
    if (empty($data['status'])) jsonResponse(['error' => 'status required'], 400);
    $allowed = ['pending', 'completed', 'cancelled'];
    if (!in_array($data['status'], $allowed)) jsonResponse(['error' => 'Invalid status'], 400);
    $stmt = $pdo->prepare("UPDATE orders SET status = :status WHERE id = :id");
    $stmt->execute([':status' => $data['status'], ':id' => $id]);
    getOrder($pdo, $id);
}

function stockAdjust($pdo) {
    $data = getJsonInput();
    if (empty($data['product_id']) || !isset($data['change_qty'])) 
        jsonResponse(['error' => 'product_id and change_qty required'], 400);
    
    $pid = (int)$data['product_id'];
    $delta = (int)$data['change_qty'];
    $reason = $data['reason'] ?? 'manual adjustment';

    try {
        $pdo->beginTransaction();
        
        $stmtUpdate = $pdo->prepare("UPDATE products SET stock = stock + :delta WHERE id = :id");
        $stmtUpdate->execute([':delta' => $delta, ':id' => $pid]);

        $stmtInsert = $pdo->prepare("INSERT INTO stock_adjustments (product_id, change_qty, reason) VALUES (:pid, :change_qty, :reason)");
        $stmtInsert->execute([':pid' => $pid, ':change_qty' => $delta, ':reason' => $reason]);
        
        $pdo->commit();
        jsonResponse(['message' => 'Stock adjusted']); // Added back the success response

    } catch (Exception $e) {
        $pdo->rollBack();
        jsonResponse(['error' => 'Adjustment failed', 'message' => $e->getMessage()], 400); // Added back the original catch block
    }
}
function lowStockReport($pdo) {
    $threshold = isset($_GET['threshold']) ? (int)$_GET['threshold'] : 5;
    $stmt = $pdo->prepare("SELECT id, sku, name, stock, unit FROM products WHERE stock <= :th ORDER BY stock ASC");
    $stmt->execute([':th' => $threshold]);
    jsonResponse(['threshold' => $threshold, 'low_stock' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
}
?>