// Print Queue behaviour. Each block only runs on the page that has its element.
(function () {
  var $ = function (s, r) { return (r || document).querySelector(s); }, $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  // Dialogs: <button data-open="id"> opens, <button data-close> closes
  $$('[data-open]').forEach(function (b) { b.addEventListener('click', function () {
    var d = document.getElementById(b.dataset.open); if (!d) return;
    $$('[data-fill]', d).forEach(function (f) { f.value = b.dataset[f.dataset.fill] || ''; });
    $$('[data-text]', d).forEach(function (t) { t.textContent = b.dataset[t.dataset.text] || ''; });
    d.showModal(); }); });
  $$('[data-close]').forEach(function (b) { b.addEventListener('click', function () { b.closest('dialog').close(); }); });
  $$('dialog').forEach(function (d) { d.addEventListener('click', function (ev) { if (ev.target === d) d.close(); }); });

  // Quick reasons fill the reject textarea
  $$('[data-reason]').forEach(function (c) { c.addEventListener('click', function () { var t = $('#reason'); t.value = c.dataset.reason; t.focus(); $$('[data-reason]').forEach(function (x) { x.classList.toggle('on', x === c); }); }); });

  // Step 1: show the chosen file and enable Next only when a file exists
  var fi = $('#doc'), next = $('#nextbtn');
  if (fi && next) {
    var has = fi.dataset.has === '1', help = $('#filehelp');
    function sync() {
      var f = fi.files && fi.files[0];
      if (f) { var ok = /\.(pdf|docx)$/i.test(f.name) && f.size <= 20 * 1048576;
        $('#fname').textContent = f.name; $('#fmeta').textContent = (f.size / 1048576).toFixed(1) + ' MB';
        $('#fcard').hidden = false; $('#pickbtn').textContent = 'Change file';
        help.textContent = ok ? '' : (f.size > 20 * 1048576 ? 'Files can be up to 20 MB. Compress the PDF or split it into parts, then choose it again.' : 'Choose a PDF or DOCX under 20 MB to continue.'); $('.drop').classList.toggle('bad', !ok); help.className = ok ? 'muted' : 'errt'; has = ok; }
      next.disabled = !has; next.classList.toggle('dis', !has);
      if (!has && !f) { help.textContent = ''; help.className = 'muted'; }
      else if (has && !f) help.textContent = ''; }
    fi.addEventListener('change', sync); sync();
  }

  // Step 2: live total from this shop's rates, copies stepper
  var f = $('#f');
  if (f && f.dataset.rates) {
    var R = JSON.parse(f.dataset.rates);
    var calc = function () {
      var g = function (n) { return (f.querySelector('[name=' + n + ']:checked') || {}).value; };
      var copies = Math.max(1, parseInt(f.copies.value) || 1), pages = +f.dataset.pages;
      var per = (g('color') === 'color' ? R.color : R.bw) + (g('paper_stock') === 'Special' ? R.special : 0);
      var bind = ({ none: 0, spiral: R.spiral, hardbound: R.hard })[g('binding')] * copies;
      var ex = $('#expl'); if (ex) ex.textContent = f.express.checked ? 'On' : 'Off'; $('#tot').textContent = '₱' + (pages * per * copies + bind + (f.express.checked ? R.express : 0)).toFixed(2);
    };
    $$('[data-step]').forEach(function (b) { b.addEventListener('click', function () {
      f.copies.value = Math.max(1, Math.min(50, (parseInt(f.copies.value) || 1) + (+b.dataset.step))); calc(); }); });
    f.addEventListener('input', calc); f.addEventListener('change', calc); calc();
  }

  // Pay page: button text follows the chosen method (cash needs no payment page)
  var pf = $('#payform');
  if (pf) {
    var upd = function () { var m = (pf.querySelector('[name=method]:checked') || {}).value, b = $('#paybtn');
      b.textContent = m === 'cash' ? 'Confirm order' : 'Pay ' + b.dataset.amount; };
    pf.addEventListener('change', upd); upd();
  }

  // Staff queue refreshes itself every 3 minutes unless a dialog is open
  if (document.body.classList.contains('refresh')) setInterval(function () { if (!document.querySelector('dialog[open]')) location.reload(); }, 180000);
})();
