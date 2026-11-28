<?php
require_once __DIR__ . '/auth.php';
require_admin_api();
$banners = db_all('SELECT id, Title, Description, Image FROM banners ORDER BY id ASC');
?>
<style>
    td,th{text-align: center;}
</style>
<table class="table no-margin" >
    <tr style="text-align: center;"><th style="width:30%;">Image</th><th>Title</th><th>Description</th><th></th></tr>
    <?php foreach ($banners as $banner) {
        $id = (int) $banner['id'];
        ?>
        <tr><td><img class="slider_img" src="<?= e($banner['Image']) ?>" style="width:100%;max-width:150px;height:100px;"/>
                <div >
                    <label>(1200 x 700)</label>


                    <div class="custom-file">
                        <input class="banner_image" data-id="<?= $id ?>" type="file"  name="file" style="display: block;margin:0 auto;padding-top: 5px;width:96px;">

                        <label class="custom-file-label" id="custom-file-label<?= $id ?>" for="image1">Choose file</label>
                    </div>
                </div>
            </td>
            <td><textarea class="banner_title" data-id="<?= $id ?>" style="width:100%;height:100px;"><?= e($banner['Title']) ?></textarea></td>
            <td>
                <textarea class="banner_description" data-id="<?= $id ?>" style="width:100%;height: 100px;"><?= e($banner['Description']) ?></textarea>
            </td>
            <td><button type="button" class="btn btn-danger btn_delete" data-id="<?= $id ?>">x</button></td>
        </tr>
    <?php } ?>
    <tr><td> <div ><label>(1200 x 700)</label>

                <div class="custom-file">
                    <input id="banner_image_last" class="banner_image_last" type="file"  name="file" style="display: block;margin:0 auto;padding-top: 5px;width:96px;">

                    <label class="custom-file-label" id="custom-file-label" for="image1">Choose file</label>
                </div>
            </div>
        </td>
        <td>     <textarea class="banner_title_last" style="width:100%;height: 100px;"></textarea></td>
        <td>     <textarea class="banner_description_last" style="width:100%;height: 100px;"></textarea></td>
        <td><button type="button" class="btn btn-success" id="btn_add">+</button></td>
    </tr>
    <tr>
        <td>
            <div class="alert alert-danger bannerImageError hidden" role="alert">
                Please Select Slider Image
            </div>
        </td>
        <td>
            <div class="alert alert-danger bannerTitleError hidden" role="alert">
                Please Enter Slider Title
            </div>
        </td>
        <td>
            <div class="alert alert-danger bannerDescError hidden" role="alert">
                Please select Slider Description
            </div>
        </td>
        <td>

        </td>
        <td></td>
    </tr>
</table>