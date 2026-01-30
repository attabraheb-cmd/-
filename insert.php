<?php
include 'db_connect.php';

if(isset($_POST['submit'])){
    $name = $_POST['item_name'];
    // هنا نضع كود الإدخال البسيط
    $sql = "INSERT INTO table_name (column_name) VALUES ('$name')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('تم الحفظ بنجاح'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>