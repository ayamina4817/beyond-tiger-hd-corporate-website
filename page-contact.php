<?php
/**
 * Template Name: CONTACT
 *
 * @package beyond_Tiger_HD
 */

get_header(); ?>

  <!-- ==========================================
       2. MAIN CONTENT (CONTACT専用：洗練された送信フォーム領域)
       ========================================== -->
  <main class="main-content">

    <!-- CONTACT MAIN SECTION -->
    <section class="contact-section">
      <div class="contact-container">
        
        <!-- ページタイトルブロック (他4ページと完全に共通化) -->
        <div class="contact-header-block">
          <span class="contact-sub-title">CONTACT</span>
          <h1 class="contact-main-title">お問い合わせ</h1>
        </div>

        <!-- INTRO BLOCK (メッセージのグラフィック配置) -->
        <div class="contact-intro-block">
          <p class="contact-intro-highlight">お気軽にお問い合わせください。</p>
          <p class="contact-intro-lead">
            サービスに関するご相談やご質問など、<br>
            お気軽にお問い合わせください。
          </p>
        </div>

        <!-- CONTACT FORM (WordPress: Contact Form 7 先読み標準HTML構造) -->
        <form action="#" method="post" class="contact-form">
          
          <!-- お名前（必須） -->
          <div class="contact-form-group">
            <label for="your-name" class="contact-label">お名前<span class="contact-required">必須</span></label>
            <input type="text" name="your-name" id="your-name" class="contact-input" required placeholder="永井 彩香">
          </div>

          <!-- メールアドレス（必須） -->
          <div class="contact-form-group">
            <label for="your-email" class="contact-label">メールアドレス<span class="contact-required">必須</span></label>
            <input type="email" name="your-email" id="your-email" class="contact-input" required placeholder="example@beyondtiger.co.jp">
          </div>

          <!-- 会社名 -->
          <div class="contact-form-group">
            <label for="your-company" class="contact-label">会社名</label>
            <input type="text" name="your-company" id="your-company" class="contact-input" placeholder="beyond Tiger HD株式会社">
          </div>

          <!-- お問い合わせ内容（必須） -->
          <div class="contact-form-group">
            <label for="your-message" class="contact-label">お問い合わせ内容<span class="contact-required">必須</span></label>
            <textarea name="your-message" id="your-message" class="contact-textarea" required placeholder="ご相談内容をご入力ください。"></textarea>
          </div>

          <!-- 個人情報についての注意書き表記 -->
          <div class="contact-privacy-policy">
            <p>ご入力いただいた個人情報は、お問い合わせへの対応およびご連絡の目的にのみ使用いたします。</p>
          </div>

          <!-- 送信ボタンエリア -->
          <div class="contact-submit-box">
            <!-- 前回の修正に基づき type="submit" を完全に死守・維持 -->
            <button type="submit" class="contact-submit-btn">送信する</button>
          </div>

        </form>

      </div>
    </section>

  </main>

<?php get_footer(); ?>
