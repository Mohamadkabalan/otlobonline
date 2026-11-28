<?php $banners = db_all('SELECT id, Title, Description, Image FROM banners ORDER BY id DESC'); ?>
<div id="myCarousel" class="carousel slide sliderDiv" data-ride="carousel">
    <!-- Indicators -->
    <ol class="carousel-indicators">
        <?php foreach (array_keys($banners) as $i) { ?>
        <li data-target="#myCarousel" data-slide-to="<?= $i ?>"<?= $i === 0 ? ' class="active"' : '' ?>></li>
        <?php } ?>
    </ol>

    <!-- Wrapper for slides -->
    <div class="carousel-inner">
        <?php foreach ($banners as $i => $banner) { ?>
            <div class="item<?= $i === 0 ? ' active' : '' ?>">
                <img src="admin/<?= e($banner['Image']) ?>" alt="<?= e($banner['Title']) ?>">
                <div class="carousel-caption">
                    <h1><?= e($banner['Title']) ?></h1>
                    <h3><?= e($banner['Description']) ?></h3>
                </div>
            </div>
        <?php } ?>



    </div>

    <!-- Left and right controls -->
    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
        <span class="glyphicon glyphicon-chevron-left"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel" data-slide="next">
        <span class="glyphicon glyphicon-chevron-right"></span>
        <span class="sr-only">Next</span>
    </a>
</div>