<?php
require 'connect.php';

$sql = "SELECT * FROM canho";
$result = $db->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php' ?>
    <aside>
    <table>
        <caption>CĂN HỘ</caption>
        <tr>
            <th>ID</th>
            <th>LOẠI CĂN HỘ</th>
            <th>HÌNH ẢNH</th>
            <th>HÌNH ẢNH 1</th>
            <th>HÌNH ẢNH 2</th>
            <th>HÌNH ẢNH 3</th>
            <th>HÌNH ẢNH 4</th>
            <th>TÌNH TRẠNG</th>
            <th>GIÁ</th>
            <th>VỊ TRÍ</th>
            <th>DIỆN TÍCH</th>
            <th>THÚ CƯNG</th>
            <th>KHOẢNG CÁCH</th>
            <th>THỜI GIAN</th>
            <th>MÔ TẢ 1</th>
            <th>MÔ TẢ 2</th>
            <th>MÔ TẢ 3 </th>
            <th>MÔ TẢ 4</th>
            <th>MÔ TẢ 5</th>
            <th>THAO TÁC</th>
        </tr>
        <?php
        while ($rs = $result->fetch()){
        ?>
        <tr>
            <td>#<?php echo $rs['id'] ?></td>
            <td><?php echo $rs['loaicanho'] ?></td>
            <td><img width="110px" height="80px" src="./image/hinhcanho/<?php echo $rs['hinhanh'] ?>"></td>
            <td><img width="110px" height="80px" src="./image/hinhcanho/<?php echo $rs['hinh1'] ?>"></td>
            <td><img width="110px" height="80px" src="./image/hinhcanho/<?php echo $rs['hinh2'] ?>"></td>
            <td><img width="110px" height="80px" src="./image/hinhcanho/<?php echo $rs['hinh3'] ?>"></td>
            <td><img width="110px" height="80px" src="./image/hinhcanho/<?php echo $rs['hinh4'] ?>"></td>
            <td><?php echo $rs['tinhtrang'] ?></td>
            <td><?php echo $rs['gia'] ?><sup style="font-size:10px;">đ</sup></td>
            <td><?php echo $rs['vitri'] ?></td>
            <td><?php echo $rs['dientich'] ?></td>
            <td><?php echo $rs['thucung'] ?></td>
            <td><?php echo $rs['kcach'] ?></td>
            <td><?php echo $rs['thoigian'] ?></td>
            <td><?php echo $rs['mota1'] ?></td>
            <td><?php echo $rs['mota2'] ?></td>
            <td><?php echo $rs['mota3'] ?></td>
            <td><?php echo $rs['mota4'] ?></td>
            <td><?php echo $rs['mota5'] ?></td>
            <td>
                <button style="font-size:10px; padding:5px 10px;"><a style="font-size:13px; color:black; text-decoration:none;" href="suacanho.php?id=<?php echo $rs['id'] ?>">SỬA</a></button>
                <button style="font-size:10px; padding:5px 10px;"><a style="font-size:13px; color:black; text-decoration:none;" onclick="return confirm('Bạn thực sự muốn xóa id #<?php echo $rs['id']?> đúng không ?')" href="xoacanho.php?id=<?php echo $rs['id'] ?>">XÓA</a></button>
            </td>
        </tr>
        <?php } ?>
        <tr>
            <td colspan="20"><a style="text-decoration:none; color:white; background-color:gray; padding:5px;" href="themcanho.php">Thêm căn hộ</a></td>
        </tr>
    </table>
        </aside>
    <?php include 'footer.php' ?>
</body>
</html>