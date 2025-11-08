let slideIndex = 0;
showSlides(slideIndex);

function showSlides() {
  let slides = document.getElementsByClassName("slide");
  let dots = document.getElementsByClassName("dot");
  
  // Kiểm tra xem slideIndex có vượt quá số lượng slides không
  if (slideIndex >= slides.length) {
    slideIndex = 0;
  }    
  // Kiểm tra xem slideIndex có nhỏ hơn 0 không
  if (slideIndex < 0) {
    slideIndex = slides.length - 1;
  }
  
  // Ẩn tất cả các slides
  for (let i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
  }
  // Loại bỏ lớp active khỏi tất cả các dots
  for (let i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  // Hiển thị slide hiện tại và đánh dấu dot tương ứng là active
  slides[slideIndex].style.display = "block";  
  dots[slideIndex].className += " active";
  
  // Tăng slideIndex lên 1 để chuyển đến slide tiếp theo
  slideIndex++;
  
  // Gọi lại hàm showSlides sau mỗi 5 giây
  setTimeout(showSlides, 5000);
}

// Hàm này được gọi khi người dùng click vào một dot
function currentSlide(n) {
  // Hiển thị slide tương ứng với dot được click
  showSlides(slideIndex = n - 1);
}


// Hàm thực hiện khi con trỏ chuột hover vào một phần tử img
function hover(img){
  img.style.transform = 'scale(1.2)';
}

function out(img){
  img.style.transform = 'scale(1)';
}

window.onload = function() {
  var menuItems = document.querySelectorAll('.href .item');

  menuItems.forEach(function(item) {
    item.addEventListener('mouseover', function() {
      var link = this.querySelector('a');
      var width = link.offsetWidth;
      link.style.color = 'black'; /* Màu sẽ thay đổi theo yêu cầu */
      link.style.width = width + 'px';
    });

    item.addEventListener('mouseout', function() {
      var link = this.querySelector('a');
      link.style.color = 'black'; /* Màu sẽ thay đổi theo yêu cầu */
      link.style.width = 'auto';
    });
  });
};

function toggleLanguageMenu(show) {
  var languageMenu = document.getElementById('languageMenu');
  if (show) {
      languageMenu.style.display = 'block';
  } else {
      languageMenu.style.display = 'none';
  }
}

function selectLanguage(language) {
  // Thực hiện các thao tác khi người dùng chọn ngôn ngữ
  console.log("Ngôn ngữ đã được chọn: " + language);
  // Thay đổi ngôn ngữ hoặc thực hiện các thao tác khác tại đây
}
  menuItems.forEach(function(item) {
    item.addEventListener('mouseover', function() {
      var link = this.querySelector('a');
      var width = link.offsetWidth;
      link.style.color = 'black'; /* Màu sẽ thay đổi theo yêu cầu */
      link.style.width = width + 'px';
    });

    item.addEventListener('mouseout', function() {
      var link = this.querySelector('a');
      link.style.color = 'black'; /* Màu sẽ thay đổi theo yêu cầu */
      link.style.width = 'auto';
    });
  });
function changeParentPage(link) {
  // Truy cập vào parent window và thay đổi location
  window.parent.location.href = link;
}
window.addEventListener('scroll', function() {
  const header = document.getElementById('main-header');
  if (window.scrollY > 50) {
    header.classList.add('shrink');
  } else {
    header.classList.remove('shrink');
  }
});
