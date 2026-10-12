// IgnITe — shared frontend behaviour (skeleton stage, no backend calls yet)

document.addEventListener('DOMContentLoaded', function () {
  var toggleBtn = document.getElementById('sidebarToggle');
  var sidebar = document.getElementById('appSidebar');
  var backdrop = document.getElementById('sidebarBackdrop');

  function closeSidebar() {
    if (sidebar) sidebar.classList.remove('show');
    if (backdrop) backdrop.classList.remove('show');
  }

  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', function () {
      sidebar.classList.toggle('show');
      if (backdrop) backdrop.classList.toggle('show');
    });
  }
  if (backdrop) backdrop.addEventListener('click', closeSidebar);

  // Expand submenu that contains the active link
  document.querySelectorAll('.sidebar .nav-link.active').forEach(function (el) {
    var submenu = el.closest('.submenu');
    if (submenu) submenu.classList.add('show');
  });

  // Bootstrap tooltip init (if any elements use it later)
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.forEach(function (el) {
    if (window.bootstrap) new bootstrap.Tooltip(el);
  });

  /* ---------------- Public site (home / auth pages) interactions ---------------- */

  // Sticky navbar shadow on scroll
  var publicNav = document.querySelector('.public-nav');
  if (publicNav) {
    var onNavScroll = function () {
      publicNav.classList.toggle('scrolled', window.scrollY > 20);
    };
    onNavScroll();
    window.addEventListener('scroll', onNavScroll);
  }

  // Smooth scroll for in-page anchor links, closing the mobile menu after
  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    var href = link.getAttribute('href');
    if (!href || href.length < 2) return;
    var target = document.querySelector(href);
    if (!target) return;
    link.addEventListener('click', function (e) {
      e.preventDefault();
      var offset = publicNav ? publicNav.offsetHeight + 8 : 0;
      window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - offset, behavior: 'smooth' });
      var openMenu = document.querySelector('.navbar-collapse.show');
      if (openMenu && window.bootstrap) {
        bootstrap.Collapse.getOrCreateInstance(openMenu).hide();
      }
    });
  });

  // Reveal-on-scroll for elements marked with .reveal
  var revealEls = document.querySelectorAll('.reveal');
  if (revealEls.length) {
    if ('IntersectionObserver' in window) {
      var revealObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('in-view');
            revealObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15 });
      revealEls.forEach(function (el) { revealObserver.observe(el); });
    } else {
      revealEls.forEach(function (el) { el.classList.add('in-view'); });
    }
  }

  // Animated number counters for elements marked with [data-count]
  var counterEls = document.querySelectorAll('[data-count]');
  if (counterEls.length) {
    var animateCounter = function (el) {
      var target = parseFloat(el.getAttribute('data-count')) || 0;
      var prefix = el.getAttribute('data-prefix') || '';
      var suffix = el.getAttribute('data-suffix') || '';
      var duration = 1100;
      var startTime = null;
      function step(timestamp) {
        if (startTime === null) startTime = timestamp;
        var progress = Math.min((timestamp - startTime) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        var value = Math.round(eased * target);
        el.textContent = prefix + value.toLocaleString() + suffix;
        if (progress < 1) {
          window.requestAnimationFrame(step);
        } else {
          el.textContent = prefix + target.toLocaleString() + suffix;
        }
      }
      window.requestAnimationFrame(step);
    };
    if ('IntersectionObserver' in window) {
      var counted = [];
      var counterObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting && counted.indexOf(entry.target) === -1) {
            counted.push(entry.target);
            animateCounter(entry.target);
            counterObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.4 });
      counterEls.forEach(function (el) { counterObserver.observe(el); });
    } else {
      counterEls.forEach(animateCounter);
    }
  }

  // Back-to-top button
  var backToTop = document.getElementById('backToTop');
  if (backToTop) {
    window.addEventListener('scroll', function () {
      backToTop.classList.toggle('show', window.scrollY > 420);
    });
    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // Footer year
  var currentYearEl = document.getElementById('currentYear');
  if (currentYearEl) currentYearEl.textContent = new Date().getFullYear();
  document.querySelectorAll('.js-year').forEach(function (el) { el.textContent = new Date().getFullYear(); });

  // Show/hide password toggles
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    var input = document.getElementById(btn.getAttribute('data-toggle-password'));
    var icon = btn.querySelector('i');
    if (!input) return;
    btn.addEventListener('click', function () {
      var isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';
      if (icon) {
        icon.classList.toggle('bi-eye', !isHidden);
        icon.classList.toggle('bi-eye-slash', isHidden);
      }
    });
  });

  // Confirm-password match check (registration page)
  var regPassword = document.getElementById('regPassword');
  var regConfirm = document.getElementById('regConfirmPassword');
  if (regPassword && regConfirm) {
    var checkPasswordsMatch = function () {
      if (regConfirm.value !== regPassword.value) {
        regConfirm.setCustomValidity('Passwords do not match.');
      } else {
        regConfirm.setCustomValidity('');
      }
    };
    regPassword.addEventListener('input', checkPasswordsMatch);
    regConfirm.addEventListener('input', checkPasswordsMatch);
  }

  // Bootstrap-style client-side validation feedback for auth forms
  document.querySelectorAll('form.needs-validation').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
});

