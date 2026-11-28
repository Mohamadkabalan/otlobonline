$(document).ready(function () {

    $(document).on('change', '#category', function () {
        var catID = $(this).val();
        fetch_data(catID,0);
    });




    function fetch_data(catID,subID,brandID,key){

        $('#searchData').empty();
        $.ajax({
            url: "admin/ItemsFetch.php",
            dataType: "json",
            data:{CategoryID:catID,SubCategoryID:subID,brandID:brandID,key:key},
            method: "GET",
            success: function (data) {

                var values = data.response;
                $(".sliderDiv").addClass("hidden");
                for (i = 0; i < values.length; i++) {
                    var ItemID =escapeHtml(values[i]['itemID']);
                    var ItemName =escapeHtml(values[i]['ItemName']);

                    var originItemPrice=escapeHtml(values[i]['originItemPrice']);
                    var newItemPrice=escapeHtml(values[i]['NewItemPrice']);
                    var ItemDiscount =escapeHtml(values[i]['ItemDiscount']);
                    var ItemDesc =escapeHtml(values[i]['ItemDesc']);
                    var OutOfStock=escapeHtml(values[i]['OutOfStock']);
                    var ItemImage =escapeHtml(values[i]['ItemImage']);
                    var colorsArray =values[i]['itemColors'];
                    var ItemColors='';
                    for (j = 0; j < colorsArray.length; j++){
                         ItemColors += escapeHtml(colorsArray[j]["color"]);
                         if(j!= colorsArray.length - 1){
                             ItemColors +=',';
                         }
                    }
                        if(OutOfStock==0){

    if(ItemDiscount > 0){

        var priceEelement='<span class="normal-price"><del>$ '+originItemPrice+'</del></span>'+
            '<br>'+
            '<span class="normal-price">$ '+newItemPrice+'</span>';
    }else{

        var priceEelement='<span class="normal-price">$ '+originItemPrice+'</span>';

    }

                    $('#searchData').append('<!-- Start-single-product -->'
                        +'<div class="col-lg-3">'
                        +'<div class="single-product">'

                        +'<div class="product-img-wrap">'
                        +'<a class="product-img" href="#"> <img src="admin/'+ItemImage+'" alt="product-image" /></a>'
                        +'<div class="add-to-link">'
                        +'<a class="quickView" data-colors="'+ItemColors+'" data-toggle="modal" data-target="#productModal" href="#" data-itemid="'+ItemID+'" data-itemname="'+ItemName+'" data-originitemprice="'+originItemPrice+'" data-newitemprice="'+newItemPrice+'" data-itemdiscount="'+ItemDiscount+'" data-itemdesc="'+ItemDesc+'" data-itemimage="'+ItemImage+'" data-discountstopdate="">'
                        +'<div><i class="fa fa-eye"></i><span>view</span></div>'
                        +'</a>'

                        +'</div>'

                        +'</div>'
                        +'<div class="product-info text-center"\'>'
                        +'<div class="product-content">'
                        +'<a href="#"><h3 class="pro-name">'+ItemName+'</h3></a>'
                        +'<div class="pro-rating">'
                        +'<ul>'
                        +'<li><i class="fa fa-star"></i></li>'
                        +'<li><i class="fa fa-star"></i></li>'
                        +'<li><i class="fa fa-star"></i></li>'
                        +'<li class="r-grey"><i class="fa fa-star"></i></li>'
                        +'<li class="r-grey"><i class="fa fa-star-half-o"></i></li>'
                        +'</ul>'
                        +'</div>'
                        +'<div class="pro-price">'
                        +'<span class="price-text">Price:</span>'
                        +priceEelement
                        +'</div>'
                        +'</div>'
                        +'</div>'
                        +'</div>'
                        +'</div>'
                        +'<!-- End-single-product -->');
}
                }
            }
        });
    }



    $(document).on('submit', '#formHeader', function (e) {
        e.preventDefault();
        var categoryID=$('#category').val();
        var key=$('#text-search').val();
        fetch_data(categoryID,0,0,key);
    });

    $(document).on('click', '.getItems', function (e) {
        var categoryID=$(this).data("catid");
        var subCategoryID=$(this).data("subcatid");
        fetch_data(categoryID,subCategoryID,0,0);
    });
    $(document).on('click', '.getBrandItems', function (e) {
        e.preventDefault();
        fetch_data(0, 0, $(this).data("brandid"), 0);
        $('html, body').animate({scrollTop: $('#searchData').offset().top - 100}, 300);
    });
    fetchMyOrder();
    $(document).on('click', '.removeItem', function (e) {
     e.preventDefault();
     if(confirm("Are You Sure You Want To remove This Item ?")) {
         var itemID = $(this).data("itemid");
         var orderID = $(this).data("orderid");
         $.ajax({
             url: "deleteItemFromOrder.php",
             method: "POST",
             data: {itemID: itemID, orderID: orderID},
             success: function (data) {
fetchMyOrder();
             }
         });
     }
    });
    function fetchMyOrder(){
        $.ajax({
            url: "fetchMyOrder.php",
            method: "POST",
            success: function (data) {
                $(".headerOrderDiv").html(data);
            }
        });
    }
    $(document).on('click', '.quickView', function () {
        // .data() returns decoded text, so escape again before building HTML.
        var itemid=escapeHtml($(this).data("itemid"));
        var itemname=escapeHtml($(this).data("itemname"));
        var originitemprice=escapeHtml($(this).data("originitemprice"));
        var newitemprice=escapeHtml($(this).data("newitemprice"));
        var itemdiscount=$(this).data("itemdiscount");
        var itemdesc=escapeHtml($(this).data("itemdesc"));
        var itemimage=escapeHtml($(this).data("itemimage"));
        var itemsColors=String($(this).data("colors"));
        var colorsArray=itemsColors.split(",");
        var arrayLength = colorsArray.length;

        $('.ItemModelData').empty();
        var colorsul= '';
        if(itemdiscount > 0){

            var priceEelement='<span class="normal-price"><del>$ '+originitemprice+'</del></span>'+
                '<br>'+
                '<span class="normal-price">$ '+newitemprice+'</span>';
        }else{

            var priceEelement='<span class="normal-price">$ '+originitemprice+'</span>';

        }
        for (var i = 0; i < arrayLength; i++) {
            var color=escapeHtml(colorsArray[i]);
            var ActiveStatus='';
            if(i==0){ActiveStatus='active-skill'; $("#selectedItemColor").val(colorsArray[i]);}
            colorsul+='<li data-color="'+color+'" class="skill-'+color+' '+ActiveStatus+' skillColor"><a href="#"></a></li>';
        }
                        $('.ItemModelData').html('<div class="modal-product">'+
                            '<div class="product-images">'+
        '<div class="main-image images">'+
        '<img alt="" src="admin/'+itemimage+'">'+
        '</div>'+
        '</div>'+
        '<div class="product-info">'+
        '<h1>'+itemname+'</h1>'+
        '<div class="price-box-3">'+

        '<div class="s-price-box">'+
                            priceEelement+
        '</div>'+

        '</div>'+
                            '<div class="color-instock">'+
                            '<div class="skill-colors">'+
                            '<span class="color-cho">Color</span>'+
                            '<ul class="skill-ulli">'+
                            colorsul+
                            '</ul>'+
                            '</div>'+
                            '</div>'+

        '<div class="quick-add-to-cart">'+
        '<form method="post" id="FormModal" class="cart">'+
        '<div class="numbers-row">'+
        '<input type="hidden"  id="ItemID" value="'+itemid+'">'+
        '<input type="number" min="1" max="99" id="ItemQunantity" required>'+
        '</div>'+
        '<button class="single_add_to_cart_button" type="submit">Add to order</button>'+
        '</form>'+
        '</div>'+
                            '<a href="single-product.php?item='+itemid+'" class="see-all">See all features</a>'+
        '<div class="quick-desc">'+ itemdesc+ '</div>'+
        '<div class="social-sharing">'+
        '<div class="widget widget_socialsharing_widget">'+
        '</div>'+
        '</div>'+
        '</div>'+
        '</div>');

    });

    $(document).on('submit', '#FormModal', function (e) {
        e.preventDefault();
    var ItemID=$("#ItemID").val();
    var clientID=$("#clientID").val();
    var itemColor=$("#selectedItemColor").val();
    var itemQunantity=$("#ItemQunantity").val();
        if(clientID > 0){
            addToOrder(ItemID,clientID,itemQunantity,itemColor);

        }else{
            alert("Please Login To Your Account First");
        }
    });
    function addToOrder(ItemID,clientID,itemQunantity,itemColor){
        $.ajax({
            url: "AddToOrder.php",
            method: "POST",
            dataType: "json",
            data: {
                itemColor:itemColor,
                itemQunantity:itemQunantity,
                clientID: clientID,
                itemID: ItemID
            },

            error: function (xhr) {
                        var message = xhr.responseJSON && xhr.responseJSON.response && xhr.responseJSON.response.error;
                        alert(message || "The item could not be added to your order.");
                    },
                    success: function (data) {

                var value = data.response["status"];
                if(value == true){
                    alert("Item Added To Order , We will contact you soon");
                    $('.modal').modal('toggle');
                }else{
                    alert(data.response.error || "The item could not be added to your order.");
                }
            }
        });
    }
    $(document).on("click",".skillColor",function(e) {
        $("#selectedItemColor").val($(this).data("color"));
        $(".skill-ulli li").removeClass("active-skill");
        $(this).addClass("active-skill");
    });
/*    $(document).on("click",".AddToOrder",function(e) {
       var clientID=$("#clientID").val();
       var itemID=$(this).data("itemid");
       if(clientID > 0){

           $.ajax({
               url: "AddToOrder.php",
               method: "POST",
               dataType: "json",
               data: {
                   clientID: clientID,
                   itemID: itemID
               },

               success: function (data) {
                   var value = data.response["status"];
                   if(value == true){

                   }else{

                   }
               }
           });
       }else{
           alert("Please Login To Your Account First");
       }
    });*/



    function start_loader(){

        $.loadingBlockShow({
            imgPath: 'assets/img/default.svg',
            text: 'Loading ...',
            style: {
                position: 'fixed',
                width: '100%',
                height: '100%',
                background: 'rgba(0, 0, 0, .8)',
                left: 0,
                top: 0,
                zIndex: 10000
            }
        });



    }
    function stop_loader(){
        $.loadingBlockHide();
    }


});

