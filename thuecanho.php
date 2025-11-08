<?php 
require 'connect.php';

$items_per_page = 12;
$current_page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($current_page - 1) * $items_per_page;

// Initialize variables for search parameters
$loaicanho = '';
$vitri = '';

// Process search parameters if the form is submitted
if (isset($_GET['timkiem'])) {
  if (isset($_GET['loaicanho'])) {
    $loaicanho = $_GET['loaicanho'];
}
if (isset($_GET['vitri'])) {
  $vitri = $_GET['vitri'];
}
}

// Construct the WHERE clause based on the submitted search parameters
$where = " WHERE 1"; // Start with a TRUE condition
if (!empty($loaicanho)) {
    $where .= " AND loaicanho = '$loaicanho'";
}
if (!empty($vitri)) {
  // Use partial match for location
  $where .= " AND vitri LIKE '%$vitri%'";
}  

// Query to fetch apartments with applied search filters
$sql = "SELECT * FROM canho $where LIMIT $items_per_page OFFSET $offset";
$result = $db->query($sql);
$total_items = $result->rowCount();
$total_pages = ceil($total_items / $items_per_page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css">
    <title>Thuê căn hộ</title>
</head>
<body>
  <?php 
  include 'header.php';
  ?>
    <article>
    <h1 style=" font-size: 1.7em; margin-left: 4%;margin-top:-3%; margin-bottom:2%;">CĂN HỘ</h1><br>
        <div class="timkiem">
          <form method="get" enctype="multipart/form-data">
          <select name="loaicanho" id="loaicanho">
            <option selected disabled hidden>Loại phòng</option>
          <option value="1 phòng ngủ">1 phòng ngủ</option>
          <option value="2 phòng ngủ">2 phòng ngủ</option>
          <option value="Studio">Studio</option>
          </select>
          <select name="vitri" id="vitri">
            <option selected disabled hidden>Quận/Huyện</option>
            <option value="Liên Chiểu">Quận Liên Chiểu</option>
            <option value="Hải Châu">Quận Hải Châu</option>
            <option value="Ngũ Hành Sơn">Quận Ngũ Hành Sơn</option>
            <option value="Sơn Trà">Quận Sơn Trà</option>
            <option value="Cẩm Lệ">Quận Cẩm Lệ</option>
            <option value="Thanh Khê">Quận Thanh Khê</option>
            <option value="Hoà Vang">Huyện Hoà Vang</option>
            <option value="Hoàng Sa">Huyện Hoàng Sa</option>
          </select>
          <button type="submit" name="timkiem"><i style="display: inline-block; vertical-align: middle; " class='bx bx-search-alt' undefined ></i>Tìm kiếm nhanh</button>
          </form>
        </div>
        <div class="photo">
          <?php 
          while ($rs = $result->fetch()){
            ?>
            <div class="product"><a style="text-decoration:none; color:black;" href="canho.php?id=<?php echo $rs['id'] ?>">
              <img src="./image/hinhcanho/<?php echo $rs['hinhanh']?>"  height="250" width="292" style="margin-top: -18px; margin-left:-1px;">
              <h3 style="margin-top: -4.5%; margin-left: 4%; margin-right: 4%; font-size: 0.80em; line-height: 22px; font-weight: 500; margin-bottom: 1.5%;">
                 <b>CHO THUÊ CĂN HỘ<b style="margin-left:60px; font-weight:100; font-size:0.85em;"> #<?php echo $rs['id']?></b></b><br>
                 Loại phòng: <o style="font-size:15px;text-transform: uppercase;"><?php echo $rs['loaicanho']?></o><br>
                 Tình trạng: <e style="color:<?php if($rs['tinhtrang'] === "Trống"){
                  echo "green";
                 }else{
                  echo "brown";
                 } ?>
                 ; font-size: 1.1em;text-transform: uppercase;"><?php echo $rs['tinhtrang'] ?></e><br>
                 Giá: <?php if ($rs['gia'] === 'Liên hệ'): ?>
                 <o style="font-size:15.5px;"><?php echo $rs['gia'] ?></o>
                 <?php else: ?>
                 <o style="font-size:15.5px; color:orangered;"><?php echo $rs['gia']?> triệu/tháng</o>
                 <?php endif; ?>
                  <br>
              <o style="font-size:14.7px;"><?php echo $rs['vitri']?><o></h3>
                </div>
              </a>
                <?php } ?>
                </div>
                <div class="page">
                <ul>
                <?php for ($i = 1; $i <= 3; $i++): ?>
                  <li><a href="?page=<?php echo $i ?>" <?php if ($i == $current_page) echo 'class="active"' ?>><?php echo $i ?></a></li>
                <?php endfor; ?>
                </ul>
</div>
    </article>
    <?php 
  include 'footer.php';
    ?>
    <script src="app.js"></script>
</body>
</html>