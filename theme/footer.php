<footer class="l-footer">
    <div class="l-inner p-footer">
      <div class="p-footer__top">
        <p class="p-footer__logo">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="p-footer__logo-link" aria-label="yuuki portfolio — ホームへ">
            <span>yuuki</span>&nbsp;<span class="p-footer__logo-accent">p</span><span>ortfolio</span>
          </a>
        </p>
        <ul class="p-footer__links" aria-label="連絡先・SNS">
          <!-- 各アイコンは template-partsで読み込み、HTMLが汚れることを避けている -->
          <li class="p-footer__links-item">
            <a href="<?php echo esc_url(home_url("/contact/")); ?>" class="p-footer__links-link" aria-label="お問い合わせページへ">
              <?php get_template_part('template-parts/icons/mail'); ?>
            </a>
          </li>
          <li class="p-footer__links-item">
            <a href="https://github.com/yuukicode133-code" class="p-footer__links-link" target="_blank" rel="noopener noreferrer" aria-label="GitHub(別タブで開きます)">
              <?php get_template_part('template-parts/icons/github'); ?>
            </a>
          </li>
          <li class="p-footer__links-item">
            <a href="https://x.com/yuuki__main_ac" class="p-footer__links-link" target="_blank" rel="noopener noreferrer" aria-label="X(別タブで開きます)">
              <?php get_template_part('template-parts/icons/x'); ?>
            </a>
          </li>
        </ul>
      </div>
      <p class="p-footer__copyright">&copy; 2026 yuuki portfolio. All rights reserved.</p>
    </div>
  </footer>
  <?php wp_footer(); ?>
  </body>
  </html>