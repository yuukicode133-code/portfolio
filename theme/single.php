<?php get_header(); ?>

<main class="l-main p-single">
  <?php get_template_part('template-parts/breadcrumb'); ?>

  <header class="p-page-header">
    <div class="l-inner">
      <?php if (have_posts()): ?>
        <?php while (have_posts()) : ?>
          <?php the_post(); ?>
          <?php
          $categories = get_the_category();
          if ($categories):
          ?>
            <p class="p-single__category">
              <?php foreach ($categories as $category) : ?>
                <?php echo esc_html($category->name); ?>
              <?php endforeach; ?>
            </p>
          <?php endif; ?>
          <h1 class="p-page-header__title p-single__title"><?php the_title(); ?></h1>
          <p class="p-page-header__lead"><?php echo esc_html(get_the_excerpt()); ?></p>
          <div class="p-single__actions">
            <?php
            $site_url = get_field('single-url');
            if ($site_url) : ?>
              <a class="c-button c-button--secondary" href="<?php echo esc_url($site_url); ?>" target="_blank" rel="noopener">
                サイトを見る<span class="u-hidden-visually">(新しいタブで開く)</span>
              </a>
            <?php endif; ?>
            <?php $github_url = get_field('github-url');
            if ($github_url) : ?>
              <a class="c-button c-button--secondary" href="<?php echo esc_url($github_url); ?>" target="_blank" rel="noopener">
                GitHub<span class="u-hidden-visually">(新しいタブで開く)</span>
              </a>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </header>

  <section class="p-single__visual" aria-labelledby="visual-title">
    <div class="l-inner">
      <h2 id="visual-title" class="u-hidden-visually">メインビジュアル</h2>
      <div class="p-single__mockup u-fade-up js-fade">

        <!-- PCメイン(ACF: 画像)。初めの画像はloading=eagerで最初に読み込む-->
        <?php
        $img_pctop = get_field('img-pctop', false, false);
        $mov_pctop = get_field('mov-pctop');
        if ($img_pctop) :
          echo wp_get_attachment_image($img_pctop, 'full', false, [
            'alt'           => get_the_title() . 'のPC表示のトップページ',
            'sizes'         => '(min-width: 1330px) 1250px, calc(100vw - 2rem)',
            'loading'       => 'eager',
            'fetchpriority' => 'high',
          ]);
        elseif ($mov_pctop) : ?>
          <?php get_template_part('template-parts/video', null, [
            'src'    => $mov_pctop,
            'width'  => 1600,
            'height' => 1000,
            'label'  => get_the_title() . 'のPC表示のトップページ',
          ]); ?>
        <?php endif; ?>
      </div>

      <div class="p-single__mockup-sub">
        <div class="p-single__mockup-item u-fade-up js-fade">
          <?php
          $img_pcpage = get_field('img-pcpage', false, false);
          $mov_pcpage = get_field('mov-pcpage');

          if ($img_pcpage) :
            echo wp_get_attachment_image($img_pcpage, 'full', false, [
              'alt'           => get_the_title() . 'のPC表示の下層ページ',
              'sizes' => '(min-width: 1330px) 613px, (min-width: 768px) calc(50vw - 52px), calc(100vw - 2rem)',
              'loading'       => 'lazy',
              'fetchpriority' => 'auto',
            ]);
          elseif ($mov_pcpage) : ?>
            <?php get_template_part('template-parts/video', null, [
              'src'    => $mov_pcpage,
              'width'  => 800,
              'height' => 600,
              'label'  => get_the_title() . 'のPC表示の下層ページ',
            ]); ?>
          <?php endif; ?>
        </div>
        <div class="p-single__mockup-item u-fade-up js-fade">
          <?php
          $img_sp = get_field('img-sp', false, false);
          $mov_sp = get_field('mov-sp');

          if ($img_sp) :
            echo wp_get_attachment_image($img_sp, 'full', false, [
              'alt'           => get_the_title() . 'のスマートフォン表示',
              'sizes'         => '(min-width: 768px) 605px, calc(100vw - 2rem)',
              'loading'       => 'lazy',
              'fetchpriority' => 'auto',
            ]);
          elseif ($mov_sp) : ?>
            <?php get_template_part('template-parts/video', null, [
              'src'    => $mov_sp,
              'width'  => 600,
              'height' => 900,
              'label'  => get_the_title() . 'のスマートフォン表示',
            ]); ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <section class="l-section" aria-labelledby="about-project-title">
    <div class="l-inner">
      <div class="p-single__head u-fade-up js-fade">
        <h2 class="c-section-title">
          <span class="c-section-title__en">About this project</span>
          <span id="about-project-title" class="c-section-title__ja">プロジェクトについて</span>
        </h2>
      </div>

      <dl class="p-single__meta u-fade-up js-fade">
        <div class="p-single__meta-row">
          <dt class="p-single__meta-term">Client</dt>
          <dd class="p-single__meta-desc"><?php echo esc_html(get_field('client')); ?></dd>
        </div>
        <div class="p-single__meta-row">
          <dt class="p-single__meta-term">Scope</dt>
          <dd class="p-single__meta-desc"><?php echo esc_html(get_field('scope')); ?></dd>
        </div>
        <div class="p-single__meta-row">
          <dt class="p-single__meta-term">Stack</dt>
          <dd class="p-single__meta-desc">
            <?php $stack = get_the_tags(); ?>
            <ul class="p-single__stack">
              <?php if ($stack): ?>
              <?php usort($stack, function ($a, $b) {
                return $a->term_id - $b->term_id;
              }); ?>
                <?php foreach ($stack as $item) : ?>
                  <li class="p-single__stack-tag"><?php echo esc_html($item->name); ?></li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
          </dd>
        </div>
        <div class="p-single__meta-row">
          <dt class="p-single__meta-term">Term</dt>
          <dd class="p-single__meta-desc"><?php echo esc_html(get_field('term')) ?></dd>
        </div>
      </dl>
    </div>
  </section>

  <section class="l-section--sm" aria-labelledby="details-title">
    <div class="l-inner">
      <div class="p-single__head u-fade-up js-fade">
        <h2 class="c-section-title">
          <span class="c-section-title__en">Details</span>
          <span id="details-title" class="c-section-title__ja">こだわりポイント / 学んだポイント</span>
        </h2>
      </div>

      <ol class="p-single__point-list">
        <?php get_template_part('template-parts/point'); ?>
      </ol>
    </div>
  </section>

  <nav class="p-single__pager" aria-label="実績ナビゲーション">
    <div class="l-inner p-single__pager-wrapper">
      <div class="p-single__pager-grid">
        <?php $previous_post = get_previous_post(); ?>
        <?php if ($previous_post) : ?>
          <a class="c-arrow-link c-arrow-link--prev p-single__pager-prev" href="<?php echo esc_url(get_permalink($previous_post->ID)); ?>">前の実績へ</a>
        <?php endif; ?>
        <a class="c-arrow-link c-arrow-link--up p-single__pager-index" href="<?php echo esc_url(home_url('/works/')); ?>">実績一覧へ戻る</a>

        <?php $next_post = get_next_post(); ?>
        <?php if ($next_post) : ?>
          <a class="c-arrow-link c-arrow-link--next p-single__pager-next" href="<?php echo esc_url(get_permalink($next_post->ID)); ?>">次の実績へ</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

</main>

<?php get_footer(); ?>