(function () {
  "use strict";

  const button = document.querySelector(".p-header__hamburger");
  const nav = document.getElementById(button?.getAttribute("aria-controls"));
  if (!button || !nav) return;

  const mediaQuery = window.matchMedia("(min-width: 768px)");

  // 開いているか（状態の置き場は nav の is-open に一本化）
  function isOpen() {
    return nav.classList.contains("is-open");
  }

  // メニュー内でフォーカスできる要素
  // 先頭 = ×に変形したハンバーガー（ナビの外にあるが、メニューの一部として扱う）
  // 続き = ナビ内のリンク
  function getFocusables() {
    return [button, ...nav.querySelectorAll("a[href], button:not([disabled])")];
  }

  function openMenu() {
    nav.classList.add("is-open");
    button.setAttribute("aria-expanded", "true");
    button.setAttribute("aria-label", "メニューを閉じる");
    document.body.classList.add("is-scroll-locked"); // 背景のスクロールを止める
    // メニュー内の先頭要素 = ボタン自身。
    // Safari はクリックしてもボタンにフォーカスが乗らないため、明示的に移す
    button.focus();
  }

  function closeMenu({ returnFocus = true } = {}) {
    nav.classList.remove("is-open");
    button.setAttribute("aria-expanded", "false");
    button.setAttribute("aria-label", "メニューを開く");
    document.body.classList.remove("is-scroll-locked");
    if (returnFocus) button.focus(); // 開いたボタンへ戻す
  }

  // ハンバーガー：開いていれば閉じる、閉じていれば開く（×と兼用のため）
  button.addEventListener("click", () => {
    if (isOpen()) {
      closeMenu();
    } else {
      openMenu();
    }
  });

  // ナビ内リンクで閉じる（委譲）。PC表示では開いていないので何もしない
  nav.addEventListener("click", (e) => {
    if (!isOpen()) return;
    if (e.target.closest("a")) closeMenu();
  });

  // キー操作：Esc で閉じる／Tab をメニュー内で折り返す
  document.addEventListener("keydown", (e) => {
    if (!isOpen()) return;
    if (e.key === "Escape") {
      closeMenu();
      return;
    }
    if (e.key !== "Tab") return;
    const focusables = getFocusables();
    const first = focusables[0];
    const last = focusables[focusables.length - 1];
    const active = document.activeElement;
    if (active !== button && !nav.contains(active)) {
      // ナビの余白クリック後など、フォーカスがメニューの外にある
      e.preventDefault();
      first.focus();
    } else if (e.shiftKey && active === first) {
      e.preventDefault();
      last.focus();
    } else if (!e.shiftKey && active === last) {
      e.preventDefault();
      first.focus();
    }
  });

  // PCサイズに切り替わったら強制クローズ（ボタンは非表示になるのでフォーカスは戻さない）
  mediaQuery.addEventListener("change", (e) => {
    if (e.matches && isOpen()) closeMenu({ returnFocus: false });
  });
})();