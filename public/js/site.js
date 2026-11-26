(function () {
  var $ = function (s, r) { return (r || document).querySelector(s); }, $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var nav = $('.pub-nav'), tg = $('.nav-toggle');
  if (tg) tg.addEventListener('click', function () { nav.classList.toggle('open'); });
  window.addEventListener('scroll', function () { if (nav) nav.classList.toggle('stuck', window.scrollY > 8); }, { passive: true });

  // Scroll reveal
  var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
  }, { threshold: .12 }) : null;
  $$('.reveal').forEach(function (el) { io ? io.observe(el) : el.classList.add('in'); });

  // Animated counters
  function count(el) {
    var to = +el.dataset.count, t0 = null;
    function step(t) { t0 = t0 || t; var p = Math.min((t - t0) / 1100, 1); el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }
    requestAnimationFrame(step);
  }
  var co = 'IntersectionObserver' in window ? new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { count(e.target); co.unobserve(e.target); } });
  }, { threshold: .5 }) : null;
  $$('[data-count]').forEach(function (el) { co ? co.observe(el) : (el.textContent = el.dataset.count); });

  // Tabs (modules) and stepper share the same mechanism
  $$('[data-tabgroup]').forEach(function (g) {
    var btns = $$('[data-tab]', g), panes = $$('[data-pane]', g);
    function show(k) {
      var idx = btns.findIndex(function (b) { return b.dataset.tab === k; });
      btns.forEach(function (b, i) { b.classList.toggle('on', b.dataset.tab === k); b.classList.toggle('done', g.hasAttribute('data-stepper') && i < idx); });
      panes.forEach(function (p) { p.classList.toggle('on', p.dataset.pane === k); });
    }
    btns.forEach(function (b) { b.addEventListener('click', function () { show(b.dataset.tab); }); });
    $$('[data-next]', g).forEach(function (n) { n.addEventListener('click', function () {
      var i = btns.findIndex(function (b) { return b.classList.contains('on'); }); show(btns[(i + 1) % btns.length].dataset.tab); }); });
    if (btns[0]) show(btns[0].dataset.tab);
  });

  // Role explorer
  var rd = $('#rolesData');
  if (rd) {
    var d = JSON.parse(rd.textContent), list = $('#roleList'), panel = $('#rolePanel');
    function role(name) {
      var g = d.roles[name] || [], sens = d.sensitive.indexOf(name) > -1, ro = name === 'Auditor';
      $$('button', list).forEach(function (b) { b.classList.toggle('on', b.dataset.role === name); });
      var cell = function (k, l) { var y = g.indexOf(k) > -1; return '<div class="' + (y ? 'yes' : 'no') + '">' + l + '<small>' + (y ? 'Access' : 'No access') + '</small></div>'; };
      panel.innerHTML = '<h3>' + name + '</h3><div class="rolegrid">' + cell('hrm', 'HRM') + cell('crm', 'CRM') + cell('erp', 'ERP') + cell('admin', 'Admin') + '</div>' +
        '<p style="margin:0 0 6px"><b>Salary &amp; payroll data:</b> ' + (sens ? 'visible' : 'hidden') + '</p>' +
        '<p style="margin:0 0 6px"><b>Can edit records:</b> ' + (ro ? 'No, read-only' : 'Yes, within permitted modules') + '</p>' +
        '<p style="margin:0" class="muted">Tasks, approvals, leave requests and expenses are open to every signed-in user.</p>';
    }
    $$('button', list).forEach(function (b) { b.addEventListener('click', function () { role(b.dataset.role); }); });
    role(Object.keys(d.roles)[0]);
  }

  // FAQ: one open at a time
  $$('.faq details').forEach(function (d) { d.addEventListener('toggle', function () { if (d.open) $$('.faq details').forEach(function (o) { if (o !== d) o.open = false; }); }); });
})();
