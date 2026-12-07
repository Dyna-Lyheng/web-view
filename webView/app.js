/**
 * Shipping detail web view.
 *
 * Talks to the native app through NativeBridge.send(action, data):
 *   iOS (WKWebView):   userContentController.add(handler, name: "nativeBridge")
 *   Android (WebView): webView.addJavascriptInterface(obj, "AndroidBridge")  // obj.postMessage(String)
 *   React Native:      window.ReactNativeWebView.postMessage
 *   Flutter:           JavaScriptChannel named "FlutterBridge"
 * Messages are JSON strings: {"action": "...", "data": {...}}
 *
 * Actions sent: "back", "openTelegram", "openCustomerService", "copied"
 */
(function () {
  const NativeBridge = {
    send(action, data = {}) {
      const msg = JSON.stringify({ action, data });
      const w = window;
      if (w.webkit?.messageHandlers?.nativeBridge) { w.webkit.messageHandlers.nativeBridge.postMessage(msg); return true; }
      if (w.AndroidBridge) { w.AndroidBridge.postMessage(msg); return true; }
      if (w.ReactNativeWebView) { w.ReactNativeWebView.postMessage(msg); return true; }
      if (w.FlutterBridge) { w.FlutterBridge.postMessage(msg); return true; }
      console.log('[NativeBridge]', action, data);
      return false;
    },
  };
  window.NativeBridge = NativeBridge;

  // ---- Toast ----
  const toastEl = document.getElementById('toast');
  let toastTimer;
  function toast(text) {
    toastEl.textContent = text;
    toastEl.classList.remove('opacity-0', 'translate-y-2');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.add('opacity-0', 'translate-y-2'), 1800);
  }

  // ---- Copy to clipboard (with fallback for web views without the Clipboard API) ----
  async function copyText(text) {
    try {
      await navigator.clipboard.writeText(text);
      return true;
    } catch {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.cssText = 'position:fixed;opacity:0;top:0;left:0';
      document.body.appendChild(ta);
      ta.select();
      ta.setSelectionRange(0, text.length);
      const ok = document.execCommand('copy');
      ta.remove();
      return ok;
    }
  }

  document.querySelectorAll('.copy-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const value = btn.parentElement.querySelector('[data-copy-value]').textContent.trim();
      const ok = await copyText(value);
      if (ok) {
        toast('Copied');
      } else {
        // Let the native side copy if the web view blocks it
        NativeBridge.send('copy', { text: value });
        toast('Copied');
      }
    });
  });

  // ---- Warehouse dropdown ----
  const wh = document.getElementById('warehouse');
  const whToggle = document.getElementById('warehouseToggle');
  const whFields = document.getElementById('warehouseFields');
  const whTitle = document.getElementById('warehouseTitle');
  function setWarehouseOpen(open) {
    wh.dataset.open = String(open);
    // Open: "Korea Warehouse", closed: the Korean "Incheon" name
    whTitle.textContent = open ? whTitle.dataset.titleOpen : whTitle.dataset.titleClosed;
    whToggle.setAttribute('aria-expanded', String(open));
    whFields.hidden = !open;
  }
  whToggle.addEventListener('click', () => setWarehouseOpen(wh.dataset.open !== 'true'));

  // ---- Header / footer actions ----
  document.getElementById('backBtn').addEventListener('click', () => {
    if (!NativeBridge.send('back') && history.length > 1) history.back();
  });
  document.getElementById('telegramBtn').addEventListener('click', () => {
    if (!NativeBridge.send('openTelegram')) toast('Open Telegram');
  });
  document.getElementById('supportBtn').addEventListener('click', () => {
    if (!NativeBridge.send('openCustomerService')) toast('Open Customer Service');
  });
})();
