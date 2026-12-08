// video-control.js
// 自動再生ループ動画に一時停止/再生ボタンを付与する(WCAG 2.2.2 一時停止・停止・非表示)。
// - prefers-reduced-motion: reduce のときは自動再生しない(ボタンで任意に再生可)
// - JS 無効時は autoplay 属性がないため動画は静止したまま=動きは発生しない
(function () {
  "use strict";

  const wrappers = document.querySelectorAll(".js-video");
  if (wrappers.length === 0) return;

  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

  wrappers.forEach((wrapper) => {
    const video = wrapper.querySelector("video");
    const button = wrapper.querySelector(".js-video-toggle");
    const text = wrapper.querySelector(".js-video-toggle-text");
    if (!video || !button || !text) return;

    const update = () => {
      const playing = !video.paused;
      wrapper.classList.toggle("is-playing", playing);//playingがtrueの場合はis-playingクラスを追加、falseの場合は削除
      text.textContent = playing ? "動画を一時停止" : "動画を再生";
    };

    button.addEventListener("click", () => {
      if (video.paused) {
        video.play().catch(() => {});
      } else {
        video.pause();
      }
    });

    video.addEventListener("play", update);
    video.addEventListener("pause", update);

    button.hidden = false; //hidden属性を外して表示する,jsが生きている場合は動画が再生されるのでボタンを表示する

    if (!reducedMotion.matches) {
      video.play().catch(() => {}); //catch()はPromiseがrejectされた場合に実行されるコールバック関数です。
    }
    update();
  });

  // 閲覧中に OS 設定が reduce に切り替わったら全動画を止める
  reducedMotion.addEventListener("change", (e) => {
    if (!e.matches) return;
    wrappers.forEach((wrapper) => {
      const video = wrapper.querySelector("video");
      if (video) video.pause();
    });
  });
})();
