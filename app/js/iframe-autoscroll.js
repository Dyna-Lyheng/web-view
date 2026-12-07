(function () {
  "use strict";

  function toPositiveNumber(value, fallback) {
    var n = Number(value);
    return Number.isFinite(n) && n >= 0 ? n : fallback;
  }

  function easeInOutCubic(t) {
    return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
  }

  function scrollWindowTo(targetTop, durationMs) {
    var startTop =
      window.pageYOffset || document.documentElement.scrollTop || 0;
    var distance = targetTop - startTop;

    if (!durationMs || Math.abs(distance) < 1) {
      window.scrollTo(0, targetTop);
      return;
    }

    var startTime = null;

    function step(timestamp) {
      if (startTime === null) {
        startTime = timestamp;
      }

      var progress = Math.min((timestamp - startTime) / durationMs, 1);
      var nextTop = startTop + distance * easeInOutCubic(progress);

      window.scrollTo(0, nextTop);

      if (progress < 1) {
        window.requestAnimationFrame(step);
      }
    }

    window.requestAnimationFrame(step);
  }

  function scheduleScroll(section) {
  var block = section.getAttribute("data-iframe-scroll-block") || "start";

  // Wait at the upper content for 2 seconds before scrolling
  var delayMs = toPositiveNumber(
    section.getAttribute("data-iframe-scroll-delay"),
    2000,
  );

  // Smooth movement duration
  var durationMs = toPositiveNumber(
    section.getAttribute("data-iframe-scroll-duration"),
    1400,
  );

  window.setTimeout(function () {
    window.requestAnimationFrame(function () {
      var rect = section.getBoundingClientRect();
      var scrollTop =
        window.pageYOffset || document.documentElement.scrollTop || 0;

      var targetTop = scrollTop + rect.top;

      if (block === "center") {
        targetTop = targetTop - window.innerHeight / 2 + rect.height / 2;
      } else if (block === "end") {
        targetTop = targetTop - window.innerHeight + rect.height;
      }

      scrollWindowTo(Math.max(targetTop, 0), durationMs);
    });
  }, delayMs);
}

  function resolveIframe(section) {
    var selector = section.getAttribute("data-iframe-selector");

    if (selector) {
      return (
        section.querySelector(selector) || document.querySelector(selector)
      );
    }

    return section.querySelector("iframe");
  }

  function bindAutoScroll(section) {
    if (section.dataset.iframeAutoscrollBound === "1") {
      return;
    }
    section.dataset.iframeAutoscrollBound = "1";

    var iframe = resolveIframe(section);
    if (!iframe) return;

    var didScroll = false;

    function runOnce() {
      if (didScroll) return;
      didScroll = true;
      scheduleScroll(section);
    }

    iframe.addEventListener("load", runOnce, { once: true });
    window.addEventListener("load", runOnce, { once: true });

    // Fallback for cached/fast-load iframes.
    window.setTimeout(runOnce, 500);
  }

  function initIframeAutoScroll(root) {
    var scope = root || document;
    var sections = scope.querySelectorAll("[data-iframe-autoscroll]");

    sections.forEach(bindAutoScroll);
  }

  if (document.readyState === "loading") {
    document.addEventListener(
      "DOMContentLoaded",
      function () {
        initIframeAutoScroll(document);
      },
      { once: true },
    );
  } else {
    initIframeAutoScroll(document);
  }

  window.initIframeAutoScroll = initIframeAutoScroll;
})();