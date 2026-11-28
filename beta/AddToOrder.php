<?php
require_once __DIR__ . '/app.php';
require_post_with_csrf();

// The order always belongs to the logged-in client; any clientID sent by the browser is ignored.
$clientID = current_client_id();
if ($clientID === null) {
    json_status(false, ['error' => 'Please log in first'], 401);
}
$itemID = input_int($_POST, 'itemID', 1);
$quantity = input_int($_POST, 'itemQunantity', 1, 99);
$color = input_str($_POST, 'itemColor', 50);
if ($itemID === null || $quantity === null) {
    json_status(false, ['error' => 'Choose a quantity between 1 and 99'], 422);
}
$item = db_one('SELECT id, OutOfStock FROM items WHERE id = ?', [$itemID]);
if (!$item || (int) $item['OutOfStock'] === 1) {
    json_status(false, ['error' => 'This item is not available'], 422);
}
$colors = array_column(db_all('SELECT color FROM itemscolor WHERE itemID = ?', [$itemID]), 'color');
if ($colors && !in_array($color, $colors, true)) {
    json_status(false, ['error' => 'Choose one of the available colours'], 422);
}

$con = db();
$con->begin_transaction();
$order = db_one("SELECT ID FROM orders WHERE ClientID = ? AND status = 'Pending' ORDER BY ID LIMIT 1 FOR UPDATE", [$clientID]);
if ($order) {
    $orderID = (int) $order['ID'];
} else {
    db_query("INSERT INTO orders (OrderDate, status, ClientID, totalPrice) VALUES (NOW(), 'Pending', ?, 0)", [$clientID]);
    $orderID = $con->insert_id;
}
db_query(
    "INSERT INTO order_item (order_ID, item_ID, quantity, color, size) VALUES (?, ?, ?, ?, '')",
    [$orderID, $itemID, $quantity, $color]
);
$con->commit();
json_status(true);
