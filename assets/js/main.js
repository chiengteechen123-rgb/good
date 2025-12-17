// 简易交互脚本（可按需扩展）
document.addEventListener('DOMContentLoaded', function () {
  // 自动关闭闪存提示
  const flash = document.querySelector('.flash');
  if (flash) {
    setTimeout(() => flash.remove(), 3500);
  }
});


