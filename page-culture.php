<?php
/**
 * Template Name: CULTURE
 *
 * @package beyond_Tiger_HD
 */

get_header(); ?>

  <!-- ==========================================
       2. MAIN CONTENT (CULTURE専用：人と挑戦を魅せる領域)
       ========================================== -->
  <main class="main-content">

    <!-- CULTURE MAIN SECTION -->
    <section class="culture-section">
      <div class="culture-container">
        
        <!-- ページタイトルブロック -->
        <div class="culture-header-block">
          <span class="culture-sub-title">OUR CULTURE</span>
          <h1 class="culture-main-title">私たちの文化</h1>
        </div>

        <!-- CULTURE INTRO (ページを象徴する強いタイポグラフィ表現) -->
        <div class="culture-intro-block">
          <p class="culture-intro-highlight">挑戦することを、楽しむ。</p>
          <p class="culture-intro-lead">
            私たちは、変化を恐れず、<br>
            一人ひとりが自分の可能性を信じて挑戦できる環境を大切にしています。
          </p>
        </div>

        <!-- CULTURE 3項目リスト (縦型レイアウト＆洗練された強弱コントラスト) -->
        <div class="culture-list">
          
          <!-- CULTURE 01 -->
          <div class="culture-item">
            <div class="culture-meta">
              <span class="culture-number">01</span>
              <span class="culture-en-title">CHALLENGE</span>
            </div>
            <div class="culture-content-box">
              <h2 class="culture-jp-title">挑戦を楽しむ</h2>
              <p class="culture-description">
                現状維持ではなく、常に新しい可能性へ。失敗を恐れず、一歩踏み出すことを大切にします。
              </p>
            </div>
          </div>

          <!-- CULTURE 02 -->
          <div class="culture-item">
            <div class="culture-meta">
              <span class="culture-number">02</span>
              <span class="culture-en-title">COLLABORATION</span>
            </div>
            <div class="culture-content-box">
              <h2 class="culture-jp-title">ともに創る</h2>
              <p class="culture-description">
                一人では生み出せない価値を、仲間と知恵を出し合いながら形にしていきます。
              </p>
            </div>
          </div>

          <!-- CULTURE 03 -->
          <div class="culture-item">
            <div class="culture-meta">
              <span class="culture-number">03</span>
              <span class="culture-en-title">GROWTH</span>
            </div>
            <div class="culture-content-box">
              <h2 class="culture-jp-title">成長し続ける</h2>
              <p class="culture-description">
                学び続ける姿勢を大切にし、昨日の自分を超えていくことを目指します。
              </p>
            </div>
          </div>

        </div> <!-- /culture-list -->

      </div>
    </section>

    <!-- ==========================================
         FAQ SECTION (CULTURE下部：ミニマル・アコーディオン)
         ========================================== -->
    <section class="faq-section">
      <div class="faq-container">
        
        <!-- FAQタイトル -->
        <div class="faq-header-block">
          <span class="faq-sub-title">FAQ</span>
          <h2 class="faq-main-title">よくある質問</h2>
        </div>

        <!-- アコーディオンリスト（WPのカスタムフィールド・QA対応構造） -->
        <div class="faq-accordion">
          
          <!-- Q1 -->
          <div class="faq-accordion-item">
            <button type="button" class="faq-question-btn">
              <span class="faq-question-text">どんな人が活躍できますか？</span>
              <span class="faq-icon"></span>
            </button>
            <div class="faq-answer-panel">
              <div class="faq-answer-inner">
                <p>新しいことに興味を持ち、自ら考えて行動できる人を歓迎します。</p>
              </div>
            </div>
          </div>

          <!-- Q2 -->
          <div class="faq-accordion-item">
            <button type="button" class="faq-question-btn">
              <span class="faq-question-text">未経験でも挑戦できますか？</span>
              <span class="faq-icon"></span>
            </button>
            <div class="faq-answer-panel">
              <div class="faq-answer-inner">
                <p>経験だけで判断せず、学ぶ意欲や挑戦する姿勢を大切にしています。</p>
              </div>
            </div>
          </div>

          <!-- Q3 -->
          <div class="faq-accordion-item">
            <button type="button" class="faq-question-btn">
              <span class="faq-question-text">AIやデジタルの知識がなくても大丈夫ですか？</span>
              <span class="faq-icon"></span>
            </button>
            <div class="faq-answer-panel">
              <div class="faq-answer-inner">
                <p>必要な知識を学びながら成長できる環境を整えていきます。</p>
              </div>
            </div>
          </div>

        </div> <!-- /faq-accordion -->

      </div>
    </section>

  </main>

<?php get_footer(); ?>
