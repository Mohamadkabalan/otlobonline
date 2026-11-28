<?php
require_once __DIR__ . '/auth.php';
require_admin_api(true);

const MAX_EXTRA_IMAGES = 10;

$name = input_str($_POST, 'name', 255);
$description = input_str($_POST, 'description', 5000);
$price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]);
$discount = input_int($_POST, 'discount', 0, 100) ?? 0;
$outOfStock = input_int($_POST, 'outOfStock', 0, 1) ?? 0;
$newArrival = input_int($_POST, 'NewArrival', 0, 1) ?? 0;
$categoryID = input_int($_POST, 'CategoryID', 1);
$subCategoryID = input_int($_POST, 'SubCategoryID', 0) ?? 0;
$brandID = input_int($_POST, 'brandID', 0) ?? 0;
$dates = [];
foreach (['NewArrivalStopDate', 'discountStopDate'] as $key) {
    $value = input_str($_POST, $key, 10);
    $parsed = DateTime::createFromFormat('!Y-m-d', $value);
    $dates[$key] = $parsed && $parsed->format('Y-m-d') === $value ? $value : date('Y-m-d');
}
if ($name === '' || $price === false || $categoryID === null) {
    json_status(false, ['error' => 'Name, price and category are required'], 422);
}

$mainImage = store_uploaded_image('file', 'items');
if ($mainImage === null) {
    json_status(false, ['error' => 'Please upload a JPEG, PNG, GIF or WebP image up to 5 MB'], 422);
}

$con = db();
$con->begin_transaction();
db_query(
    'INSERT INTO items (name, price, discount, text, OutOfStock, category_ID, subCategory_ID, NewArrival,
                        NewArrivalStopDate, discountStopDate, brandID)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
    [$name, $price, $discount, $description, $outOfStock, $categoryID, $subCategoryID, $newArrival,
     $dates['NewArrivalStopDate'], $dates['discountStopDate'], $brandID]
);
$itemID = $con->insert_id;
db_query('INSERT INTO itemimages (link, itemID, main) VALUES (?, ?, 1)', [$mainImage, $itemID]);

$extra = min(input_int($_POST, 'NumberOfImages', 0) ?? 0, MAX_EXTRA_IMAGES);
for ($i = 1; $i <= $extra; $i++) {
    $path = store_uploaded_image('file' . $i, 'items');
    if ($path !== null) {
        db_query('INSERT INTO itemimages (link, itemID, main) VALUES (?, ?, 0)', [$path, $itemID]);
    }
}

$colors = array_unique(array_filter(array_map('trim', explode(',', input_str($_POST, 'colors', 2000))), 'strlen'));
foreach ($colors as $color) {
    db_query('INSERT INTO itemscolor (color, itemID) VALUES (?, ?)', [mb_substr($color, 0, 50), $itemID]);
}
$con->commit();

json_status(true, ['itemID' => $itemID, 'itemImage' => $mainImage]);
