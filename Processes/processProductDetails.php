<?php
session_start();
include("processConnectDB.php");

if (isset($_POST['VIEWITEM'])) {

    $productNumber = $_POST['productNumber'];  // ต้องตรงกับ name ในฟอร์ม

    $sql = "SELECT * FROM PRODUCT WHERE ProductNumber = $productNumber";
    $resultSet = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($resultSet)) {

        $_SESSION['PRODUCT_NUMBER']      = $row['ProductNumber'];
        $_SESSION['PRODUCT_NAME']        = $row['ProductName'];
        $_SESSION['PRODUCT_DESCRIPTION'] = $row['ProductDescription'];
        $_SESSION['UNIT_PRICE']          = $row['UnitPrice'];
        $_SESSION['PRODUCT_IMAGE']       = $row['ProductImage'];

        header("Location: ../productDetails.php");
        exit();
    }
}
?>
