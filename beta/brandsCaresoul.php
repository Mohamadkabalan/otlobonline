<div class="brands-area brand-dis1">
    <div class="container">
        <!--barand-heading-->
        <div class="brand-heading text-center">
            <h2>Our brands</h2>
        </div>
        <!--brand-heading-end-->
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="brands-carousel">
<?php foreach (db_all('SELECT id, brand, image FROM brands ORDER BY brand ASC') as $brand) { ?>
    <!--start-single-brand-->
    <div class="single-brand">
        <a href="#" class="getBrandItems" data-brandid="<?= (int) $brand['id'] ?>"><img src="admin/<?= e($brand['image']) ?>" alt="<?= e($brand['brand']) ?>"></a>
    </div>
    <!--end-single-brand-->
<?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

