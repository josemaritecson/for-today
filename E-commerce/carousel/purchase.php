<?php 
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $total_order = $_POST['total_order'];
    $total_price = $_POST['total_price'];

    //check current stock
    $sql_stock = "SELECT stocks FROM product WHERE product_id='$product_id'";
    $result_stock = $conn->query($sql_stock);
    
    if (!$result_stock) {
        echo "<script>alert('Error querying stock'); window.location.href='ecommerce.php';</script>";
        exit;
    }
    
    $row_stock = $result_stock->fetch_assoc();
    
    if (!$row_stock) {
        echo "<script>alert('Product not found!'); window.location.href='ecommerce.php';</script>";
        exit;
    }
    
    $current_stock = $row_stock['stocks'];

    if ($total_order > $current_stock) {
        echo "<script>alert('Order exceeds available stock! Only {$current_stock} left.'); window.location.href='ecommerce.php';</script>";
        exit;
    }
    
    // Deduct stock and update product record (no INSERT into `product` — that caused a column/value mismatch)
    $new_stock = $current_stock - $total_order;
    $sql_update = "UPDATE product SET stocks='$new_stock' WHERE product_id='$product_id'";

    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('Order placed successfully!'); window.location.href='ecommerce.php';</script>";
    } else {
        echo "<script>alert('Error updating stock: " . $conn->error . "'); window.location.href='ecommerce.php';</script>";
    }
    exit;
}
?>
