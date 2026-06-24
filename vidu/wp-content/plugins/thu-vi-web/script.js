jQuery(document).ready(function ($) {
  // Thêm nút chuyển đổi
  $('body').append('<div id="dmb-toggle">🌙 / ☀️</div>');

  // Chuyển chế độ sáng/tối
  $('#dmb-toggle').click(function () {
    $('body').toggleClass('dark-mode');
    localStorage.setItem(
      'dmb-mode',
      $('body').hasClass('dark-mode') ? 'dark' : 'light'
    );
  });

  // Giữ trạng thái khi reload trang
  if (localStorage.getItem('dmb-mode') === 'dark') {
    $('body').addClass('dark-mode');
  }

  // Thay đổi ảnh nền ngẫu nhiên
  var backgrounds = dmbData.backgrounds;
  var rand = backgrounds[Math.floor(Math.random() * backgrounds.length)];
  $('body').css('background-image', 'url(' + rand + ')');
});
