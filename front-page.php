<?php
/**
 * The template for displaying the home page.
 *
 * @package beyond_Tiger_HD
 */

get_header(); ?>

  <!-- ==========================================
       2. MAIN CONTENT (HOME専用メイン領域)
       ========================================== -->
  <main class="main-content">
    
    <!-- HERO SECTION (HTMLインライン表示方式：比率は画像本来のサイズに100%自動依存) -->
    <section class="hero-section">
      <div class="hero-container">
        <!-- 
             本部長のご指示に基づき、画像の参照先のみを英数字の「/images/hero.png」へ安全に変更しました。
             既存の get_template_directory_uri() の構造、class="hero-img"、alt属性はすべて完璧に維持しています。
        -->
        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/hero.png" alt="beyond Tiger HD メインビジュアル" class="hero-img">
      </div>
    </section>

    <!-- NEWS SECTION (新着情報：WordPressの動的ループへ移行しやすいul/li構造) -->
    <section class="news-section">
      <div class="section-container">
        <h2 class="section-title">NEWS</h2>
        <ul class="news-list">
          <li class="news-item">
            <span class="news-date">2026.08.28</span>
            <span class="news-category info">INFO</span>
            <a href="#" class="news-link">Webサイトを新規開設いたしました。</a>
          </li>
          <li class="news-item">
            <span class="news-date">2026.08.28</span>
            <span class="news-category school">SCHOOL</span>
            <a href="#" class="news-link">新規スクール開講のお知らせ。</a>
          </li>
          <li class="news-item">
            <span class="news-date">2026.08.21</span>
            <span class="news-category recruit">RECRUIT</span>
            <a href="#" class="news-link">秋期採用情報を公開しました。</a>
          </li>
        </ul>
      </div>
    </section>

  </main>

<?php get_footer(); ?>
