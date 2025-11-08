<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="https://havilandhouse.com/favicon.ico">
    <title>Bán hàng</title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js"></script>
</head>
<body>
        <header id="main-header">
        <div class="logo">
            <a href="index.php"><img src="./image/can ho2.svg"></a>
        </div>
        <div class="href">
            <div class="item">
                <img src="./image/bx-home.svg"> <a href="javascript:void(0)" onclick="changeParentPage('index.php')">TRANG CHỦ</a></div>
            <div class="item">
                <img src="./image/bxs-building-house.svg"> <a href="javascript:void(0)">THUÊ CĂN HỘ</a>
                <ul>
            <li><a href="thuecanho.php">CĂN HỘ</a></li>
            <li><a href="">CHUNG CƯ</a></li>
            <li><a href="">NHÀ NGUYÊN CĂN</a></li>
                </ul>
            </div>
            <div class="item">
                <img src="./image//bx-building.svg"> <a href="">ĐẶT KHÁCH SẠN</a>
                <ul>
            <li><a href="thuecanho.php">CHO THUÊ KHÁCH SẠN</a></li>
            <li><a href="">CHUNG CƯ</a></li>
            <li><a href="">NHÀ NGUYÊN CĂN</a></li>
                </ul>
            </div>
            <div class="item">
                <img src="./image/bxs-city.svg"><a href="">TIN TỨC</a></div>
                <div class="item">
                <img src="./image/bxs-city.svg"><a href="">LIÊN HỆ</a></div>
        </div>
        <div class="language">
            <div class="language-selector" onmouseover="toggleLanguageMenu(true)" onmouseout="toggleLanguageMenu(false)">
                <button class="language-button" onmouseover="toggleLanguageMenu(true)" onmouseout="toggleLanguageMenu(false)">NGÔN NGỮ<img style=" vertical-align :middle; margin-top:-5px;" src="./image/bx-chevron-down.svg"></button>
              <ul class="language-menu" id="languageMenu">
                <div class="button">
                <li><a href="?lang=vi">TIẾNG VIỆT</a></li>
                <li><a href="">TIẾNG ANH</a></li>
                <li style="padding:4px 0;"><a href="">TIẾNG TRUNG</a></li>
            </div>
              </ul>
              </div>
        </div>
        <div class="search">
            <a class="name" href=""><img style=" vertical-align :middle; margin-top:-5px;" width="19" height="19" src="./image/bx-search.svg">TÌM KIẾM</a>
        </div>
    </header>
</body>
</html>