/* ============================================================
   Alteration-pack additions
   ============================================================ */
document.addEventListener('DOMContentLoaded', function () {

  /* ---------- Mini calendar builder ----------
     Usage: <div class="mini-cal" data-calendar data-events='{"2026-08-12":{"classes":["09:00 Combined Maths - Room 4B"],"assignments":["Assignment 3 - Data Structures"]}}'></div>
  */
  document.querySelectorAll('[data-calendar]').forEach(function (root) {
    var events = {};
    try { events = JSON.parse(root.getAttribute('data-events') || '{}'); } catch (e) { events = {}; }
    var monthOffset = 0;

    function render() {
      var base = new Date();
      var view = new Date(base.getFullYear(), base.getMonth() + monthOffset, 1);
      var year = view.getFullYear(), month = view.getMonth();
      var monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
      var firstDow = new Date(year, month, 1).getDay();
      var daysInMonth = new Date(year, month + 1, 0).getDate();
      var todayStr = base.toISOString().slice(0,10);

      var html = '<div class="cal-head">' +
        '<button type="button" class="cal-nav-btn" data-cal-prev><i class="bi bi-chevron-left"></i></button>' +
        '<span class="cal-title">' + monthNames[month] + ' ' + year + '</span>' +
        '<button type="button" class="cal-nav-btn" data-cal-next><i class="bi bi-chevron-right"></i></button>' +
        '</div><div class="cal-grid">';
      ['Su','Mo','Tu','We','Th','Fr','Sa'].forEach(function (d) { html += '<div class="cal-dow">' + d + '</div>'; });
      for (var i = 0; i < firstDow; i++) html += '<div class="cal-day empty"></div>';
      for (var d = 1; d <= daysInMonth; d++) {
        var dateStr = year + '-' + String(month + 1).padStart(2,'0') + '-' + String(d).padStart(2,'0');
        var ev = events[dateStr];
        var classes = 'cal-day';
        if (ev) {
          classes += ' has-event';
          if (ev.assignments && ev.assignments.length) classes += ' has-assignment';
        }
        if (dateStr === todayStr) classes += ' today';
        html += '<div class="' + classes + '" data-date="' + dateStr + '">' + d +
          (ev ? '<span class="cal-dot"></span>' : '') + '</div>';
      }
      html += '</div>' +
        '<div class="cal-legend"><span><i style="background:var(--amber-dark);"></i>Class</span><span><i style="background:var(--coral);"></i>Assignment due</span></div>' +
        '<div class="cal-popover" id="calPop-' + root.dataset.calId + '"></div>';
      root.innerHTML = html;

      root.querySelector('[data-cal-prev]').addEventListener('click', function () { monthOffset--; render(); });
      root.querySelector('[data-cal-next]').addEventListener('click', function () { monthOffset++; render(); });

      var pop = root.querySelector('.cal-popover');
      root.querySelectorAll('.cal-day.has-event').forEach(function (cell) {
        cell.addEventListener('mouseenter', function () { showPop(cell); });
        cell.addEventListener('click', function () { showPop(cell); });
        cell.addEventListener('mouseleave', function () { pop.classList.remove('show'); });
      });
      function showPop(cell) {
        var date = cell.getAttribute('data-date');
        var ev = events[date] || {};
        var d = new Date(date + 'T00:00:00');
        var pretty = d.toLocaleDateString(undefined, { weekday:'long', day:'numeric', month:'long' });
        var html2 = '<div class="cal-pop-title">' + pretty + '</div>';
        if (ev.classes && ev.classes.length) {
          html2 += '<div class="mb-1 text-white-50" style="font-size:.68rem;text-transform:uppercase;">Schedule</div><ul>' +
            ev.classes.map(function (c) { return '<li>' + c + '</li>'; }).join('') + '</ul>';
        }
        if (ev.assignments && ev.assignments.length) {
          html2 += '<div class="mt-2 mb-1 text-white-50" style="font-size:.68rem;text-transform:uppercase;">Assignments due</div><ul>' +
            ev.assignments.map(function (a) { return '<li>' + a + '</li>'; }).join('') + '</ul>';
        }
        pop.innerHTML = html2;
        pop.style.left = (cell.offsetLeft + cell.offsetWidth / 2) + 'px';
        pop.style.top = (cell.offsetTop + cell.offsetHeight + 4) + 'px';
        pop.classList.add('show');
      }
    }
    root.dataset.calId = Math.random().toString(36).slice(2,8);
    render();
  });

  /* ---------- Star rating (click to select, for feedback form) ---------- */
  document.querySelectorAll('.star-rating[data-star-input]').forEach(function (group) {
    var icons = group.querySelectorAll('i');
    var hidden = document.getElementById(group.getAttribute('data-star-input'));
    function setStars(n) {
      icons.forEach(function (icon, idx) {
        icon.classList.toggle('bi-star-fill', idx < n);
        icon.classList.toggle('bi-star', idx >= n);
        icon.classList.toggle('filled', idx < n);
      });
    }
    icons.forEach(function (icon, idx) {
      icon.addEventListener('click', function () {
        setStars(idx + 1);
        if (hidden) hidden.value = idx + 1;
      });
    });
  });

  /* ---------- Expandable cards (progress cards, course-progress detail) ---------- */
  document.querySelectorAll('[data-expand-target]').forEach(function (trigger) {
    trigger.addEventListener('click', function (e) {
      if (e.target.closest('a,button:not([data-expand-target])')) return;
      var target = document.getElementById(trigger.getAttribute('data-expand-target'));
      if (target) target.classList.toggle('show');
    });
  });

  /* ---------- Simple client-side card filter/search ----------
     Usage: input[data-filter-input="scope"], select[data-filter-select="scope"],
     cards: [data-filter-scope="scope"][data-filter-name][data-filter-category] */
  document.querySelectorAll('[data-filter-input]').forEach(function (input) {
    var scope = input.getAttribute('data-filter-input');
    var select = document.querySelector('[data-filter-select="' + scope + '"]');
    function apply() {
      var q = (input.value || '').toLowerCase();
      var cat = select ? select.value : '';
      document.querySelectorAll('[data-filter-scope="' + scope + '"]').forEach(function (card) {
        var name = (card.getAttribute('data-filter-name') || '').toLowerCase();
        var category = card.getAttribute('data-filter-category') || '';
        var matches = name.indexOf(q) !== -1 && (!cat || cat === 'all' || category === cat);
        card.style.display = matches ? '' : 'none';
      });
    }
    input.addEventListener('input', apply);
    if (select) select.addEventListener('change', apply);
  });

  /* ---------- Chart.js default styling hook ---------- */
  if (window.Chart) {
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.color = '#4B5768';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
  }
});

