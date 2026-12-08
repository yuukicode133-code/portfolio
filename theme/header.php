<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="telephone=no,address=no,email=no">

  <!-- JSが動いている証として html に js クラスを付与(これで初期非表示が有効になる) fade-in.js で使用-->
  <script>
    document.documentElement.classList.add("js");
  </script>
  <script>
    //　がたつきの対策
    // アプリ内ブラウザ(WKWebView)ではバーの伸縮で svh/vh が変わるため、
    // 読み込み時のビューポート高さを --vh-locked に固定する。更新は幅が変わった時(回転など)のみ。 scroll-card.js で使用
    (function lockViewportHeight() {
      const root = document.documentElement;
      const isTouch = window.matchMedia("(hover: none) and (pointer: coarse)").matches;
      let lastWidth = window.innerWidth;

      const set = () => {
        root.style.setProperty("--vh-locked", `${window.innerHeight * 0.01}px`);
      };
      set();

      window.addEventListener("resize", () => {
        // タッチ端末で高さだけ変わった = バーの伸縮なので無視する
        if (isTouch && window.innerWidth === lastWidth) return;
        lastWidth = window.innerWidth;
        set();
      });
    })();
  </script>

  <link rel="icon" href="<?php echo esc_url(get_theme_file_uri('img/icon.svg')); ?>" type="image/svg+xml">
  <link rel="manifest" href="<?php echo esc_url(get_theme_file_uri('img/manifest.json')); ?>">
  <meta name="theme-color" content="#C0501F">


  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <header class="l-header">
    <div class="l-inner p-header">
      <?php if (is_front_page()): ?>
        <!-- トップページではh1,下層ではpage-headerの見出しをh1にする -->
        <h1 class="p-header__logo-heading">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="p-header__logo-link" aria-label="yuuki portfolio">
            <span>yuuki</span>&nbsp;<span class="p-header__logo-accent">p</span><span>ortfolio</span>
          </a>
        </h1>
      <?php else: ?>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="p-header__logo-link" aria-label="yuuki portfolio">
          <span>yuuki</span>&nbsp;<span class="p-header__logo-accent">p</span><span>ortfolio</span>
        </a>
      <?php endif; ?>

      <button
        type="button"
        class="p-header__hamburger"
        aria-label="メニューを開く"
        aria-expanded="false"
        aria-controls="global-nav">
        <span class="p-header__hamburger-bar" aria-hidden="true"></span>
        <span class="p-header__hamburger-bar" aria-hidden="true"></span>
        <span class="p-header__hamburger-bar" aria-hidden="true"></span>
      </button>

      <nav
        id="global-nav"
        class="p-header__nav"
        aria-label="グローバル">
        <ul class="p-header__nav-list">
          <li class="p-header__nav-item">
            <a href="<?php echo esc_url(home_url('/works/')); ?>" class="p-header__nav-link">制作実績</a>
          </li>
          <li class="p-header__nav-item">
            <a href="<?php echo esc_url(home_url('/')); ?>#service" class="p-header__nav-link">できること</a>
          </li>
          <li class="p-header__nav-item">
            <a href="<?php echo esc_url(home_url('/about/')); ?>" class="p-header__nav-link">私について</a>
          </li>
          <li class="p-header__nav-item">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="p-header__nav-link">お問い合わせ</a>
          </li>
        </ul>
      </nav>
    </div>
  </header>