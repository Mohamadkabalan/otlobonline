<?php
// Catalogue search. Public: the storefront search and menu use it, and the
// admin items page uses it to list items of a category.
require_once __DIR__ . '/config.php';

$where = ['itemimages.main = 1'];
$params = [];
foreach (['CategoryID' => 'items.category_ID', 'SubCategoryID' => 'items.subCategory_ID', 'brandID' => 'items.brandID'] as $key => $column) {
    $value = input_int($_GET, $key, 1);
    if ($value !== null) {
        $where[] = "$column = ?";
        $params[] = $value;
    }
}
$key = input_str($_GET, 'key', 100);
if (mb_strlen($key) > 3) {
    $like = '%' . addcslashes(mb_strtolower($key), '%_\\') . '%';
    $where[] = '(LOWER(items.name) LIKE ? OR LOWER(items.text) LIKE ?)';
    array_push($params, $like, $like);
}

$items = db_all(
    'SELECT items.id, items.name, items.price, items.discount, items.text, items.OutOfStock, items.NewArrival,
            items.NewArrivalStopDate, items.discountStopDate, items.brandID,
            itemimages.id AS mainImageID, itemimages.link
     FROM items
     INNER JOIN itemimages ON items.id = itemimages.itemID
     WHERE ' . implode(' AND ', $where) . '
     ORDER BY items.name ASC',
    $params
);

// Load colours and extra images for all matched items in two queries instead of per item.
$colorsByItem = [];
$imagesByItem = [];
$ids = array_column($items, 'id');
if ($ids) {
    $in = implode(',', array_fill(0, count($ids), '?'));
    foreach (db_all("SELECT itemID, color FROM itemscolor WHERE itemID IN ($in)", $ids) as $row) {
        $colorsByItem[$row['itemID']][] = ['color' => $row['color']];
    }
    foreach (db_all("SELECT id, itemID, link FROM itemimages WHERE main = 0 AND itemID IN ($in)", $ids) as $row) {
        $imagesByItem[$row['itemID']][] = ['imageID' => $row['id'], 'image' => $row['link']];
    }
}
$generalColors = array_map(
    static fn($r) => ['generalColorID' => $r['id'], 'generalColor' => $r['color']],
    db_all('SELECT id, color FROM colors ORDER BY color ASC')
);
$generalBrands = array_map(
    static fn($r) => ['generalBrandID' => $r['id'], 'generalBrand' => $r['brand']],
    db_all('SELECT id, brand FROM brands ORDER BY brand ASC')
);

$response = [];
foreach ($items as $row) {
    $response[] = [
        'itemID' => $row['id'],
        'ItemName' => $row['name'],
        'originItemPrice' => $row['price'],
        'NewItemPrice' => discounted_price((float) $row['price'], (int) $row['discount'], $row['discountStopDate']),
        'ItemDiscount' => $row['discount'],
        'ItemDesc' => $row['text'],
        'OutOfStock' => $row['OutOfStock'],
        'ItemImage' => $row['link'],
        'NewArrival' => $row['NewArrival'],
        'NewArrivalStopDate' => $row['NewArrivalStopDate'],
        'discountStopDate' => $row['discountStopDate'],
        'mainImageID' => $row['mainImageID'],
        'brandID' => $row['brandID'],
        'itemColors' => $colorsByItem[$row['id']] ?? [],
        'images' => $imagesByItem[$row['id']] ?? [],
        'generalColors' => $generalColors,
        'generalBrands' => $generalBrands,
    ];
}
json_response(['response' => $response]);
