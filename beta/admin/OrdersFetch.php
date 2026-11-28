<?php
require_once __DIR__ . '/auth.php';
require_admin_api();

$orders = db_all(
    "SELECT orders.ID, orders.OrderDate, orders.status, orders.totalPrice, clients.first_name, clients.last_name
     FROM orders
     INNER JOIN clients ON orders.ClientID = clients.id
     WHERE orders.status IN ('Pending', 'Processing')
     ORDER BY orders.OrderDate DESC"
);

$itemsByOrder = [];
$ids = array_column($orders, 'ID');
if ($ids) {
    $in = implode(',', array_fill(0, count($ids), '?'));
    $rows = db_all(
        "SELECT order_item.order_ID, order_item.orderItemID, order_item.item_ID, items.name, items.price, items.discount,
                order_item.quantity, order_item.color, order_item.size
         FROM order_item
         INNER JOIN items ON order_item.item_ID = items.id
         WHERE order_item.order_ID IN ($in)",
        $ids
    );
    foreach ($rows as $row) {
        $itemsByOrder[$row['order_ID']][] = [
            'orderItemID' => $row['orderItemID'],
            'itemID' => $row['item_ID'],
            'ItemName' => $row['name'],
            'ItemPrice' => $row['price'],
            'ItemDiscount' => $row['discount'],
            'ItemQuantity' => $row['quantity'],
            'ItemColor' => $row['color'],
            'ItemSize' => $row['size'],
        ];
    }
}

$response = [];
foreach ($orders as $row) {
    $response[] = [
        'OrderID' => $row['ID'],
        'OrderDate' => $row['OrderDate'],
        'status' => $row['status'],
        'totalPrice' => $row['totalPrice'],
        'clientFirstName' => $row['first_name'],
        'clientLastName' => $row['last_name'],
        'items' => $itemsByOrder[$row['ID']] ?? [],
    ];
}
json_response(['response' => $response]);
