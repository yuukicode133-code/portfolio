<?php
$words = ['one', 'two', 'three'];

foreach ($words as $i => $w) :
  $point = get_field("point-{$w}");
  if (!$point) continue;

  $num   = $i + 1;
  $img   = $point["point-{$w}-img"];
  $mov   = $point["point-{$w}-mov"];
  $text  = $point["point-{$w}-text"];
  $title = $text["point-{$w}-title"];
  $main  = $text["point-{$w}-main"];

  $label = get_the_title() . 'のこだわりポイント' . $num;
  $mod   = ($i % 2 === 0) ? ' c-point__num--right' : '';

  $point_id = get_field("point-{$w}_point-{$w}-img", false, false);
?>
  <li class="c-point u-fade-up js-fade">
    <?php if($img || $mov || $title || $main) : ?>
    <span class="c-point__num<?php echo $mod; ?>" aria-hidden="true"></span>
    <?php endif; ?>
    <div class="c-point__figure">
      <?php if ($img) : ?>
        <?php echo wp_get_attachment_image($point_id, 'full', false, [
          'alt'           => $label,
          'sizes' => '(min-width: 1330px) 605px, (min-width: 768px) calc(50vw - 60px), calc(100vw - 2rem)',
          'loading'       => 'lazy',
          'fetchpriority' => 'auto',
          'class'         => 'c-point__img',
        ]); ?>
      <?php elseif ($mov) : ?>
        <?php get_template_part('template-parts/video', null, [
          'src'    => $mov,
          'width'  => 605,
          'height' => 500,
          'label'  => $label,
          'class'  => 'c-point__img',
        ]); ?>
      <?php endif; ?>
    </div>
    <div class="c-point__body">
      <h3 class="c-point__title"><?php echo esc_html($title); ?></h3>
      <p class="c-point__desc"><?php echo nl2br(esc_html($main)); ?></p>
    </div>
  </li>
<?php endforeach; ?>