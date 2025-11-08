<?php
require 'connect.php';

if(isset($_POST['them'])){
    $loai = $_POST['loaicanho'];
    $tinhtrang = $_POST['tinhtrang'];
    $gia = $_POST['gia'];
    $vitri = $_POST['vitri'];
    $dientich = $_POST['dientich'];
    $mota1 = $_POST['mota1'];
    $mota2 = $_POST['mota2'];
    $mota3 = $_POST['mota3'];
    $mota4 = $_POST['mota4'];
    $mota5 = $_POST['mota5'];
    $thucung = $_POST['thucung'];
    $kcach = $_POST['kcach'];
    $thoigian = $_POST['thoigian'];
    $hinhanh = $_FILES['hinhanh']['name'];
    $uploaddir = './image/hinhcanho/';
    move_uploaded_file($_FILES['hinhanh']['tmp_name'], $uploaddir .$hinhanh);
    $hinh1 = $_FILES['hinh1']['name'];
    $uploaddir = './image/hinhcanho/';
    move_uploaded_file($_FILES['hinh1']['tmp_name'], $uploaddir .$hinh1);
    $hinh2 = $_FILES['hinh2']['name'];
    $uploaddir = './image/hinhcanho/';
    move_uploaded_file($_FILES['hinh2']['tmp_name'], $uploaddir .$hinh2);
    $hinh3 = $_FILES['hinh3']['name'];
    $uploaddir = './image/hinhcanho/';
    move_uploaded_file($_FILES['hinh3']['tmp_name'], $uploaddir .$hinh3);
    $hinh4 = $_FILES['hinh3']['name'];
    $uploaddir = './image/hinhcanho/';
    move_uploaded_file($_FILES['hinh4']['tmp_name'], $uploaddir .$hinh4);

$sql = "INSERT INTO `canho` (`loaicanho`,`tinhtrang`,`gia`,`vitri`,`hinhanh`, `hinh1`,`hinh2`,`hinh3`,`hinh4`, `dientich`, `mota1`,`mota2`,`mota3`,`mota4`,`mota5`, `thucung` ,`kcach`, `thoigian`) VALUES('".$loai."','".$tinhtrang."','".$gia."','".$vitri."','".$hinhanh."','".$hinh1."','".$hinh2."','".$hinh3."','".$hinh4."','".$dientich."','".$mota1."','".$mota2."','".$mota3."','".$mota4."','".$mota5."','".$thucung."','".$kcach."','".$thoigian."')";
$result = $db->query($sql);
header('location:qlcanho.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <h2>THÊM CĂN HỘ</h2>
        <div>
        <label>Loại căn hộ</label><br>
        <input type="text" name="loaicanho">
        </div>
        <div>
        <label>Tình trạng</label><br>
        <input type="text" name="tinhtrang" >
        </div>
        <div>
        <label>Giá</label><br>
        <input type="text" name="gia">
        </div>
        <div>
        <label>Vị trí</label><br>
        <input type="text" name="vitri" >
        </div>
        <div>
        <label>Diện tích</label><br>
        <input type="text" name="dientich" >
        </div>
        <div>
        <label>Mô tả 1</label><br>
        <input type="text" name="mota1" >
        </div>
        <div>
        <label>Mô tả 2</label><br>
        <input type="text" name="mota2" >
        </div>
        <div>
        <label>Mô tả 3</label><br>
        <input type="text" name="mota3" >
        </div>
        <div>
        <label>Mô tả 4</label><br>
        <input type="text" name="mota4" >
        </div>
        <div>
        <label>Mô tả 5</label><br>
        <input type="text" name="mota5" >
        </div>
        <div style="margin-top:0.5%; margin-bottom:0.5%;">
        <label>Thú cưng</label><br>
        <label style="font-size:14.5px; ">Không cho phép</label><input style="vertical-align: middle; margin:0px 15px 0px 2px;" type="radio" name="thucung" value="Không cho phép" >
        <label style="font-size:14.5px;">Được phép</label><input style="vertical-align: middle; margin:0px 1px 0px 2px;" type="radio" name="thucung" value="Cho phép" >
        </div>
        <div>
        <label>meters Rồng, Khê, Hàn, Đồng</label><br>
        <input type="text" name="kcach" >
        </div>
        <div>
        <label>time Rồng, Khê, Hàn, Đồng</label><br>
        <input type="text" name="thoigian" >
        </div>
        <div>
        <label>Hình ảnh</label><br>
        <input type="file" name="hinhanh" >
        </div>
        <div>
        <label>Hình 1</label><br>
        <input type="file" name="hinh1" >
        </div>
        <div>
        <label>Hình 2</label><br>
        <input type="file" name="hinh2" >
        </div>
        <div>
        <label>Hình 3</label><br>
        <input type="file" name="hinh3" >
        </div>
        <div>
        <label>Hình 4</label><br>
        <input type="file" name="hinh4" >
        </div>
        <div><br>
        <button type="submit" name="them">Thêm căn hộ</button> <button><a href="qlcanho.php">Hủy</a></button>
        </div>
    </form>
</body>
</html>