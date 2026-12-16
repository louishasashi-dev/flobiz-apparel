(function () {
  function digits(v) { return String(v || '').replace(/\D+/g, ''); }
  function fmt(d) { return d.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
  function caret(formatted, n) {
    if (n <= 0) return 0;
    var c = 0;
    for (var i = 0; i < formatted.length; i++) { if (/\d/.test(formatted[i])) c++; if (c >= n) return i + 1; }
    return formatted.length;
  }
  function formatInput(el) {
    if (!el || !el.matches || !el.matches('input[data-rupiah]')) return;
    var raw = el.value, start = el.selectionStart || 0;
    var before = digits(raw.slice(0, start)).length;
    var d = digits(raw);
    el.value = d ? fmt(d) : '';
    try { var p = caret(el.value, before); el.setSelectionRange(p, p); } catch (e) {}
  }
  function formatAll(root) {
    var ctx = root && root.querySelectorAll ? root : document;
    var list = ctx.querySelectorAll('input[data-rupiah]');
    for (var i = 0; i < list.length; i++) formatInput(list[i]);
  }
  document.addEventListener('input', function (e) {
    var t = e.target;
    if (t && t.matches && t.matches('input[data-rupiah]')) formatInput(t);
  }, true);
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || !form.querySelectorAll) return;
    var els = form.querySelectorAll('input[data-rupiah]');
    if (!els.length) return;
    for (var i = 0; i < els.length; i++) { els[i].dataset.rupiahDisplay = els[i].value; els[i].value = digits(els[i].value); }
    setTimeout(function () {
      for (var j = 0; j < els.length; j++) {
        if (els[j].dataset.rupiahDisplay !== undefined) { els[j].value = els[j].dataset.rupiahDisplay; delete els[j].dataset.rupiahDisplay; }
      }
    }, 0);
  }, true);
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { formatAll(document); });
  else formatAll(document);
  if (window.MutationObserver) {
    new MutationObserver(function (ms) {
      for (var i = 0; i < ms.length; i++) {
        var nodes = ms[i].addedNodes || [];
        for (var k = 0; k < nodes.length; k++) {
          var n = nodes[k];
          if (!n || n.nodeType !== 1) continue;
          if (n.matches && n.matches('input[data-rupiah]')) formatInput(n);
          if (n.querySelectorAll) formatAll(n);
        }
      }
    }).observe(document.documentElement, { childList: true, subtree: true });
  }
})();
