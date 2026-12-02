<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- 既存HTMLの直接リンク用<link>タグは削除し、functions.phpからの自動一元配信へ移行させています -->
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

  <!-- ==========================================
       1. HEADER (全ページ共通：ロゴとナビゲーション)
       ========================================== -->
  <header class="site-header">
    <div class="header-container">
      <div class="header-logo">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <!-- WordPressのテーマ内画像パス自動逆算の呪文を頭にドッキングさせ、リンク切れを永久に防止します -->
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/logo.png" alt="beyond Tiger HD" class="logo-img">
        </a>
      </div>
      
      <!-- ハンバーガーメニューボタン（スマホ対応） -->
      <button class="menu-trigger" id="js-menu-trigger" aria-label="メニューを開閉する">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <!-- グローバルナビゲーション -->
      <nav class="header-nav" id="js-header-nav">
        <ul class="nav-list">
          <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME</a></li>
          <li><a href="<?php echo esc_url( home_url( '/vision/' ) ); ?>">VISION</a></li>
          <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">SERVICES</a></li>
          <li><a href="<?php echo esc_url( home_url( '/culture/' ) ); ?>">CULTURE</a></li>
          <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">CONTACT</a></li>
        </ul>
      </nav>
    </div>
  </header>
