document.addEventListener('DOMContentLoaded', function() {
  // ==========================================
  // 1. スマホ用ハンバーガーメニュー制御
  // ==========================================
  const trigger = document.getElementById('js-menu-trigger');
  const nav = document.getElementById('js-header-nav');
  
  if (trigger && nav) {
    trigger.addEventListener('click', function() {
      trigger.classList.toggle('is-active');
      nav.classList.toggle('is-active');
    });
  }

  // ==========================================
  // 2. FAQアコーディオン制御（CULTUREページ）
  // ==========================================
  const faqButtons = document.querySelectorAll('.faq-question-btn');
  
  if (faqButtons.length > 0) {
    faqButtons.forEach(button => {
      button.addEventListener('click', function() {
        this.classList.toggle('is-open');
        const panel = this.nextElementSibling;
        
        if (panel) {
          if (panel.style.maxHeight) {
            panel.style.maxHeight = null;
          } else {
            panel.style.maxHeight = panel.scrollHeight + "px"; // 内包された文章の高さへ滑らかに伸長
          }
        }
      });
    });
  }
});
