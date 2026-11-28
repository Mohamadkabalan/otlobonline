<?php
// Mini cart shown in the storefront header (loaded by js/function.js).
require_once __DIR__ . '/app.php';

$clientID = current_client_id();
if ($clientID === null) {
    exit;
}
$order = client_pending_order($clientID);
?>
<ul class="header-cart-wrap">
    <li><a class="cart" href="myorders.php">My Order: <?= count($order['lines']) ?> items</a>
        <div class="mini-cart-content">
            <div class="cart-products-list">
                <?php foreach ($order['lines'] as $line) { ?>
                    <div class="sing-cart-pro">
                        <div class="cart-image">
                            <a href="single-product.php?item=<?= (int) $line['id'] ?>"><img src="admin/<?= e($line['link']) ?>" style="width:60px;height: 70px;" alt="<?= e($line['name']) ?>"></a>
                        </div>
                        <div class="cart-product-info">
                            <a href="single-product.php?item=<?= (int) $line['id'] ?>" class="product-name"><?= e($line['name']) ?></a>
                            <div class="cart-price">
                                <span class="quantity"><strong><?= (int) $line['quantity'] ?> x</strong></span>
                                <span class="p-price">$ <?= money($line['unit_price']) ?></span>
                            </div>
                            <a href="#" role="button" data-itemid="<?= (int) $line['id'] ?>" data-orderid="<?= (int) $order['orderID'] ?>" class="remove-pro removeItem" title="Remove <?= e($line['name']) ?>" aria-label="Remove <?= e($line['name']) ?>"><i class="fa fa-times" aria-hidden="true"></i></a>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="cart-price-list">
                <p class="price-amount"><span class="cart-subtotal">Subtotal:</span> <span>$ <?= money($order['subtotal']) ?></span></p>
                <div class="view-cart">
                    <a href="myorders.php">View Order</a>
                </div>
            </div>
        </div>
    </li>
</ul>
