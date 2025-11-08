<?php
require 'connect.php';
if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    // viết câu truy vấn xóa sản phẩm với id tương ứng
    $sql = "DELETE FROM canho WHERE id=$id";
    // thực thi truy vấn
    $result = $db->exec($sql);
    header('location:qlcanho.php');
}
?>