/* ============================================================
   Ignite admin UI helpers — client-side CRUD, filtering, printing
   (No backend yet: these operate on the DOM so every button in the
   admin panel is genuinely interactive and testable.)
   ============================================================ */
window.Ignite = (function () {

  function rowMatchesStatus(row, statusValue) {
    if (!statusValue || /all/i.test(statusValue)) return true;
    var rowStatus = (row.getAttribute('data-status') || '').toLowerCase();
    return rowStatus === statusValue.toLowerCase();
  }

  /**
   * Wire a search input + optional status select + optional filter button
   * to live-filter the rows of a table body.
   * opts: { searchInput, statusSelect, filterBtn, tbody, countEl }
   */
  function bindTableFilter(opts) {
    var searchInput = opts.searchInput, statusSelect = opts.statusSelect,
        filterBtn = opts.filterBtn, tbody = opts.tbody, countEl = opts.countEl;
    if (!tbody) return;

    function apply() {
      var q = (searchInput && searchInput.value ? searchInput.value : '').trim().toLowerCase();
      var statusValue = statusSelect ? statusSelect.value : '';
      var rows = tbody.querySelectorAll('tr[data-row], tr');
      var visible = 0, total = 0;
      rows.forEach(function (row) {
        if (row.hasAttribute('data-noncount')) return;
        total++;
        var text = row.textContent.toLowerCase();
        var textMatch = !q || text.indexOf(q) !== -1;
        var statusMatch = rowMatchesStatus(row, statusValue);
        var show = textMatch && statusMatch;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      if (countEl) countEl.textContent = 'Showing ' + visible + ' of ' + total + ' records';
    }

    if (searchInput) searchInput.addEventListener('input', apply);
    if (statusSelect) statusSelect.addEventListener('change', apply);
    if (filterBtn) filterBtn.addEventListener('click', function (e) { e.preventDefault(); apply(); });
    apply();
    return apply;
  }

  /**
   * Wire delete buttons (class js-delete-row) inside a tbody: confirm, then
   * remove the row and refresh the "Showing X of Y" counter.
   */
  function bindDelete(tbody, countEl, opts) {
    if (!tbody) return;
    opts = opts || {};
    tbody.addEventListener('click', function (e) {
      var btn = e.target.closest('.js-delete-row');
      if (!btn) return;
      e.preventDefault();
      var row = btn.closest('tr');
      if (!row) return;
      var label = row.getAttribute('data-row-label') || 'this record';
      if (window.confirm('Delete ' + label + '? This action cannot be undone.')) {
        row.remove();
        updateCount(tbody, countEl);
        if (opts.onDelete) opts.onDelete(row);
      }
    });
  }

  function updateCount(tbody, countEl) {
    if (!countEl) return;
    var rows = tbody.querySelectorAll('tr');
    var visible = 0, total = 0;
    rows.forEach(function (row) {
      if (row.hasAttribute('data-noncount')) return;
      total++;
      if (row.style.display !== 'none') visible++;
    });
    countEl.textContent = 'Showing ' + visible + ' of ' + total + ' records';
  }

  /** Generate a sequential-looking unique invoice number, e.g. INV-3042 */
  function generateInvoiceNumber(existingTbody, prefix) {
    prefix = prefix || 'INV';
    var max = 3000;
    if (existingTbody) {
      existingTbody.querySelectorAll('[data-invoice-no]').forEach(function (el) {
        var n = parseInt((el.getAttribute('data-invoice-no') || '').replace(/\D/g, ''), 10);
        if (!isNaN(n) && n > max) max = n;
      });
    }
    return prefix + '-' + (max + 1 + Math.floor(Math.random() * 3));
  }

  /** Open a print window containing only the given rows of a table. */
  function printRows(table, rows, title) {
    if (!rows.length) {
      window.alert('There are no paid invoices to print yet.');
      return;
    }
    var headerCells = table.querySelectorAll('thead th');
    var headerHtml = '<tr>' + Array.prototype.map.call(headerCells, function (th) {
      return '<th>' + th.textContent + '</th>';
    }).join('') + '</tr>';
    var bodyHtml = rows.map(function (row) {
      return '<tr>' + Array.prototype.map.call(row.querySelectorAll('td'), function (td) {
        return '<td>' + td.textContent.trim() + '</td>';
      }).join('') + '</tr>';
    }).join('');
    var win = window.open('', '_blank', 'width=900,height=700');
    if (!win) { window.alert('Please allow pop-ups to print invoices.'); return; }
    win.document.write(
      '<!DOCTYPE html><html><head><title>' + (title || 'Invoices') + '</title>' +
      '<style>body{font-family:Arial,sans-serif;padding:24px;color:#1F2A37;}' +
      'table{width:100%;border-collapse:collapse;} th,td{border:1px solid #ccc;padding:8px 10px;font-size:13px;text-align:left;}' +
      'th{background:#f3f1ea;} h1{font-size:18px;margin-bottom:16px;}</style></head><body>' +
      '<h1>' + (title || 'Paid Invoices') + '</h1>' +
      '<table><thead>' + headerHtml + '</thead><tbody>' + bodyHtml + '</tbody></table>' +
      '<script>window.onload=function(){window.print();};<' + '/script>' +
      '</body></html>'
    );
    win.document.close();
  }

  /** Populate a modal's form fields from a data row using data-field-* attrs. */
  function fillFormFromRow(form, row, fieldMap) {
    Object.keys(fieldMap).forEach(function (fieldName) {
      var input = form.querySelector('[name="' + fieldName + '"]');
      if (!input) return;
      var cellIndex = fieldMap[fieldName];
      var cell = row.children[cellIndex];
      input.value = cell ? cell.textContent.trim() : '';
    });
  }

  return {
    bindTableFilter: bindTableFilter,
    bindDelete: bindDelete,
    updateCount: updateCount,
    generateInvoiceNumber: generateInvoiceNumber,
    printRows: printRows,
    fillFormFromRow: fillFormFromRow
  };
})();
