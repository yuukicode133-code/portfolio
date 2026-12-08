<?php
/**
 * 自動再生ループ動画 + 一時停止/再生ボタン(WCAG 2.2.2 対応)
 *
 * 使い方:
 *   get_template_part('template-parts/video', null, [
 *     'src'    => $url,
 *     'width'  => 800,
 *     'height' => 600,
 *     'label'  => '動画の説明',
 *     'class'  => 'c-point__img', // 任意: video 要素に付けるクラス
 *   ]);
 *
 * autoplay 属性は付けない。再生開始は JS(video-control.js)が担当し、
 * prefers-reduced-motion: reduce のときは自動再生しない。
 * ボタンは JS 有効時のみ hidden を外して表示する。
 */

$src    = $args['src'] ?? ''; //この$args[]と言うのはテンプレートタグで渡された引数を取得するためのものです。
$width  = $args['width'] ?? ''; //この??は三項演算子と言って、左辺がnullやundefinedの場合に右辺を返すものです。
$height = $args['height'] ?? '';
$label  = $args['label'] ?? '';
$class  = $args['class'] ?? '';

if (!$src) return;
?>
<div class="c-video js-video">
  <video<?php echo $class ? ' class="' . esc_attr($class) . '"' : ''; ?>
    src="<?php echo esc_url($src); ?>"
    width="<?php echo esc_attr($width); ?>" height="<?php echo esc_attr($height); ?>"
    muted loop playsinline preload="metadata"
    aria-label="<?php echo esc_attr($label); ?>"></video>
  <button type="button" class="c-video__toggle js-video-toggle" hidden> <!--hidden属性は要素を非表示にする属性です。display: none;と同じなので読み上げエンジンには読み上げられません。-->
    <span class="c-video__icon" aria-hidden="true"></span>
    <span class="u-hidden-visually js-video-toggle-text">動画を再生</span>
  </button>
</div>
