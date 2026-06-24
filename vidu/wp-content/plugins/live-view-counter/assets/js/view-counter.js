document.addEventListener('DOMContentLoaded', function () {
  const counter = document.getElementById('live-view-counter');
  if (!counter) return;

  const min = parseInt(counter.getAttribute('data-min')) || 5;
  const max = parseInt(counter.getAttribute('data-max')) || 20;

  // Danh sách các câu ngẫu nhiên
  const messages = [
    '👁️ {num} người đang xem sản phẩm này',
    '🔥 Có {num} người vừa thêm sản phẩm này vào giỏ hàng',
    '⚡ {num} người đang xem và {sold} người đã mua trong 24h qua',
    '💥 {num} người đang quan tâm sản phẩm này',
    '🛒 {num} lượt thêm vào giỏ trong 1 giờ qua',
  ];

  // Hàm tạo số ngẫu nhiên
  function randomInt(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
  }

  // Hiệu ứng chuyển số mượt
  function animateChange(newText) {
    counter.style.opacity = 0;
    setTimeout(() => {
      counter.textContent = newText;
      counter.style.opacity = 1;
    }, 400);
  }

  // Cập nhật nội dung
  function updateCounter() {
    const num = randomInt(min, max);
    const sold = randomInt(1, Math.floor(num / 2));
    const messageTemplate = messages[randomInt(0, messages.length - 1)];
    const newText = messageTemplate
      .replace('{num}', num)
      .replace('{sold}', sold);

    animateChange(newText);
  }

  // Hiển thị ban đầu và cập nhật mỗi 6 giây
  updateCounter();
  setInterval(updateCounter, 6000);
});
