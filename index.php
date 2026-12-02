<?php
/**
 * The main template file
 *
 * WordPressテーマとして認識されるために最低限必須となるフォールバック用テンプレートです。
 * 実際の画面表示（HOMEや各固定ページ）は専用テンプレートが自動適用されるため、このファイルは呼び出されません。
 *
 * @package beyond_Tiger_HD
 */

get_header(); ?>

  <main class="main-content">
    <section class="section-container" style="padding: 140px 25px; text-align: center;">
      <?php
      if ( have_posts() ) :
        while ( have_posts() ) : the_post();
          the_content();
        endwhile;
      endif;
      ?>
    </section>
  </main>

<?php get_footer(); ?>
