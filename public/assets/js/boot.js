(function () {
  var root = document.documentElement;
  root.classList.add("js");

  if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    root.classList.add("reduced");
  }

  window.setTimeout(function () {
    if (window.__kavAnimationsReady !== true) {
      root.classList.add("motion-fallback");
    }
  }, 2800);
})();
