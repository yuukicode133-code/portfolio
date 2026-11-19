<?php get_header(); ?>
<main class="l-main">
  <?php get_template_part('template-parts/breadcrumb'); ?>

  <!-- ページヘッダー(Project層・下層共通) -->
  <div class="p-page-header">
    <div class="l-inner">
      <h1 class="p-page-header__title">制作実績一覧</h1>
      <p class="p-page-header__lead">
        これまでに手がけたコーポレートサイト・LP・WordPressサイトなどの制作実績です。使用技術と合わせてご覧いただけます。
      </p>
    </div>
  </div>

  <section class="p-works">
    <div class="l-inner">

      <!-- カテゴリー(JS フィルタではない) -->
      <?php
      $current_category = null;
      $current_category_slug = '';

      if (is_category()) {
        $current_category = get_queried_object();
        $current_category_slug = $current_category->slug;
      } elseif (is_home()) {
        $current_category_slug = 'all';
      }
      ?>
      <nav class="p-works__categories" aria-label="カテゴリーで絞り込み">

        <ul class="p-works__category-list">
          <?php
          $home_count = wp_count_posts();
          $home_num = $home_count->publish;

          ?>
          <li class="p-works__category-item">
            <a class="p-works__category <?php echo ($current_category_slug === 'all' || !$current_category_slug) ? 'is-current' : ''; ?>"
              aria-current="<?php echo ($current_category_slug === 'all' || !$current_category_slug) ? 'page' : 'false'; ?>"
              href="<?php echo esc_url(home_url('/works/')); ?>">
              すべて<span class="p-works__category-count"><?php echo esc_html($home_num); ?>件</span>
            </a>
          </li>

          <?php
          $nav_categories = get_categories();
          foreach ($nav_categories as $nav_category) :
            $is_current = ($current_category_slug === $nav_category->slug);
          ?>
            <li class="p-works__category-item">
              <a class="p-works__category" href="<?php echo esc_url(get_category_link($nav_category->term_id)); ?>"
                aria-current="<?php echo esc_attr($is_current ? 'page' : 'false'); ?>">
                <?php echo esc_html($nav_category->name); ?><span class="p-works__category-count"><?php echo esc_html($nav_category->count); ?>件</span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <ul class="p-works__grid">
        <?php if (have_posts()): ?>
          <?php while (have_posts()): ?>
            <?php the_post(); ?>
            <li class="p-works__item u-fade-up js-fade">
              <article class="p-works__card">
                <div class="p-works__thumb">
                  <!-- サムネイル(ACF: 画像)。初めの投稿はloading=eagerで最初に読み込む-->
                  <?php
                  global $wp_query;
                  $is_first = ($wp_query->current_post === 0); 

                  the_post_thumbnail('full', [
                    'class'         => 'p-works__img',
                    'sizes'         => '(min-width: 1330px) 608px, (min-width: 768px) calc(50vw - 57px), calc(100vw - 2rem)', // ← 実測値に置き換える
                    'loading'       => $is_first ? 'eager' : 'lazy',
                    'fetchpriority' => $is_first ? 'high' : 'auto',
                    'alt'           => get_the_title() . 'のサムネイル画像',
                  ]);
                  ?>
                </div>
                <div class="p-works__body">
                  <!--category → サイト種別 -->
                  <?php
                  $categories = get_the_category();
                  if ($categories):
                  ?>
                    <?php foreach ($categories as $category): ?>
                      <p class="p-works__category-label"><?php echo esc_html($category->name); ?></p>
                    <?php endforeach; ?>
                  <?php endif; ?>
                  <h2 class="p-works__title">
                    <a class="p-works__link"
                      href="<?php the_permalink(); ?>"
                      aria-label="<?php echo esc_attr(get_the_title()); ?>の記事を読む">
                      <?php the_title(); ?>
                    </a>
                  </h2>
                  <!-- tag → 使用技術。-->
                  <ul class="p-works__tags">
                    <?php
                    $tags = get_the_tags();
                    if ($tags):
                    usort($tags, function($a, $b) {
                      return $a->term_id - $b->term_id;
                    });
                    ?>
                      <?php foreach ($tags as $tag): ?>
                        <li><span class="c-skill"><?php echo esc_html($tag->name); ?></span></li>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </ul>
                </div>
              </article>
            </li>
          <?php endwhile; ?>
        <?php else: ?>
          <li class="p-works__item">
            <article class="p-works__card">
              <div class="p-works__body">
                <p class="p-works__title">実績がありません。</p>
              </div>
            </article>
          </li>
        <?php endif; ?>

      </ul>

      <!-- ページ送り(1ページでも "1" を表示) -->
      <?php get_template_part('template-parts/pagination'); ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>