<?php
session_start();

if (!isset($_SESSION['ARRAY_ORDERS'])) {
    $_SESSION['ARRAY_ORDERS'] = [];
}

if (isset($_POST['SHOPPINGCART'])) {

    $productNumber  = $_POST['productNumber'];
    $unitPrice      = $_POST['unitPrice'];
    $quantity       = $_POST['tbQuantity'];
    $pickUpDate     = $_POST['tbPickUpDate'];
    $pickUpTime     = $_POST['tbPickUpTime'];

    // CREATE ORDER ITEM
    $orderItem = [
        'productNumber'  => $productNumber,
        'productName'    => $_SESSION['PRODUCT_NAME'],
        'unitPrice'      => $unitPrice,
        'quantityOrdered'=> $quantity,
        'totalAmount'    => $unitPrice * $quantity,
        'pickUpDate'     => $pickUpDate,
        'pickUpTime'     => $pickUpTime,
        'image'          => $_SESSION['PRODUCT_IMAGE']
    ];

    // ADD TO SESSION ARRAY
    $_SESSION['ARRAY_ORDERS'][] = $orderItem;

    header("Location: ../shoppingCart.php");
    exit();
}
?>
