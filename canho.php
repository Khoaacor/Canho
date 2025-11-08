<?php 
require 'connect.php';
if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    // Lấy ID sản phẩm từ URL
    $id = $_GET['id'];
    
    // Truy vấn để lấy thông tin chi tiết của sản phẩm
    $sql = "SELECT * FROM canho WHERE id = $id";
    $result = $db->query($sql);
    $canho = $result->fetch();
    if($result->rowCount() > 0) {
?>
<?php 
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Căn Hộ</title>
</head>
<body>
    <div class="pictures">
        <div class="image" style="margin-left:14%;">
            <img class="anh1" src="./image/hinhcanho/<?php echo $canho['hinhanh'] ?>" alt="">
        </div>
        <div class="anhphus">
        <div class="image">
            <img class="anhphu" style="margin-bottom:10px;" src="./image/hinhcanho/<?php echo $canho['hinh1'] ?>" alt="">
        </div>
        <div class="image">
            <img class="anhphu" style="margin-left:10px;" src="./image/hinhcanho/<?php echo $canho['hinh2'] ?>" alt="">
        </div><br>
        <div class="image">
            <img class="anhphu" src="./image/hinhcanho/<?php echo $canho['hinh3'] ?>" alt="">
        </div>
        <div class="image">
            <img class="anhphu" style="margin-left:10px;" src="./image/hinhcanho/<?php echo $canho['hinh4'] ?>" alt="">
        </div>
        </div>
    </div>
    <div class="slideanh">
        <div class="slideanhnho">
            <img style="  border-radius: 10px;" src="./image/hinhcanho/<?php echo  $canho['hinhanh']?>">
        </div>
        <div class="control prev"><i class='bx bxs-left-arrow' style='color:#ffffff; font-size:40px;' ></i></div>
        <div class="control next"><i class='bx bxs-right-arrow'style='color:#ffffff; font-size:40px;' ></i></div>
        <div class="control close"><i class='bx bx-x'             style='color:#ffffff; font-size:40px;'></i></div>
    </div>
    <main>
        <form method="post" enctype="multipart/form-data">
    <div class="find">
        <h2>CÔNG CỤ TÌM KIẾM</h2><br>
        <input placeholder=" Nhập thông tin bạn cần tìm">
        <select>
            <option  disabled selected hidden>Loại phòng</option>
            <option>1 phòng ngủ</option>
            <option>2 phòng ngủ</option>
            <option>Studio</option>
        </select><br>
        <select>
        <option disabled selected hidden>Giá</option>
            <option>5→8 triệu/tháng</option>
            <option>8→13 triệu/tháng</option>
            <option>13→18 triệu/tháng</option>
            <option>18→20 triệu/tháng</option>
            <option>20→25 triệu/tháng</option>
            <option>25→30 triệu/tháng</option>
        </select>
        <select>
            <option disabled selected hidden>Quận/huyện</option>
            <option>Quận Liên Chiểu</option>
            <option>Quận Hải Châu</option>
            <option>Quận Ngũ Hành Sơn</option>
            <option>Quận Sơn Trà</option>
            <option>Quận Cẩm Lệ</option>
            <option>Quận Thanh Khê</option>
            <option>Huyện Hòa Vang</option>
            <option>Huyện Hoàng Sa</option>
        </select>
        <select>
            <option selected disabled hidden>Nuôi thú cưng</option>
            <option>Cho phép</option>
            <option>Không cho phép</option>
        </select><br>
        <button><i style="vertical-align: middle; margin-top:-5px;font-size:24px;" class='bx bx-search-alt' undefined ></i>Tìm kiếm nhanh</button>
    </div>
        </form>
    <div class="info">
        <div class="infos">
        <h2>Cho thuê căn hộ | <?php echo $canho['loaicanho'] ?> | <?php echo $canho['vitri'] ?></h2><br>
        <h3 style="margin-bottom:2%; margin-left:13px;font-family: 'Open Sans', Arial, Helvetica, sans-serif; font-weight:500;font-size:17px;"><i style="vertical-align: middle; margin-top:-3px; margin-left:5px;" class='bx bxs-layer' ></i> Tình trạng: <o style=" margin-left:1%;padding:7px; font-size:17px; border:1px solid <?php if($canho['tinhtrang'] ==='Đã thuê'){echo "brown";}else{echo "green";}?>;
         color:<?php if($canho['tinhtrang'] ==='Đã thuê'){echo "brown";}else{echo "green";}?>;font-family: 'Open Sans', Arial, Helvetica, sans-serif; font-weight:500;"><?php echo $canho['tinhtrang'] ?></o></h3>
        <?php if ($canho['gia'] === 'Liên hệ'): ?>
            <i style=" margin-left:20px; margin-top:-5px;vertical-align: middle; font-size:16px; margin-right:1%;" class='bx bxs-user'></i>Giá: <h3 style=" font-family: 'Open Sans', Arial, Helvetica, sans-serif; font-weight:500;font-size:17px; display:inline; text-decoration:none; color:black;margin-bottom:1%;margin-top:2%;"><?php echo $canho['gia'] ?></h3>
    <?php else: ?>
        <i style=" margin-left:18px;vertical-align: middle;margin-top:-3px; margin-right:1%;" class='bx bx-money'></i>Giá: <h3 style=" display:inline; color:red;width:50%; font-size:17px;font-family: 'Open Sans', Arial, Helvetica, sans-serif; font-weight:500; margin-top:2%;"> <?php echo $canho['gia']?> triệu/tháng</h3>
    <?php endif; ?>
    <h3 style="width:51%; float:right;font-size:17px;  text-align:left; margin-right:4%;font-family: 'Open Sans', Arial, Helvetica, sans-serif; font-weight:500;"><i style="vertical-align: middle; margin-top:-5px; margin-right:1%;" class='bx bxs-map' ></i> Vị trí:  <b style="font-size:17px;"><?php echo $canho['vitri'] ?></b></h3>
    <h3 style="width:40%; font-weight:500; margin-left:14px; margin-top:%; font-size:17px; font-family: 'Open Sans', Arial, Helvetica, sans-serif;"><i style="margin-top:-3px;margin-left:4.5px; vertical-align: middle;" class='bx bxs-area' ></i> Diện tích: <b style="font-size:17px; font-family: 'Open Sans', Arial, Helvetica, sans-serif;"><?php echo $canho['dientich'] ?>m<sup style="font-size:16px; font-family: 'Open Sans', Arial, Helvetica, sans-serif;">2</sup></b></h3>
    <h3 style="width:51%; float:right; text-align:left; margin-top:-3%;margin-right:4%;font-family: 'Open Sans', Arial, Helvetica, sans-serif; font-weight:500; font-size:17px;"><i style="margin-right:9px;vertical-align: middle; margin-top:-5px;" class='bx bxl-baidu'></i>Thú cưng: <b style="font-size:17px;"><?php echo $canho['thucung'] ?></b></h3>
        </div>
        <h3 style="font-family: 'Open Sans', Arial, Helvetica, sans-serif; font-weight:400; margin-top:20px; font-size:13px; line-height:22px; margin:20px 15px 0 15px;">Căn hộ <?php echo $canho['loaicanho'] ?> này đều được thiết kế để tối ưu hóa không gian và tiện nghi, với các cửa sổ lớn mang lại ánh sáng tự nhiên và không gian mở rộng. Các tiện ích hiện đại và thiết kế thông minh giúp tạo ra một môi trường sống thoải mái và tiện lợi cho cư dân.</h3>
        <h3 style="margin-left:13px; font-size:20px; margin-top:20px;">Thông tin chi tiết về căn hộ <?php echo $canho['loaicanho'] ?> ở <?php echo $canho['vitri'] ?> #<?php echo $canho['id']?>:</h3>
        <div class="motas">
            <ul>
            <li><?php echo $canho['mota1'] ?></li>
            <li><?php echo $canho['mota2'] ?></li>
            <li><?php echo $canho['mota3'] ?></li>
            <li><?php echo $canho['mota4'] ?></li>
            <li><?php echo $canho['mota5'] ?></li>
            </ul>
        </div>
        <?php
        // met
        $kcach = $canho['kcach'];
        $dot_position1 = strpos($kcach, ' '); // Tìm vị trí của dấu chấm thứ nhất
        $dot_position2 = strpos($kcach, ' ', $dot_position1 + 1); // Tìm vị trí của dấu chấm thứ hai
        $dot_position3 = strpos($kcach, ' ', $dot_position2 + 1); // Tìm vị trí của dấu chấm thứ ba
        
        $c1 = substr($kcach, 0, $dot_position1 !== false ? $dot_position1 + 1 : 2); // Lấy đến vị trí của dấu chấm thứ nhất hoặc đến vị trí 2 nếu không có dấu chấm
        $c2 = substr($kcach, $dot_position1 + 1, $dot_position2 !== false ? $dot_position2 - $dot_position1 - 1 : 2); // Lấy ký tự từ sau dấu chấm thứ nhất đến trước dấu chấm thứ hai hoặc đến vị trí 2 nếu không có dấu chấm thứ hai
        $c3 = substr($kcach, $dot_position2 + 1, $dot_position3 !== false ? $dot_position3 - $dot_position2 - 1 : 2); // Lấy ký tự từ sau dấu chấm thứ hai đến trước dấu chấm thứ ba hoặc đến vị trí 2 nếu không có dấu chấm thứ ba
        $c4 = substr($kcach, $dot_position3 + 1, 3); // Lấy hai ký tự cuối cùng
        
        // Xử lý chuỗi 'thoigian'
        $thoigian = $canho['thoigian'];
        $t1 = substr($thoigian, 0, 2);
        $t2 = substr($thoigian, 3, 2);
        $t3 = substr($thoigian, 6, 2);
        $t4 = substr($thoigian, 9, 2);
         ?>
        <h3 style="margin-left:13px; font-size:20px; margin-top:20px;">Những điểm gần căn hộ này như:</h3>
        <div class="motas">
            <ul>
                <li>Cầu Rồng: cách <?php echo $c1 ?>m, khoảng <?php echo $t1 ?> phút di chuyển.</li>
                <li>Bãi Biển Mỹ Khuê: cách <?php echo $c2 ?>m, khoảng <?php echo $t2 ?> phút di chuyển.</li>
                <li>Cầu Sông Hàn: cách <?php echo $c3 ?>m, khoảng <?php echo $t3 ?> phút di chuyển.</li>
                <li>Bãi biển Phạm Văn Đồng: cách <?php echo $c4 ?>m, khoảng <?php echo $t4 ?> phút di chuyển.</li>
            </ul>
        </div>
        <h3 style="margin-left:13px; font-size:20px; margin-top:35px;">Liên hệ với chúng tôi bằng những cách sau:</h3>
        <div class="motas">
            <ul>
            <li>Số điện thoại: 0852468831</li>
            <li>Zalo: 0852468831(Vân Nhi)</li>
            <li>Gmail: vannhi2110@gmail.com</li>
            <li>Facebook: <a href="https://www.facebook.com/niiva2110">https://www.facebook.com/niiva2110</a></li>
            <li>Website: <a href="#">#</a></li>
            </ul>
        </div>
    </div>
    <div class="khac">
        <h2>GỢI Ý KHÁC</h2>
        <?php
    // Truy vấn để lấy các gợi ý ngẫu nhiên từ cơ sở dữ liệu
    $random_query = "SELECT * FROM canho WHERE id != $id ORDER BY RAND() LIMIT 4";
    $random_result = $db->query($random_query);

    // Lặp qua các gợi ý ngẫu nhiên
    while($random_canho = $random_result->fetch()) {
    ?>
    <div class="nho">
        <a href="canho.php?id=<?php echo $random_canho['id'] ?>"><img width="90" src="./image/hinhcanho/<?php echo $random_canho['hinhanh'] ?>"></a>
        <a style="text-decoration:none; color:black;" href="canho.php?id=<?php echo $random_canho['id'] ?>"><h3><?php echo $random_canho['loaicanho']?></h3></a>
        <a style="text-decoration:none; color:black;" href="canho.php?id=<?php echo $random_canho['id'] ?>"><?php if ($random_canho['gia'] === 'Liên hệ'): ?>
            <h3 style="text-decoration:none; color:black;" style="color:rgb(170, 10, 12);margin-bottom:1%;margin-top:2%; font-size:17px;"><?php echo $random_canho['gia'] ?></h3>
    <?php else: ?>
        <h3 style="color:rgb(170, 10, 12);margin-bottom:1%;margin-top:2%; font-size:17px;"><?php echo $random_canho['gia']?> triệu/tháng</h3>
    <?php endif; ?></a>
    <a style="text-decoration:none; color:black;" href="canho.php?id=<?php echo $random_canho['id'] ?>"><h3 style="margin-bottom:4%; color:<?php if($random_canho['tinhtrang'] === 'Trống'){echo 'green'; } else{echo 'brown';}?>;"><?php echo $random_canho['tinhtrang'] ?></h3></a>
    </div>
    <?php
    }
    ?>
        </div>
    </main>
<?php
}
}
?>
<?php
include 'footer.php';
?>
</body>
<script src="app.js"></script>
</html>