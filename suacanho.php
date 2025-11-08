<?php
if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $id = $_GET['id'];

    require 'connect.php';

    $sql = "SELECT * FROM canho where id = '".$id."'";

    $result = $db -> query($sql);

    if($result->rowCount() > 0){
        $row = $result->fetch(PDO::FETCH_ASSOC);
    } else {
        echo "Không tìm thấy sản phẩm!";
        exit();
    }
}
if(isset($_POST['capnhat'])){
    $loaicanho = $_POST['loaicanho'];
    $gia = $_POST['gia'];
    $vitri = $_POST['vitri'];
    $tinhtrang = $_POST['tinhtrang'];
    $dientich = $_POST['dientich'];
    $mota1 = $_POST['mota1'];
    $mota2 = $_POST['mota2'];
    $mota3 = $_POST['mota3'];
    $mota4 = $_POST['mota4'];
    $mota5 = $_POST['mota5'];
    $thucung = $_POST['thucung'];
    $kcach = $_POST['kcach'];
    $thoigian = $_POST['thoigian'];
    $hinhanh = $row['hinhanh'];
    if(isset($_FILES['hinhanh']['name']) && !empty($_FILES['hinhanh']['name'])) {
        $hinhanh = $_FILES['hinhanh']['name'];
        $uploaddir = './image/hinhcanho/';
        move_uploaded_file($_FILES['hinhanh']['tmp_name'], $uploaddir .$hinhanh);
    }
    $hinh1 = $row['hinh1'];
    if(isset($_FILES['hinh1']['name']) && !empty($_FILES['hinh1']['name'])) {
        $hinh1 = $_FILES['hinh1']['name'];
        $uploaddir = './image/hinhcanho/';
        move_uploaded_file($_FILES['hinh1']['tmp_name'], $uploaddir .$hinh1);
    }
    $hinh2 = $row['hinh2'];
    if(isset($_FILES['hinh2']['name']) && !empty($_FILES['hinh2']['name'])) {
        $hinh2 = $_FILES['hinh2']['name'];
        $uploaddir = './image/hinhcanho/';
        move_uploaded_file($_FILES['hinh2']['tmp_name'], $uploaddir .$hinh2);
    }
    $hinh3 = $row['hinh3'];
    if(isset($_FILES['hinh3']['name']) && !empty($_FILES['hinh3']['name'])) {
        $hinh3 = $_FILES['hinh3']['name'];
        $uploaddir = './image/hinhcanho/';
        move_uploaded_file($_FILES['hinh3']['tmp_name'], $uploaddir .$hinh3);
    }
    $hinh4 = $row['hinh4'];
    if(isset($_FILES['hinh4']['name']) && !empty($_FILES['hinh4']['name'])) {
        $hinh4 = $_FILES['hinh4']['name'];
        $uploaddir = './image/hinhcanho/';
        move_uploaded_file($_FILES['hinh4']['tmp_name'], $uploaddir .$hinh4);
    }
require 'connect.php';
$sql = "UPDATE canho SET loaicanho ='".$loaicanho."',tinhtrang='".$tinhtrang."',gia='".$gia."', vitri = '".$vitri."', dientich = '".$dientich."', mota1 = '".$mota1."', mota2 = '".$mota2."', mota3 = '".$mota3."', mota4 = '".$mota4."', mota5 = '".$mota5."', thucung = '".$thucung."', kcach = '".$kcach."', thoigian = '".$thoigian."', hinhanh='".$hinhanh."', hinh1='".$hinh1."', hinh2='".$hinh2."', hinh3='".$hinh3."', hinh4='".$hinh4."' WHERE id = '".$id."'";
$result = $db -> query($sql); 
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
        <h2>CẬP NHẬT</h2>
        <div>
        <label>ID</label><br>
        <input type="text" readonly name="id" value="#<?php echo $row['id'] ?>">
        </div>
        <div>
        <label>Loại căn hộ</label><br>
        <input type="text" name="loaicanho" value="<?php echo $row['loaicanho'] ?>">
        </div>
        <div>
        <label>Tình trạng</label><br>
        <input type="text" name="tinhtrang" value="<?php echo $row['tinhtrang'] ?>">
        </div>
        <div>
        <label>Giá</label><br>
        <input type="text" name="gia" value="<?php echo $row['gia'] ?>">
        </div>
        <div>
        <label>Vị trí</label><br>
        <input type="text" name="vitri" value="<?php echo $row['vitri'] ?>">
        </div>
        <div>
        <label>Diện tích</label><br>
        <input type="text" name="dientich" value="<?php echo $row['dientich'] ?>">
        </div>
        <div>
        <label>Mô tả 1</label><br>
        <input type="text" name="mota1" value="<?php echo $row['mota1'] ?>">
        </div>
        <div>
        <label>Mô tả 2</label><br>
        <input type="text" name="mota2" value="<?php echo $row['mota2'] ?>">
        </div>
        <div>
        <label>Mô tả 3</label><br>
        <input type="text" name="mota3" value="<?php echo $row['mota3'] ?>">
        </div>
        <div>
        <label>Mô tả 4</label><br>
        <input type="text" name="mota4" value="<?php echo $row['mota4'] ?>">
        </div>
        <div>
        <label>Mô tả 5</label><br>
        <input type="text" name="mota5" value="<?php echo $row['mota5'] ?>">
        </div>
        <div>
        <label>Thú cưng</label><br>
        <input type="text" name="thucung" value="<?php echo $row['thucung'] ?>">
        </div>
        <div>
        <label>mets Rồng, Biển, Hàn, Suối</label><br>
        <input type="text" name="kcach" value="<?php echo $row['kcach'] ?>">
        </div>
        <div>
        <label>time Rồng, Biển, Hàn, Suối</label><br>
        <input type="text" name="thoigian" value="<?php echo $row['thoigian'] ?>">
        </div>
        <div>
        <label>Hình ảnh</label><br>
        <input type="file" name="hinhanh">
        <img width="50" style="margin-top:-50px" src="./image/hinhcanho/<?php echo $row['hinhanh'] ?>">
        </div>
        <div>
        <label>Hình 1</label><br>
        <input type="file" name="hinh1">
        <img width="50" style="margin-top:-50px" src="./image/hinhcanho/<?php echo $row['hinh1'] ?>">
        </div>
        <div>
        <label>Hình 2</label><br>
        <input type="file" name="hinh2">
        <img width="50" style="margin-top:-50px" src="./image/hinhcanho/<?php echo $row['hinh2'] ?>">
        </div>
        <div>
        <label>Hình 3</label><br>
        <input type="file" name="hinh3">
        <img width="50" style="margin-top:-50px" src="./image/hinhcanho/<?php echo $row['hinh3'] ?>">
        </div>
        <div>
        <label>Hình 4</label><br>
        <input type="file" name="hinh4">
        <img width="50" style="margin-top:-50px" src="./image/hinhcanho/<?php echo $row['hinh4'] ?>">
        </div><br>
        <div>
        <button type="submit" name="capnhat">Cập nhật</button> <button><a href="qlcanho.php">Hủy</a></button>
        </div>
    </form>
</body>
</html>