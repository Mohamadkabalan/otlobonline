<?php
require_once __DIR__ . '/app.php';
require_post_with_csrf();

$clientID = current_client_id();
if ($clientID === null) {
    json_status(false, ['error' => 'Please log in first'], 401);
}
$itemID = input_int($_POST, 'itemID', 1);
$orderID = input_int($_POST, 'orderID', 1);
if ($itemID === null || $orderID === null) {
    json_status(false, ['error' => 'Invalid item'], 422);
}
// Only items in the client's own pending order can be removed.
db_query(
    "DELETE order_item FROM order_item
     INNER JOIN orders ON orders.ID = order_item.order_ID
     WHERE order_item.order_ID = ? AND order_item.item_ID = ? AND orders.ClientID = ? AND orders.status = 'Pending'",
    [$orderID, $itemID, $clientID]
);
json_status(db_affected_rows() > 0);
