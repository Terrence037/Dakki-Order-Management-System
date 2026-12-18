/**
 * Dakki-Order-Management-System Frontend Controller
 * Expects window.DAKKI_BOOT to be injected by index.blade.php
 */
const {
  products: PRODUCTS,
  dealers: DEALERS,
  orders: ORDERS,
  dashOrders: LIVE_DASH_ORDERS,
  existingPoNums: EXISTING_PO_NUMS,
  baseOrdersUrl: BASE_ORDERS_URL,
  createdOrderId: CREATED_ORDER_ID,
} = window.DAKKI_BOOT;

let draftLines = [];
let registeredProduct = null;
let selectedDraftIdx = null;
let selectedProductId = null;
let selectedOrderId = null;
let selectedCompletedId = null;
let lastCompletedRows = [];
let selectedReportOrderId = null;
let lastReportData = { columns: [], rows: [], mode: 'PO' };

/* ---------------------------------------------------------
   1. NAVIGATION & FORMATTING HELPERS
   --------------------------------------------------------- */
function switchTab(tabId) {
  document.querySelectorAll('.tab-btn[data-tab]').forEach(b => b.classList.toggle('active', b.dataset.tab === tabId));
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.toggle('active', p.id === 'tab-' + tabId));
}

document.querySelectorAll('.tab-btn[data-tab]').forEach(btn => {
  btn.addEventListener('click', () => switchTab(btn.dataset.tab));
});

function esc(s) {
  return String(s ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function php(v) {
  return '₱' + Number(v || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function phpShort(v) {
  if (v >= 1000000) return '₱' + (v / 1000000).toFixed(2) + 'M';
  if (v >= 1000) return '₱' + Math.round(v / 1000) + 'k';
  return '₱' + Math.round(v);
}

function goOrdersFilter(statusVal) {
  switchTab('orders');
  document.getElementById('order-status-filter').value = statusVal;
  filterOrders();
}

function drillToCategory(cat) {
  switchTab('catalog');
  document.getElementById('cat-search').value = cat;
  document.querySelectorAll('.cat-row').forEach(r => {
    r.style.display = r.dataset.search.includes(cat.toLowerCase()) ? '' : 'none';
  });
}

function closeModal(id) {
  document.getElementById(id).classList.remove('open');
}

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    const open = [...document.querySelectorAll('.modal-backdrop.open')];
    if (open.length) open[open.length - 1].classList.remove('open');
  }
});

/* ---------------------------------------------------------
   2. TABLE SEARCH FILTERS (ACTIVE ORDERS, CATALOG, DEALERS)
   --------------------------------------------------------- */
function filterOrders() {
  const q = document.getElementById('order-search').value.toLowerCase();
  const st = document.getElementById('order-status-filter').value;
  document.querySelectorAll('.order-row').forEach(r => {
    const rowSt = r.dataset.status;
    const matchSt = st === 'ALL' || (st === 'PENDING' ? (rowSt === 'Unserved' || rowSt === 'Partial') : rowSt === st);
    const matchQ = !q || r.textContent.toLowerCase().includes(q);
    r.style.display = (matchSt && matchQ) ? '' : 'none';
  });
}

document.getElementById('order-search').addEventListener('input', filterOrders);
document.getElementById('order-status-filter').addEventListener('change', filterOrders);

document.getElementById('cat-search').addEventListener('input', e => {
  const q = e.target.value.toLowerCase();
  document.querySelectorAll('.cat-row').forEach(r => {
    r.style.display = r.dataset.search.includes(q) ? '' : 'none';
  });
});

document.getElementById('dealer-tab-search').addEventListener('input', e => {
  const q = e.target.value.toLowerCase();
  document.querySelectorAll('.dealer-tab-row').forEach(r => {
    r.style.display = r.dataset.search.includes(q) ? '' : 'none';
  });
});

/* ---------------------------------------------------------
   3. DASHBOARD ENGINE (100% MYSQL-DRIVEN)
   --------------------------------------------------------- */
['dash-month', 'dash-region', 'dash-courier', 'dash-target'].forEach(id => {
  document.getElementById(id).addEventListener('change', renderDashboard);
  document.getElementById(id).addEventListener('input', renderDashboard);
});

function populateDashMonths() {
  const sel = document.getElementById('dash-month');
  const cur = sel.value || 'ALL';
  const months = [...new Set(LIVE_DASH_ORDERS.filter(o => !o.is_cancelled).map(o => o.month))].sort();
  sel.innerHTML = `<option value="ALL">All Months (${months.length})</option>` + months.map(m => `<option value="${m}">${m}</option>`).join('');
  sel.value = months.includes(cur) ? cur : 'ALL';
}

function resetDashFilters() {
  document.getElementById('dash-month').value = 'ALL';
  document.getElementById('dash-region').value = 'ALL';
  document.getElementById('dash-courier').value = 'ALL';
  document.getElementById('dash-target').value = 650000;
  renderDashboard();
}

function renderDashboard() {
  populateDashMonths();
  const fMonth = document.getElementById('dash-month').value;
  const fReg = document.getElementById('dash-region').value;
  const fCour = document.getElementById('dash-courier').value;
  const monthlyTarget = Math.max(1, Number(document.getElementById('dash-target').value || 650000));

  const filtered = LIVE_DASH_ORDERS.filter(o => {
    if (o.is_cancelled) return false;
    if (fMonth !== 'ALL' && o.month !== fMonth) return false;
    if (fReg !== 'ALL' && o.region !== fReg) return false;
    if (fCour !== 'ALL' && o.courier !== fCour) return false;
    return true;
  });

  let net = 0, served = 0, unserved = 0, sfSum = 0, sfNetSum = 0;
  filtered.forEach(o => {
    net += o.net; served += o.served; unserved += o.unserved;
    if (o.sf > 0) { sfSum += o.sf; sfNetSum += o.net; }
  });

  const pos = filtered.length;
  const fulfillPct = net > 0 ? (served / net) * 100 : 0;
  const sfPct = sfNetSum > 0 ? (sfSum / sfNetSum) * 100 : 0;
  const pendingJoCount = filtered.filter(o => !o.jo_number).length;
  const zeroPriceItems = PRODUCTS.filter(p => Number(p.wholesale_price) <= 0);
  const codedCount = PRODUCTS.filter(p => Boolean(p.code)).length;
  const uncodedCount = PRODUCTS.length - codedCount;
  const activeMonths = fMonth === 'ALL' ? Math.max(1, new Set(filtered.map(o => o.month)).size) : 1;
  const targetNet = monthlyTarget * activeMonths;
  const targetPct = targetNet > 0 ? (net / targetNet) * 100 : 0;

  const netSig = pos === 0 ? 'amber' : (targetPct >= 95 ? 'green' : targetPct >= 70 ? 'amber' : 'red');
  const fulSig = pos === 0 ? 'amber' : (fulfillPct >= 85 ? 'green' : fulfillPct >= 70 ? 'amber' : 'red');
  const unservSig = unserved <= 50000 ? 'green' : unserved <= 150000 ? 'amber' : 'red';
  const joSig = pendingJoCount === 0 ? 'green' : pendingJoCount <= 3 ? 'amber' : 'red';
  const sfSig = sfNetSum === 0 ? 'green' : sfPct <= 10 ? 'green' : sfPct <= 13 ? 'amber' : 'red';
  const invSig = zeroPriceItems.length === 0 ? 'green' : 'amber';

  const kpis = [
    { label: 'Net Booked Sales', val: php(net), pill: `${targetPct.toFixed(0)}% of Target`, sig: netSig, sub: `Target: ${phpShort(targetNet)} (${pos} POs)`, hint: 'All Records', onClick: `switchTab('reports')` },
    { label: 'Fulfillment Rate', val: `${fulfillPct.toFixed(1)}%`, pill: fulSig === 'green' ? 'On Track ≥85%' : fulSig === 'amber' ? 'Watch 70–84%' : 'Critical <70%', sig: fulSig, sub: `Served: ${php(served)}`, hint: 'Completed Table', onClick: `switchTab('completed')` },
    { label: 'Unserved Backlog', val: php(unserved), pill: unservSig === 'green' ? 'Healthy ≤₱50k' : unservSig === 'amber' ? 'Moderate' : 'High >₱150k', sig: unservSig, sub: 'Awaiting Main Office fulfillment', hint: 'Active Orders', onClick: `goOrdersFilter('PENDING')` },
    { label: 'Awaiting Main Office JO#', val: `${pendingJoCount}`, pill: joSig === 'green' ? 'All Assigned' : `${pendingJoCount} Pending`, sig: joSig, sub: 'POs without JO# / Shipped date', hint: 'Update JO#', onClick: `goOrdersFilter('PENDING')` },
    { label: 'Shipping Cost Ratio (SF)', val: sfNetSum > 0 ? `${sfPct.toFixed(1)}%` : 'N/A', pill: sfNetSum === 0 ? 'No SF' : (sfSig === 'green' ? 'Healthy ≤10%' : sfSig === 'amber' ? 'Elevated' : 'High >13%'), sig: sfSig, sub: `Total SF: ${php(sfSum)}`, hint: 'Check Reports', onClick: `switchTab('reports')` },
    { label: 'Catalog & Dealers', val: `${PRODUCTS.length} / ${DEALERS.length}`, pill: zeroPriceItems.length ? `${zeroPriceItems.length} Unpriced` : 'All Priced', sig: invSig, sub: `${codedCount} coded • ${uncodedCount} uncoded`, hint: 'Open Inventory', onClick: `switchTab('catalog')` }
  ];

  document.getElementById('dash-kpi-grid').innerHTML = kpis.map(k => `
    <button type="button" class="kpi-card sig-${k.sig}" onclick="${k.onClick}">
      <div>
        <div class="kpi-top"><span class="kpi-label">${k.label}</span><span class="kpi-pill pill-${k.sig}">${k.pill}</span></div>
        <div class="kpi-val">${k.val}</div>
        <div class="kpi-sub">${k.sub}</div>
      </div>
      <div class="kpi-hint"><span>Drill-down</span><span>${k.hint} →</span></div>
    </button>
  `).join('');

  renderTrendChart(fReg, fCour, monthlyTarget);
  renderCategoryBars();
  renderAlerts(pos, fulfillPct, unserved, pendingJoCount, sfPct, sfNetSum, zeroPriceItems);
  renderRecentLiveTable(filtered);
}

function renderTrendChart(fReg, fCour, monthlyTarget) {
  const byMonth = {};
  LIVE_DASH_ORDERS.filter(o => !o.is_cancelled && (fReg === 'ALL' || o.region === fReg) && (fCour === 'ALL' || o.courier === fCour))
    .forEach(o => {
      if (!byMonth[o.month]) byMonth[o.month] = { month: o.month, net: 0, served: 0 };
      byMonth[o.month].net += o.net; byMonth[o.month].served += o.served;
    });
  const series = Object.values(byMonth).sort((a, b) => a.month.localeCompare(b.month));
  if (!series.length) {
    document.getElementById('dash-trend-svg').innerHTML = `<div style="height:210px;display:flex;align-items:center;justify-content:center;color:var(--muted);border:1.5px dashed var(--border);border-radius:8px;">No orders in MySQL yet for this filter.</div>`;
    return;
  }

  const maxVal = Math.max(monthlyTarget * 1.1, ...series.map(s => s.net), 10000);
  const W = 600, H = 225, padL = 56, padR = 20, padT = 26, padB = 34;
  const plotW = W - padL - padR, plotH = H - padT - padB;
  const y = v => padT + plotH - (v / maxVal) * plotH;
  const stepX = plotW / series.length;

  let gridHtml = '';
  [0, 0.25, 0.5, 0.75, 1].forEach(r => {
    const val = maxVal * r, yy = y(val);
    gridHtml += `<line x1="${padL}" y1="${yy}" x2="${W - padR}" y2="${yy}" stroke="#e2e8f0" stroke-width="1"/>`;
    gridHtml += `<text x="${padL - 8}" y="${yy + 4}" text-anchor="end" font-size="10.5" fill="#64748b">${phpShort(val)}</text>`;
  });
  const targetY = y(monthlyTarget);
  gridHtml += `<line x1="${padL}" y1="${targetY}" x2="${W - padR}" y2="${targetY}" stroke="#e11d48" stroke-dasharray="5,4" stroke-width="1.5"/>`;

  let barsHtml = '', linePts = [], servedPts = [], labelsHtml = '';
  series.forEach((s, i) => {
    const cx = padL + stepX * i + stepX / 2;
    const bw = Math.min(26, Math.max(12, stepX * 0.24));
    const yNet = y(s.net), ySrv = y(s.served);
    linePts.push(`${cx},${yNet}`); servedPts.push(`${cx},${ySrv}`);
    barsHtml += `<rect x="${cx - bw - 2}" y="${yNet}" width="${bw}" height="${Math.max(2, padT + plotH - yNet)}" rx="4" fill="#16134a" opacity="0.88"><title>${s.month} Net: ${php(s.net)}</title></rect>`;
    barsHtml += `<rect x="${cx + 2}" y="${ySrv}" width="${bw}" height="${Math.max(2, padT + plotH - ySrv)}" rx="4" fill="#29abe2"><title>${s.month} Served: ${php(s.served)}</title></rect>`;
    barsHtml += `<text x="${cx}" y="${Math.min(yNet, ySrv) - 6}" text-anchor="middle" font-size="10.5" font-weight="700" fill="#0f172a">${phpShort(s.net)}</text>`;
    labelsHtml += `<text x="${cx}" y="${H - 10}" text-anchor="middle" font-size="11.5" font-weight="700" fill="#334155">${s.month}</text>`;
  });
  document.getElementById('dash-trend-svg').innerHTML = `<svg viewBox="0 0 ${W} ${H}" width="100%" height="100%" style="max-height:245px;display:block;">${gridHtml}${barsHtml}${series.length > 1 ? `<polyline fill="none" stroke="#16134a" stroke-width="2" points="${linePts.join(' ')}" opacity="0.5"/><polyline fill="none" stroke="#0284c7" stroke-width="2" points="${servedPts.join(' ')}" opacity="0.8"/>` : ''}${labelsHtml}</svg>`;
}

function renderCategoryBars() {
  const counts = {};
  PRODUCTS.forEach(p => { counts[p.category] = (counts[p.category] || 0) + 1; });
  const sorted = Object.entries(counts).sort((a, b) => b[1] - a[1]);
  const max = sorted.length ? sorted[0][1] : 1;
  document.getElementById('dash-cat-bars').innerHTML = sorted.map(([cat, cnt]) => {
    const pct = Math.round((cnt / max) * 100);
    return `<div class="bar-row" onclick="drillToCategory('${esc(cat)}')"><div class="bar-head"><strong>${esc(cat)}</strong><span>${cnt} SKUs</span></div><div class="bar-track"><div class="bar-fill" style="width:${pct}%;"></div></div></div>`;
  }).join('');
}

function renderAlerts(pos, fulfillPct, unserved, pendingJoCount, sfPct, sfNetSum, zeroPriceItems) {
  const alerts = [];
  if (pos === 0) {
    alerts.push({ cls: 'a-amber', text: `<strong>No Orders in Database Yet:</strong> Import CSV or create a new PO.`, btn: 'Import CSV', act: `document.getElementById('modal-import').classList.add('open')` });
  } else {
    if (unserved > 150000) alerts.push({ cls: 'a-red', text: `<strong>High Unserved Backlog (${php(unserved)}):</strong> Exceeds ₱150k threshold.`, btn: 'Active Orders', act: `goOrdersFilter('PENDING')` });
    else if (unserved > 50000) alerts.push({ cls: 'a-amber', text: `<strong>Moderate Backlog (${php(unserved)}):</strong> Follow up with Main Office.`, btn: 'Active Orders', act: `goOrdersFilter('PENDING')` });
    else alerts.push({ cls: 'a-green', text: `<strong>Unserved Backlog Healthy (${php(unserved)}):</strong> Within ₱50k limit.`, btn: 'Orders', act: `switchTab('orders')` });

    if (fulfillPct < 70) alerts.push({ cls: 'a-red', text: `<strong>Fulfillment Below 70% (${fulfillPct.toFixed(1)}%):</strong> Target is ≥85%.`, btn: 'Inspect', act: `goOrdersFilter('PENDING')` });
    else if (fulfillPct < 85) alerts.push({ cls: 'a-amber', text: `<strong>Fulfillment Watch (${fulfillPct.toFixed(1)}%):</strong> Below 85% target.`, btn: 'Inspect', act: `goOrdersFilter('PENDING')` });
  }
  if (pendingJoCount > 0) alerts.push({ cls: 'a-amber', text: `<strong>${pendingJoCount} PO(s) Awaiting JO #:</strong> Enter Main Office JO# & Date Shipped.`, btn: 'Update JO#', act: `goOrdersFilter('PENDING')` });
  if (sfNetSum > 0 && sfPct > 13) alerts.push({ cls: 'a-red', text: `<strong>High Shipping Ratio (${sfPct.toFixed(1)}%):</strong> Check SPX vs J&amp;T selection.`, btn: 'Reports', act: `switchTab('reports')` });
  if (zeroPriceItems.length > 0) alerts.push({ cls: 'a-amber', text: `<strong>${zeroPriceItems.length} Unpriced Inventory Item(s):</strong> Ancillary items still set to ₱0.00.`, btn: 'Set Prices', act: `drillToCategory('Uncoded / Other')` });

  document.getElementById('dash-alerts').innerHTML = alerts.map(a => `<div class="alert-item ${a.cls}"><span>${a.text}</span><button type="button" class="btn btn-ghost btn-sm" onclick="${a.act}">${a.btn} →</button></div>`).join('');
}

function renderRecentLiveTable(filteredLive) {
  const tbody = document.getElementById('dash-recent-tbody');
  if (!filteredLive.length) {
    tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;color:var(--muted);padding:16px;">No orders in MySQL yet.</td></tr>`;
    return;
  }
  tbody.innerHTML = filteredLive.slice(0, 8).map(o => {
    const bCls = o.status === 'Served' ? 'b-served' : o.status === 'Partial' ? 'b-partial' : 'b-unserved';
    return `<tr class="selectable" onclick="openPoModalById(${o.id})"><td><span class="po-sky">${esc(o.po_control_no)}</span></td><td><strong>${esc(o.dealer_name)}</strong></td><td>${o.jo_number ? esc(o.jo_number) : '<span class="badge b-pending">Pending</span>'}</td><td class="num">${php(o.net)}</td><td class="num" style="color:${o.unserved > 0 ? 'var(--danger)' : 'var(--success)'};font-weight:700;">${php(o.unserved)}</td><td><span class="badge ${bCls}">${o.status}</span></td></tr>`;
  }).join('');
}

/* ---------------------------------------------------------
   4. COMPLETED TRANSACTIONS (INVENTORY-STYLE TABLE)
   --------------------------------------------------------- */
const COMP_SCHEMA = [
  { key: 'po_control_no', label: 'PO Control #', default: true },
  { key: 'order_date', label: 'PO Date', default: true },
  { key: 'jo_number', label: 'JO #', default: true },
  { key: 'jo_date', label: 'JO Date', default: true },
  { key: 'date_shipped', label: 'Date Shipped', default: true },
  { key: 'dealer_name', label: 'Dealer', default: true },
  { key: 'city', label: 'City', default: true },
  { key: 'courier', label: 'Courier', default: true },
  { key: 'qty', label: 'Qty', num: true, default: true },
  { key: 'gross', label: 'Gross', num: true, money: true, default: false },
  { key: 'house_net', label: 'House Net', num: true, money: true, default: true },
  { key: 'outside_net', label: 'Outside Net', num: true, money: true, default: true },
  { key: 'net', label: 'Total Net', num: true, money: true, default: false },
  { key: 'served', label: 'Served Net', num: true, money: true, default: true },
  { key: 'sf', label: 'SF', num: true, money: true, default: true },
  { key: 'bank_name', label: 'Bank', default: true },
  { key: 'cheque_no', label: 'Cheque #', default: true },
  { key: 'due_date', label: 'Due Date', default: false },
  { key: 'remarks', label: 'Remarks', default: false },
  { key: 'status', label: 'Status', default: true },
];
let ACTIVE_COMP_COLS = COMP_SCHEMA.filter(c => c.default).map(c => c.key);

['comp-from', 'comp-to', 'comp-brand', 'comp-search'].forEach(id => {
  document.getElementById(id).addEventListener('change', renderCompletedTable);
  document.getElementById(id).addEventListener('input', renderCompletedTable);
});

function toggleCompCols() {
  const p = document.getElementById('comp-col-panel');
  p.style.display = p.style.display === 'none' ? 'block' : 'none';
  renderCompColCheckboxes();
}

function renderCompColCheckboxes() {
  document.getElementById('comp-col-checkboxes').innerHTML = COMP_SCHEMA.map(c => `<label class="col-chip"><input type="checkbox" ${ACTIVE_COMP_COLS.includes(c.key) ? 'checked' : ''} onchange="toggleCompCol('${c.key}', this.checked)" /><span>${esc(c.label)}</span></label>`).join('');
}

function toggleCompCol(key, checked) {
  const set = new Set(ACTIVE_COMP_COLS);
  if (checked) set.add(key); else if (set.size > 1) set.delete(key);
  ACTIVE_COMP_COLS = COMP_SCHEMA.filter(c => set.has(c.key)).map(c => c.key);
  renderCompColCheckboxes();
  renderCompletedTable();
}

function applyCompPreset(preset) {
  if (preset === 'all') ACTIVE_COMP_COLS = COMP_SCHEMA.map(c => c.key);
  else if (preset === 'accounting') ACTIVE_COMP_COLS = ['po_control_no','order_date','dealer_name','gross','house_net','outside_net','served','sf','bank_name','cheque_no','due_date','status'];
  else ACTIVE_COMP_COLS = COMP_SCHEMA.filter(c => c.default).map(c => c.key);
  renderCompColCheckboxes();
  renderCompletedTable();
}

function resetCompletedFilters() {
  document.getElementById('comp-from').value = '';
  document.getElementById('comp-to').value = '';
  document.getElementById('comp-brand').value = 'ALL';
  document.getElementById('comp-search').value = '';
  renderCompletedTable();
}

function renderCompletedTable() {
  const from = document.getElementById('comp-from').value;
  const to = document.getElementById('comp-to').value;
  const brand = document.getElementById('comp-brand').value;
  const q = document.getElementById('comp-search').value.trim().toLowerCase();

  const list = LIVE_DASH_ORDERS.filter(o => {
    if (o.is_cancelled || o.status !== 'Served') return false;
    if (from && o.order_date < from) return false;
    if (to && o.order_date > to) return false;
    if (brand === 'house' && o.house_net <= 0) return false;
    if (brand === 'outside' && o.outside_net <= 0) return false;
    if (q) {
      const hay = (o.po_control_no + ' ' + (o.jo_number || '') + ' ' + o.dealer_name + ' ' + (o.city || '') + ' ' + (o.bank_name || '') + ' ' + (o.cheque_no || '') + ' ' + o.courier).toLowerCase();
      if (!hay.includes(q)) return false;
    }
    return true;
  });

  lastCompletedRows = list;
  const cols = COMP_SCHEMA.filter(c => ACTIVE_COMP_COLS.includes(c.key));
  document.getElementById('completed-thead').innerHTML = `<tr>${cols.map(c => `<th class="${c.num ? 'num' : ''}">${esc(c.label)}</th>`).join('')}</tr>`;

  const tbody = document.getElementById('completed-tbody');
  const tfoot = document.getElementById('completed-tfoot');
  if (!list.length) {
    tbody.innerHTML = `<tr><td colspan="${cols.length}" style="text-align:center;color:var(--muted);padding:24px;">No completed transactions match the current filter.</td></tr>`;
    tfoot.innerHTML = '';
    selectedCompletedId = null;
    updateCompletedSelectionBar();
    return;
  }

  tbody.innerHTML = list.map(o => {
    const selCls = o.id === selectedCompletedId ? 'selected' : '';
    const tds = cols.map(c => {
      const v = o[c.key];
      if (c.key === 'po_control_no') return `<td><span class="po-sky">${esc(v)}</span></td>`;
      if (c.key === 'jo_number') return `<td>${v ? `<strong>${esc(v)}</strong>` : '<span class="badge b-pending">Pending</span>'}</td>`;
      if (c.key === 'dealer_name') return `<td><strong>${esc(v)}</strong></td>`;
      if (c.key === 'status') return `<td><span class="badge b-served">Served</span></td>`;
      if (c.key === 'house_net') return `<td class="num" style="color:var(--dakki-cyan-text);font-weight:700;">${php(v)}</td>`;
      if (c.key === 'outside_net') return `<td class="num" style="color:var(--dakki-red);font-weight:700;">${php(v)}</td>`;
      if (c.key === 'served') return `<td class="num" style="color:var(--success);font-weight:800;">${php(v)}</td>`;
      if (c.money) return `<td class="num">${php(v)}</td>`;
      if (c.num) return `<td class="num">${esc(v ?? 0)}</td>`;
      return `<td>${esc(v || '—')}</td>`;
    }).join('');
    return `<tr class="selectable ${selCls}" onclick="selectCompletedRow(${o.id}, this)" ondblclick="selectCompletedRow(${o.id}, this); viewSelectedCompleted();">${tds}</tr>`;
  }).join('');

  const sumKeys = ['qty', 'gross', 'house_net', 'outside_net', 'net', 'served', 'sf'];
  tfoot.innerHTML = `<tr style="background:#f0f9ff; font-weight:800; color:var(--dakki-navy);">
    ${cols.map((c, idx) => {
      if (idx === 0) return `<td>TOTAL (${list.length})</td>`;
      if (!sumKeys.includes(c.key)) return `<td></td>`;
      const tot = list.reduce((s, o) => s + Number(o[c.key] || 0), 0);
      return `<td class="num">${c.money ? php(tot) : tot.toLocaleString('en-PH')}</td>`;
    }).join('')}
  </tr>`;
  updateCompletedSelectionBar();
}

function selectCompletedRow(id, tr) {
  selectedCompletedId = id;
  document.querySelectorAll('#completed-tbody tr.selectable').forEach(r => r.classList.remove('selected'));
  if (tr) tr.classList.add('selected');
  updateCompletedSelectionBar();
}

function updateCompletedSelectionBar() {
  const o = ORDERS.find(x => x.id === selectedCompletedId);
  const ctrl = o ? (o.po_control_no || (o.city ? o.city + ' - ' + o.po_number : o.po_number)) : '';
  document.getElementById('comp-selected-label').textContent = o ? `${ctrl} — ${o.dealer_name_snapshot}` : 'None (click a row to select)';
  document.getElementById('btn-comp-view').disabled = !o;
  document.getElementById('btn-comp-edit').disabled = !o;
}

function viewSelectedCompleted() { const o = ORDERS.find(x => x.id === selectedCompletedId); if (o) openPoModal(o); }
function editSelectedCompleted() { if (!selectedCompletedId) return; selectedOrderId = selectedCompletedId; openFulfillmentModal(); }

function exportCompletedCSV() {
  if (!lastCompletedRows.length) return alert('No completed rows to export.');
  const cols = COMP_SCHEMA.filter(c => ACTIVE_COMP_COLS.includes(c.key));
  const csvEsc = v => `"${String(v ?? '').replace(/"/g, '""')}"`;
  const lines = [cols.map(c => csvEsc(c.label)).join(',')];
  lastCompletedRows.forEach(o => lines.push(cols.map(c => csvEsc(c.money ? Number(o[c.key] || 0).toFixed(2) : (o[c.key] ?? ''))).join(',')));
  const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
  const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = `dakki_completed_transactions_${new Date().toISOString().slice(0,10)}.csv`; a.click(); URL.revokeObjectURL(a.href);
}

function printCompletedTable() {
  document.body.classList.add('printing-completed');
  window.print();
  setTimeout(() => document.body.classList.remove('printing-completed'), 300);
}

/* ---------------------------------------------------------
   5. CUSTOM REPORTS & CSV BUILDER
   --------------------------------------------------------- */
const REPORT_SCHEMAS = {
  PO: [
    { key: 'order_date', label: 'PO Date', default: true },
    { key: 'po_control_no', label: 'PO Control #', default: true },
    { key: 'jo_number', label: 'JO #', default: true },
    { key: 'jo_date', label: 'JO Date', default: false },
    { key: 'date_shipped', label: 'Date Shipped', default: true },
    { key: 'dealer_name', label: 'Dealer', default: true },
    { key: 'city', label: 'City', default: false },
    { key: 'courier', label: 'Courier', default: false },
    { key: 'qty', label: 'Qty', num: true, default: true },
    { key: 'gross', label: 'Gross', num: true, money: true, default: false },
    { key: 'house_net', label: 'House Brand Net', num: true, money: true, default: true },
    { key: 'outside_net', label: 'Outside Brand Net', num: true, money: true, default: true },
    { key: 'net', label: 'Total Net', num: true, money: true, default: true },
    { key: 'served', label: 'Served Net', num: true, money: true, default: true },
    { key: 'unserved', label: 'Unserved', num: true, money: true, default: true },
    { key: 'sf', label: 'SF', num: true, money: true, default: false },
    { key: 'bank_name', label: 'Bank', default: false },
    { key: 'cheque_no', label: 'Cheque #', default: false },
    { key: 'due_date', label: 'Due Date', default: false },
    { key: 'status', label: 'Status', default: true },
    { key: 'remarks', label: 'Remarks', default: false },
  ],
  ITEMS: [
    { key: 'order_date', label: 'PO Date', default: true },
    { key: 'po_control_no', label: 'PO Control #', default: true },
    { key: 'jo_number', label: 'JO #', default: false },
    { key: 'dealer_name', label: 'Dealer', default: true },
    { key: 'brand_label', label: 'Brand Type', default: true },
    { key: 'code', label: 'Code / SKU', default: true },
    { key: 'name', label: 'Item Description', default: true },
    { key: 'size', label: 'Size', default: true },
    { key: 'qty', label: 'Qty', num: true, default: true },
    { key: 'ws', label: 'Wholesale', num: true, money: true, default: true },
    { key: 'gross', label: 'Gross', num: true, money: true, default: false },
    { key: 'disc', label: 'Disc %', num: true, default: false },
    { key: 'net', label: 'Net Total', num: true, money: true, default: true },
    { key: 'status', label: 'PO Status', default: true },
  ],
  BRAND: [
    { key: 'brand_label', label: 'Brand Type', default: true },
    { key: 'po_count', label: 'PO Count', num: true, default: true },
    { key: 'line_count', label: 'Line Items', num: true, default: true },
    { key: 'qty', label: 'Total Qty', num: true, default: true },
    { key: 'gross', label: 'Gross Amount', num: true, money: true, default: true },
    { key: 'net', label: 'Net Amount', num: true, money: true, default: true },
    { key: 'share', label: '% Share of Net', num: true, default: true },
  ],
  DEALER: [
    { key: 'dealer_name', label: 'Dealer Name', default: true },
    { key: 'city', label: 'City', default: true },
    { key: 'po_count', label: 'PO Count', num: true, default: true },
    { key: 'qty', label: 'Total Qty', num: true, default: true },
    { key: 'house_net', label: 'House Brand Net', num: true, money: true, default: true },
    { key: 'outside_net', label: 'Outside Brand Net', num: true, money: true, default: true },
    { key: 'net', label: 'Total Net', num: true, money: true, default: true },
    { key: 'served', label: 'Served Net', num: true, money: true, default: true },
    { key: 'unserved', label: 'Unserved', num: true, money: true, default: true },
  ],
  MONTH: [
    { key: 'month', label: 'Month', default: true },
    { key: 'po_count', label: 'PO Count', num: true, default: true },
    { key: 'qty', label: 'Total Qty', num: true, default: true },
    { key: 'gross', label: 'Gross Amount', num: true, money: true, default: true },
    { key: 'house_net', label: 'House Brand Net', num: true, money: true, default: true },
    { key: 'outside_net', label: 'Outside Brand Net', num: true, money: true, default: true },
    { key: 'net', label: 'Total Net', num: true, money: true, default: true },
    { key: 'served', label: 'Served Net', num: true, money: true, default: true },
    { key: 'unserved', label: 'Unserved', num: true, money: true, default: true },
    { key: 'fulfill_pct', label: 'Fulfillment %', num: true, default: true },
  ],
};
const ACTIVE_COLS = {};
Object.keys(REPORT_SCHEMAS).forEach(m => { ACTIVE_COLS[m] = REPORT_SCHEMAS[m].filter(c => c.default).map(c => c.key); });

['rep-mode', 'rep-from', 'rep-to', 'rep-brand', 'rep-status', 'rep-search'].forEach(id => {
  const el = document.getElementById(id);
  el.addEventListener('change', () => { if (id === 'rep-mode') renderColCheckboxes(); renderReports(); });
  el.addEventListener('input', renderReports);
});

function toggleCustomizeCols() {
  const p = document.getElementById('rep-col-panel');
  p.style.display = p.style.display === 'none' ? 'block' : 'none';
  renderColCheckboxes();
}

function renderColCheckboxes() {
  const mode = document.getElementById('rep-mode').value;
  document.getElementById('rep-col-mode-lbl').textContent = document.getElementById('rep-mode').selectedOptions[0].textContent;
  const active = ACTIVE_COLS[mode];
  document.getElementById('rep-col-checkboxes').innerHTML = REPORT_SCHEMAS[mode].map(c => `<label class="col-chip"><input type="checkbox" ${active.includes(c.key) ? 'checked' : ''} onchange="toggleReportCol('${mode}', '${c.key}', this.checked)" /><span>${esc(c.label)}</span></label>`).join('');
}

function toggleReportCol(mode, key, checked) {
  const set = new Set(ACTIVE_COLS[mode]);
  if (checked) set.add(key); else if (set.size > 1) set.delete(key);
  ACTIVE_COLS[mode] = REPORT_SCHEMAS[mode].filter(c => set.has(c.key)).map(c => c.key);
  renderColCheckboxes(); renderReports();
}

function applyColPreset(preset) {
  const mode = document.getElementById('rep-mode').value;
  if (preset === 'all') ACTIVE_COLS[mode] = REPORT_SCHEMAS[mode].map(c => c.key);
  else if (preset === 'accounting' && mode === 'PO') ACTIVE_COLS[mode] = ['order_date','po_control_no','dealer_name','gross','house_net','outside_net','net','served','unserved','sf','bank_name','cheque_no','due_date','status'];
  else if (preset === 'mainoffice' && mode === 'PO') ACTIVE_COLS[mode] = ['order_date','po_control_no','jo_number','jo_date','date_shipped','dealer_name','city','courier','qty','net','status'];
  else ACTIVE_COLS[mode] = REPORT_SCHEMAS[mode].filter(c => c.default).map(c => c.key);
  renderColCheckboxes(); renderReports();
}

function resetReportFilters() {
  document.getElementById('rep-from').value = '';
  document.getElementById('rep-to').value = '';
  document.getElementById('rep-brand').value = 'ALL';
  document.getElementById('rep-status').value = 'ALL';
  document.getElementById('rep-search').value = '';
  renderReports();
}

function renderReports() {
  const mode = document.getElementById('rep-mode').value;
  const from = document.getElementById('rep-from').value;
  const to = document.getElementById('rep-to').value;
  const brand = document.getElementById('rep-brand').value;
  const st = document.getElementById('rep-status').value;
  const q = document.getElementById('rep-search').value.trim().toLowerCase();

  const rightPane = document.getElementById('rep-right-pane');
  const splitWrap = document.getElementById('rep-split-wrap');
  if (mode === 'PO') { rightPane.style.display = 'flex'; splitWrap.style.gridTemplateColumns = ''; }
  else { rightPane.style.display = 'none'; splitWrap.style.gridTemplateColumns = '1fr'; }

  const filteredOrders = LIVE_DASH_ORDERS.filter(o => {
    if (st === 'ALL' && o.is_cancelled) return false;
    if (st === 'Served' && o.status !== 'Served') return false;
    if (st === 'PENDING' && !(o.status === 'Unserved' || o.status === 'Partial')) return false;
    if (st === 'Cancelled' && !o.is_cancelled) return false;
    if (from && o.order_date < from) return false;
    if (to && o.order_date > to) return false;
    if (brand === 'house' && o.house_net <= 0) return false;
    if (brand === 'outside' && o.outside_net <= 0) return false;
    if (q) {
      const itemNames = (o.items || []).map(i => (i.code || '') + ' ' + i.name).join(' ');
      const hay = (o.po_control_no + ' ' + (o.jo_number || '') + ' ' + o.dealer_name + ' ' + (o.city || '') + ' ' + itemNames).toLowerCase();
      if (!hay.includes(q)) return false;
    }
    return true;
  });

  let sumHouseNet = 0, sumOutNet = 0, sumHouseQty = 0, sumOutQty = 0;
  filteredOrders.forEach(o => {
    (o.items || []).forEach(i => {
      if (brand !== 'ALL' && i.brand_type !== brand) return;
      if (i.brand_type === 'outside') { sumOutNet += Number(i.net || 0); sumOutQty += Number(i.qty || 0); }
      else { sumHouseNet += Number(i.net || 0); sumHouseQty += Number(i.qty || 0); }
    });
  });
  const sumTotalNet = sumHouseNet + sumOutNet;
  const hPct = sumTotalNet > 0 ? ((sumHouseNet / sumTotalNet) * 100).toFixed(1) : '0.0';
  const oPct = sumTotalNet > 0 ? ((sumOutNet / sumTotalNet) * 100).toFixed(1) : '0.0';

  document.getElementById('rep-summary-bar').innerHTML = `
    <div class="bsum-box"><small>Matching Records (${filteredOrders.length} POs)</small><strong>${php(sumTotalNet)}</strong><small style="margin-top:2px;">${sumHouseQty + sumOutQty} pcs</small></div>
    <div class="bsum-box house"><small>House Brands (Dakki) — ${hPct}%</small><strong style="color:var(--dakki-cyan-text);">${php(sumHouseNet)}</strong><small style="margin-top:2px;">${sumHouseQty} pcs</small></div>
    <div class="bsum-box outside"><small>Outside Brands (Licensed) — ${oPct}%</small><strong style="color:var(--dakki-red);">${php(sumOutNet)}</strong><small style="margin-top:2px;">${sumOutQty} pcs</small></div>
  `;

  const cols = REPORT_SCHEMAS[mode].filter(c => ACTIVE_COLS[mode].includes(c.key));
  let rows = [];
  if (mode === 'PO') {
    rows = filteredOrders.map(o => ({ ...o, _poId: o.id }));
  } else if (mode === 'ITEMS') {
    filteredOrders.forEach(o => {
      (o.items || []).forEach(i => {
        if (brand !== 'ALL' && i.brand_type !== brand) return;
        if (q && !(o.po_control_no + ' ' + o.dealer_name + ' ' + (i.code || '') + ' ' + i.name).toLowerCase().includes(q)) return;
        rows.push({ order_date: o.order_date, po_control_no: o.po_control_no, jo_number: o.jo_number || 'Pending', dealer_name: o.dealer_name, brand_label: i.brand_type === 'outside' ? 'Outside Brand' : 'House Brand', _brand: i.brand_type, code: i.code || 'NO CODE', name: i.name, size: i.size || '—', qty: i.qty, ws: i.ws, gross: i.gross, disc: i.disc + '%', net: i.net, status: o.status });
      });
    });
  } else if (mode === 'BRAND') {
    const map = { house: { brand_label: 'House Brands (Dakki)', _pos: new Set(), line_count: 0, qty: 0, gross: 0, net: 0 }, outside: { brand_label: 'Outside Brands (Licensed)', _pos: new Set(), line_count: 0, qty: 0, gross: 0, net: 0 } };
    filteredOrders.forEach(o => (o.items || []).forEach(i => {
      if (brand !== 'ALL' && i.brand_type !== brand) return;
      const b = i.brand_type === 'outside' ? 'outside' : 'house';
      map[b]._pos.add(o.id); map[b].line_count += 1; map[b].qty += Number(i.qty || 0); map[b].gross += Number(i.gross || 0); map[b].net += Number(i.net || 0);
    }));
    const totN = map.house.net + map.outside.net;
    rows = Object.values(map).filter(r => r.line_count > 0 || brand === 'ALL').map(r => ({ brand_label: r.brand_label, po_count: r._pos.size, line_count: r.line_count, qty: r.qty, gross: r.gross, net: r.net, share: (totN > 0 ? ((r.net / totN) * 100).toFixed(1) : '0.0') + '%' }));
  } else if (mode === 'DEALER') {
    const map = {};
    filteredOrders.forEach(o => {
      const k = o.dealer_name;
      if (!map[k]) map[k] = { dealer_name: k, city: o.city || '—', po_count: 0, qty: 0, house_net: 0, outside_net: 0, net: 0, served: 0, unserved: 0 };
      map[k].po_count += 1; map[k].qty += Number(o.qty || 0); map[k].house_net += Number(o.house_net || 0); map[k].outside_net += Number(o.outside_net || 0); map[k].net += Number(o.net || 0); map[k].served += Number(o.served || 0); map[k].unserved += Number(o.unserved || 0);
    });
    rows = Object.values(map).sort((a, b) => b.net - a.net);
  } else if (mode === 'MONTH') {
    const map = {};
    filteredOrders.forEach(o => {
      const k = o.month;
      if (!map[k]) map[k] = { month: k, po_count: 0, qty: 0, gross: 0, house_net: 0, outside_net: 0, net: 0, served: 0, unserved: 0 };
      map[k].po_count += 1; map[k].qty += Number(o.qty || 0); map[k].gross += Number(o.gross || 0); map[k].house_net += Number(o.house_net || 0); map[k].outside_net += Number(o.outside_net || 0); map[k].net += Number(o.net || 0); map[k].served += Number(o.served || 0); map[k].unserved += Number(o.unserved || 0);
    });
    rows = Object.values(map).sort((a, b) => a.month.localeCompare(b.month)).map(r => ({ ...r, fulfill_pct: (r.net > 0 ? ((r.served / r.net) * 100).toFixed(1) : '0.0') + '%' }));
  }

  lastReportData = { columns: cols, rows, mode };
  document.getElementById('rep-thead').innerHTML = `<tr>${cols.map(c => `<th class="${c.num ? 'num' : ''}">${esc(c.label)}</th>`).join('')}</tr>`;
  if (!rows.length) {
    document.getElementById('rep-tbody').innerHTML = `<tr><td colspan="${cols.length}" style="text-align:center;color:var(--muted);padding:24px;">No records match current filters.</td></tr>`;
    document.getElementById('rep-tfoot').innerHTML = '';
    return;
  }

  document.getElementById('rep-tbody').innerHTML = rows.map(r => {
    const isPo = mode === 'PO';
    const selCls = (isPo && r._poId === selectedReportOrderId) ? 'selected' : '';
    const clickAttr = isPo ? `class="selectable ${selCls}" onclick="selectReportRow(${r._poId}, this)"` : '';
    const tds = cols.map(c => {
      const v = r[c.key];
      if (c.key === 'po_control_no') return `<td><span class="po-sky">${esc(v)}</span></td>`;
      if (c.key === 'brand_label') {
        const isOut = (r._brand === 'outside') || String(v).includes('Outside');
        return `<td><span class="badge ${isOut ? 'b-outside' : 'b-house'}">${esc(v)}</span></td>`;
      }
      if (c.key === 'status') {
        const bCls = v === 'Served' ? 'b-served' : v === 'Partial' ? 'b-partial' : v === 'Cancelled' ? 'b-cancel' : 'b-unserved';
        return `<td><span class="badge ${bCls}">${esc(v)}</span></td>`;
      }
      if (c.key === 'jo_number') return `<td>${v && v !== 'Pending' ? `<strong>${esc(v)}</strong>` : '<span class="badge b-pending">Pending</span>'}</td>`;
      if (c.money) return `<td class="num">${php(v)}</td>`;
      if (c.num) return `<td class="num">${esc(v ?? 0)}</td>`;
      return `<td>${esc(v ?? '—')}</td>`;
    }).join('');
    return `<tr ${clickAttr}>${tds}</tr>`;
  }).join('');

  const sumKeys = ['po_count', 'line_count', 'qty', 'gross', 'house_net', 'outside_net', 'net', 'served', 'unserved', 'sf'];
  document.getElementById('rep-tfoot').innerHTML = `<tr style="background:#f0f9ff; font-weight:800; color:var(--dakki-navy);">
    ${cols.map((c, idx) => idx === 0 ? `<td>TOTAL (${rows.length})</td>` : (!sumKeys.includes(c.key) ? '<td></td>' : `<td class="num">${c.money ? php(rows.reduce((s, r) => s + Number(r[c.key] || 0), 0)) : rows.reduce((s, r) => s + Number(r[c.key] || 0), 0).toLocaleString('en-PH')}</td>`)).join('')}
  </tr>`;
}

function selectReportRow(id, tr) {
  selectedReportOrderId = id;
  document.querySelectorAll('#rep-tbody tr.selectable').forEach(r => r.classList.remove('selected'));
  if (tr) tr.classList.add('selected');
  const o = ORDERS.find(x => x.id === id);
  document.getElementById('btn-rep-shot').disabled = !o;
  if (o) document.getElementById('rep-breakdown-body').innerHTML = buildBreakdownHTML(o, true);
}

function openReportSelectedShot() { const o = ORDERS.find(x => x.id === selectedReportOrderId); if (o) openPoModal(o); }

function exportCustomReportCSV() {
  const { columns, rows, mode } = lastReportData;
  if (!rows.length) return alert('No rows to export.');
  const csvEsc = v => `"${String(v ?? '').replace(/"/g, '""')}"`;
  const lines = [columns.map(c => csvEsc(c.label)).join(',')];
  rows.forEach(r => lines.push(columns.map(c => csvEsc(c.money ? Number(r[c.key] || 0).toFixed(2) : (r[c.key] ?? ''))).join(',')));
  const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
  const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = `dakki_custom_report_${mode.toLowerCase()}_${new Date().toISOString().slice(0,10)}.csv`; a.click(); URL.revokeObjectURL(a.href);
}

function printCustomReport() {
  document.body.classList.add('printing-report');
  window.print();
  setTimeout(() => document.body.classList.remove('printing-report'), 300);
}

/* ---------------------------------------------------------
   6. ACTIVE ORDERS, BREAKDOWN & FULFILLMENT MODAL
   --------------------------------------------------------- */
function buildBreakdownHTML(o, compact = false) {
  let gross = 0, net = 0, qty = 0;
  const ctrlNo = o.po_control_no || (o.city ? (o.city.toUpperCase() + ' - ' + o.po_number) : o.po_number);
  const rows = (o.items || []).map((l, idx) => {
    const g = l.qty * l.wholesale_snapshot;
    const netUnit = l.wholesale_snapshot * (1 - l.discount_snapshot / 100);
    const n = g * (1 - l.discount_snapshot / 100);
    qty += Number(l.qty); gross += g; net += n;
    const isOut = l.brand_type_snapshot === 'outside';
    return `
      <tr>
        ${compact ? '' : `<td>${idx + 1}</td>`}
        <td>${l.code_snapshot ? `<span class="badge b-code">${esc(l.code_snapshot)}</span>` : '<span class="badge b-nocode">NO CODE</span>'}</td>
        <td><strong>${esc(l.name_snapshot)}</strong> <span class="badge ${isOut ? 'b-outside' : 'b-house'}" style="font-size:9.5px;">${isOut ? 'Outside' : 'House'}</span>${compact && l.size_snapshot ? `<div style="font-size:11px;color:var(--muted);">${esc(l.size_snapshot)}</div>` : ''}</td>
        ${compact ? '' : `<td>${esc(l.size_snapshot || '—')}</td>`}
        <td class="num"><strong>${l.qty}</strong></td>
        <td class="num">${php(l.wholesale_snapshot)}</td>
        ${compact ? '' : `<td class="num">${php(g)}</td>`}
        ${compact ? '' : `<td class="num">${php(netUnit)} <small style="color:var(--muted);">(-${l.discount_snapshot}%)</small></td>`}
        <td class="num"><strong>${php(n)}</strong></td>
      </tr>`;
  }).join('');

  const unserved = o.is_cancelled ? 0 : Math.max(0, net - Number(o.served_net || 0));
  return `
    <div class="shot-card">
      <div class="po-sky-banner" style="margin-bottom:10px;">
        <div><strong style="font-size:14.5px;">${esc(o.dealer_name_snapshot)}</strong><br/><small>${esc(o.city || '—')} • ${esc(o.courier)} (${esc((o.region||'').toUpperCase())})</small></div>
        <div style="text-align:right;"><small style="display:block;font-weight:700;opacity:0.8;font-size:10px;">PO CONTROL #</small><span style="font-size:16px;font-weight:800;">${esc(ctrlNo)}</span></div>
      </div>
      <div class="shot-meta">
        <div><small>PO Date</small><strong>${esc((o.order_date||'').slice(0,10))}</strong></div>
        <div><small>JO # (Main Office)</small><strong>${esc(o.jo_number || 'Pending')}</strong></div>
        <div><small>JO Date</small><strong>${esc((o.jo_date||'').slice(0,10) || '—')}</strong></div>
        <div><small>Date Shipped</small><strong>${esc((o.date_shipped||'').slice(0,10) || '—')}</strong></div>
      </div>
      <div class="table-wrap"><table><thead><tr>${compact ? '' : '<th>#</th>'}<th>Code</th><th>Item</th>${compact ? '' : '<th>Size</th>'}<th class="num">Qty</th><th class="num">Wholesale</th>${compact ? '' : '<th class="num">Gross</th>'}${compact ? '' : '<th class="num">Net Unit</th>'}<th class="num">Net Total</th></tr></thead><tbody>${rows}</tbody></table></div>
      <div class="shot-box">
        <div class="shot-line"><span>Total Qty (${(o.items||[]).length} lines):</span><strong>${qty} pcs</strong></div>
        <div class="shot-line"><span>Gross Amount:</span><strong>${php(gross)}</strong></div>
        <div class="shot-line"><span>Net Amount (-5%):</span><strong>${php(net)}</strong></div>
        <div class="shot-line"><span>Est. Shipping Fee (${esc(o.courier)}):</span><span>${php(o.shipping_fee)}</span></div>
        <div class="shot-line"><span>Served Net:</span><strong style="color:var(--success);">${php(o.served_net)}</strong></div>
        <div class="shot-line big"><span>Unserved Balance:</span><span>${php(unserved)}</span></div>
      </div>
    </div>`;
}

function selectOrderRow(id, tr) {
  selectedOrderId = id;
  document.querySelectorAll('#orders-table tr.selectable').forEach(r => r.classList.remove('selected'));
  if (tr) tr.classList.add('selected');
  const o = ORDERS.find(x => x.id === id);
  const ctrl = o ? (o.po_control_no || (o.city ? o.city + ' - ' + o.po_number : o.po_number)) : '';
  document.getElementById('ord-selected-label').textContent = o ? `${ctrl}` : 'None';
  document.getElementById('btn-pane-shot').disabled = !o;
  document.getElementById('btn-ord-fulfill').disabled = !o || o.is_cancelled;
  document.getElementById('btn-ord-cancel').disabled = !o;
  if (o) {
    document.getElementById('btn-ord-cancel').textContent = o.is_cancelled ? '↩️ Restore' : '🚫 Cancel';
    document.getElementById('right-breakdown-body').innerHTML = buildBreakdownHTML(o, true);
  }
}

function viewSelectedOrder() { const o = ORDERS.find(x => x.id === selectedOrderId); if (o) openPoModal(o); }
function openPoModalById(id) { const o = ORDERS.find(x => x.id === id); if (o) openPoModal(o); }
function openPoModal(o) { document.getElementById('po-print-body').innerHTML = buildBreakdownHTML(o, false); document.getElementById('modal-po').classList.add('open'); }

function openFulfillmentModal() {
  const o = ORDERS.find(x => x.id === selectedOrderId);
  if (!o || o.is_cancelled) return;
  const ctrl = o.po_control_no || (o.city ? o.city + ' - ' + o.po_number : o.po_number);
  document.getElementById('fulfill-po-label').textContent = ctrl;
  document.getElementById('fulfill-dealer-label').textContent = o.dealer_name_snapshot;
  document.getElementById('f-jo-no').value = o.jo_number || '';
  document.getElementById('f-jo-date').value = (o.jo_date || '').slice(0, 10);
  document.getElementById('f-ship-date').value = (o.date_shipped || '').slice(0, 10);
  document.getElementById('f-served').value = o.served_net || 0;
  document.getElementById('f-bank').value = o.bank_name || '';
  document.getElementById('f-cheque').value = o.cheque_no || '';
  document.getElementById('f-due').value = (o.due_date || '').slice(0, 10);
  document.getElementById('f-remarks').value = o.remarks || '';
  document.getElementById('fulfill-order-form').action = BASE_ORDERS_URL + '/' + o.id + '/fulfillment';
  document.getElementById('modal-fulfillment').classList.add('open');
  setTimeout(() => document.getElementById('f-jo-no').focus(), 60);
}

function toggleCancelSelectedOrder() {
  const o = ORDERS.find(x => x.id === selectedOrderId); if (!o) return;
  const form = document.getElementById('cancel-order-form');
  form.action = BASE_ORDERS_URL + '/' + o.id + '/cancel';
  form.submit();
}

/* ---------------------------------------------------------
   7. NEW PO BUILDER (DEALER MODAL + 2-STEP ITEM SEARCH)
   --------------------------------------------------------- */
function suggestPoForDate(dateVal) {
  const mm = (dateVal || new Date().toISOString().slice(0, 10)).slice(5, 7) || '01';
  const prefix = '18-' + mm;
  let maxSeq = 0;
  EXISTING_PO_NUMS.forEach(num => {
    const m = String(num || '').match(/^18-(\d{2})(\d+)$/);
    if (m && m[1] === mm) { const seq = parseInt(m[2], 10); if (seq > maxSeq) maxSeq = seq; }
  });
  return prefix + String(maxSeq + 1).padStart(2, '0');
}

function updateModalControlPreview() {
  const c = (document.getElementById('m-city').value || '').trim().toUpperCase() || 'CITY';
  const p = (document.getElementById('m-po-number').value || '').trim().toUpperCase() || '18-MMNN';
  document.getElementById('m-ctrl-preview').textContent = c + ' - ' + p;
}

function openPoInfoModal() {
  const curDate = document.getElementById('po-date').value || new Date().toISOString().slice(0, 10);
  document.getElementById('m-dealer-id').value = document.getElementById('po-dealer-id').value;
  const existingDlr = DEALERS.find(d => String(d.id) === String(document.getElementById('po-dealer-id').value));
  document.getElementById('m-dealer-display').value = existingDlr ? existingDlr.name : '';
  document.getElementById('m-city').value = document.getElementById('po-city').value;
  document.getElementById('m-po-date').value = curDate;
  document.getElementById('m-po-number').value = document.getElementById('po-number').value || suggestPoForDate(curDate);
  document.getElementById('m-region').value = document.getElementById('po-region').value || 'mindanao';
  document.getElementById('m-courier').value = document.getElementById('po-courier').value || 'SPX';
  document.getElementById('m-remarks').value = document.getElementById('po-remarks').value;
  document.getElementById('m-bank').value = document.getElementById('po-bank').value;
  document.getElementById('m-cheque').value = document.getElementById('po-cheque').value;
  document.getElementById('m-duedate').value = document.getElementById('po-duedate').value;
  updateModalControlPreview();
  document.getElementById('modal-po-info').classList.add('open');
}

document.getElementById('m-po-date').addEventListener('change', e => { document.getElementById('m-po-number').value = suggestPoForDate(e.target.value); updateModalControlPreview(); });
document.getElementById('m-city').addEventListener('input', updateModalControlPreview);
document.getElementById('m-po-number').addEventListener('input', updateModalControlPreview);

function applyPoInfoModal() {
  const dId = document.getElementById('m-dealer-id').value;
  const dName = document.getElementById('m-dealer-display').value;
  const city = document.getElementById('m-city').value.trim().toUpperCase();
  const poNum = document.getElementById('m-po-number').value.trim().toUpperCase();
  const poDate = document.getElementById('m-po-date').value;
  if (!dId) { alert('Please select a Dealer first.'); openDealerSearchModal(); return; }
  if (!city) { alert('Please enter the Dealer City.'); document.getElementById('m-city').focus(); return; }
  if (!poNum) { alert('Please enter PO #.'); document.getElementById('m-po-number').focus(); return; }

  document.getElementById('po-dealer-id').value = dId;
  document.getElementById('po-city').value = city;
  document.getElementById('po-number').value = poNum;
  document.getElementById('po-date').value = poDate;
  document.getElementById('po-region').value = document.getElementById('m-region').value;
  document.getElementById('po-courier').value = document.getElementById('m-courier').value;
  document.getElementById('po-remarks').value = document.getElementById('m-remarks').value.trim();
  document.getElementById('po-bank').value = document.getElementById('m-bank').value.trim();
  document.getElementById('po-cheque').value = document.getElementById('m-cheque').value.trim();
  document.getElementById('po-duedate').value = document.getElementById('m-duedate').value;

  const ctrl = city + ' - ' + poNum;
  const region = document.getElementById('po-region').value.toUpperCase();
  const courier = document.getElementById('po-courier').value;
  const remarks = document.getElementById('po-remarks').value;
  document.getElementById('live-b-ctrl').textContent = ctrl;
  document.getElementById('live-b-dealer').textContent = dName + ' ▾';
  document.getElementById('live-b-meta').textContent = `${city} • ${courier} (${region}) • PO Date: ${poDate}${remarks ? ' • ' + remarks : ''}`;
  closeModal('modal-po-info'); renderDraft(); document.getElementById('registered-item-bar').focus();
}

function openDealerSearchModal() {
  document.getElementById('modal-dealer-search').classList.add('open');
  document.getElementById('dealer-modal-q').value = ''; renderDealerModal();
  setTimeout(() => document.getElementById('dealer-modal-q').focus(), 60);
}
document.getElementById('dealer-modal-q').addEventListener('input', renderDealerModal);

function renderDealerModal() {
  const q = document.getElementById('dealer-modal-q').value.trim().toLowerCase();
  const list = DEALERS.filter(d => !q || (d.name + ' ' + (d.city || '') + ' ' + d.region + ' ' + d.default_courier).toLowerCase().includes(q));
  document.getElementById('dealer-modal-tbody').innerHTML = list.map(d => `<tr class="selectable" onclick="selectDealer(${d.id})"><td><strong>${esc(d.name)}</strong></td><td>${esc(d.city || '—')}</td><td>${esc((d.region || '').toUpperCase())}</td><td>${esc(d.default_courier)}</td><td><button type="button" class="btn btn-primary btn-sm" onclick="event.stopPropagation();selectDealer(${d.id})">Select</button></td></tr>`).join('') || '<tr><td colspan="5" style="text-align:center;color:var(--muted);padding:16px;">No matching dealer found.</td></tr>';
}

function selectDealer(id) {
  const d = DEALERS.find(x => x.id === id); if (!d) return;
  document.getElementById('m-dealer-id').value = d.id;
  document.getElementById('m-dealer-display').value = d.name;
  document.getElementById('m-city').value = (d.city || '').toUpperCase();
  document.getElementById('m-region').value = d.region || 'mindanao';
  document.getElementById('m-courier').value = d.default_courier || 'SPX';
  updateModalControlPreview(); closeModal('modal-dealer-search');
  if (!document.getElementById('m-city').value) setTimeout(() => document.getElementById('m-city').focus(), 50);
}

function initItemModalCats() {
  const cats = ['ALL', ...new Set(PRODUCTS.map(p => p.category))];
  document.getElementById('item-modal-cat').innerHTML = cats.map(c => `<option value="${esc(c)}">${c === 'ALL' ? 'All Categories' : esc(c)}</option>`).join('');
}

function openItemSearchModal() {
  initItemModalCats(); document.getElementById('modal-item-search').classList.add('open'); renderItemModal();
  setTimeout(() => document.getElementById('item-modal-q').focus(), 60);
}
document.getElementById('item-modal-q').addEventListener('input', renderItemModal);
document.getElementById('item-modal-cat').addEventListener('change', renderItemModal);
document.getElementById('item-modal-code').addEventListener('change', renderItemModal);

function renderItemModal() {
  const q = document.getElementById('item-modal-q').value.trim().toLowerCase();
  const cat = document.getElementById('item-modal-cat').value || 'ALL';
  const codeF = document.getElementById('item-modal-code').value || 'ALL';
  const list = PRODUCTS.filter(p => {
    if (cat !== 'ALL' && p.category !== cat) return false;
    if (codeF === 'CODED' && !p.code) return false;
    if (codeF === 'UNCODED' && p.code) return false;
    if (q && !(p.name + ' ' + (p.code || '') + ' ' + (p.size || '') + ' ' + p.category).toLowerCase().includes(q)) return false;
    return true;
  });
  document.getElementById('item-modal-tbody').innerHTML = list.map(p => {
    const net = Number(p.wholesale_price) * (1 - Number(p.default_discount) / 100);
    const thumb = p.image_data ? `<img src="${esc(p.image_data)}" class="thumb" />` : `<div class="thumb">IMG</div>`;
    return `<tr class="selectable" onclick="registerItemInBar(${p.id})"><td><div style="display:flex;align-items:center;gap:8px;">${thumb}<div><strong>${esc(p.name)}</strong></div></div></td><td>${p.code ? `<span class="badge b-code">${esc(p.code)}</span>` : '<span class="badge b-nocode">NO CODE</span>'}</td><td><small>${esc(p.category)}</small><br/><strong>${esc(p.size || '—')}</strong></td><td class="num">${p.moq || 1}</td><td class="num">${php(p.srp)}</td><td class="num"><strong>${php(p.wholesale_price)}</strong></td><td class="num" style="color:var(--primary);font-weight:700;">${php(net)}</td><td class="num"><small>${php(p.sf_mindanao_spx)} / ${php(p.sf_mindanao_jnt)}</small></td><td><button type="button" class="btn btn-primary btn-sm" onclick="event.stopPropagation();registerItemInBar(${p.id})">Select</button></td></tr>`;
  }).join('') || '<tr><td colspan="9" style="text-align:center;color:var(--muted);padding:18px;">No matching items found.</td></tr>';
}

function registerItemInBar(id) {
  const p = PRODUCTS.find(x => x.id === id); if (!p) return;
  registeredProduct = p;
  document.getElementById('registered-item-bar').value = `${p.code ? '[' + p.code + ']' : '[NO CODE]'} ${p.name} (${p.size || '—'}) • Whs ${php(p.wholesale_price)} | MOQ ${p.moq || 1}`;
  const qtyInput = document.getElementById('registered-item-qty');
  qtyInput.disabled = false; qtyInput.value = p.moq || 1;
  document.getElementById('btn-enter-item').disabled = false;
  closeModal('modal-item-search'); setTimeout(() => { qtyInput.focus(); qtyInput.select(); }, 50);
}

function enterRegisteredItem() {
  if (!registeredProduct) return;
  const p = registeredProduct;
  const qty = Math.max(1, Number(document.getElementById('registered-item-qty').value || 1));
  draftLines.push({ product_id: p.id, code: p.code || '', name: p.name, size: p.size || '', brand_type: p.brand_type || 'house', qty, ws: Number(p.wholesale_price || 0), disc: Number(p.default_discount ?? 5), moq: p.moq || 1, mspx: Number(p.sf_mindanao_spx || 0), mjnt: Number(p.sf_mindanao_jnt || 0), vspx: Number(p.sf_visayas_spx || 0), flash: Number(p.sf_flash || 0) });
  registeredProduct = null; document.getElementById('registered-item-bar').value = '';
  const qtyInput = document.getElementById('registered-item-qty'); qtyInput.value = ''; qtyInput.disabled = true;
  document.getElementById('btn-enter-item').disabled = true;
  renderDraft(); document.getElementById('registered-item-bar').focus();
}

document.getElementById('registered-item-qty').addEventListener('keydown', function(e) { if (e.key === 'Enter') { e.preventDefault(); enterRegisteredItem(); } });
document.getElementById('po-form').addEventListener('keydown', function(e) { if (e.key === 'Enter' && e.target.tagName === 'INPUT' && e.target.type !== 'submit') e.preventDefault(); });
document.getElementById('po-sf-auto').addEventListener('change', renderDraft);
document.getElementById('po-sf').addEventListener('input', updateLiveTotalsOnly);
document.getElementById('po-rebate').addEventListener('input', updateLiveTotalsOnly);

function addCustomLine() {
  const name = prompt('Enter uncoded / custom item name:'); if (!name) return;
  const size = prompt('Enter size (optional):', '') || '';
  const ws = Number(prompt('Enter Wholesale Price (₱):', '0') || 0);
  const qty = Math.max(1, Number(prompt('Quantity:', '1') || 1));
  const isOut = confirm('Is this an OUTSIDE (Licensed) brand? Click OK for Outside Brand, Cancel for House Brand (Dakki).');
  draftLines.push({ product_id: '', code: '', name, size, brand_type: isOut ? 'outside' : 'house', qty, ws, disc: 5, moq: 1, mspx: 0, mjnt: 0, vspx: 0, flash: 0 });
  renderDraft();
}

function selectDraftRow(idx) { selectedDraftIdx = idx; renderDraft(); }
function openDraftQtyModal() {
  if (selectedDraftIdx === null || !draftLines[selectedDraftIdx]) return;
  const l = draftLines[selectedDraftIdx];
  document.getElementById('draft-qty-item-name').textContent = l.name + (l.size ? ' (' + l.size + ')' : '');
  document.getElementById('draft-qty-input').value = l.qty;
  document.getElementById('modal-draft-qty').classList.add('open');
  setTimeout(() => document.getElementById('draft-qty-input').focus(), 60);
}
function saveDraftQtyModal() {
  if (selectedDraftIdx === null || !draftLines[selectedDraftIdx]) return;
  draftLines[selectedDraftIdx].qty = Math.max(1, Number(document.getElementById('draft-qty-input').value || 1));
  closeModal('modal-draft-qty'); renderDraft();
}
function removeSelectedDraftLine() {
  if (selectedDraftIdx === null || !draftLines[selectedDraftIdx]) return;
  draftLines.splice(selectedDraftIdx, 1); selectedDraftIdx = null; renderDraft();
}

function renderDraft() {
  const region = document.getElementById('po-region').value;
  const courier = document.getElementById('po-courier').value;
  let autoSF = 0;
  if (selectedDraftIdx !== null && !draftLines[selectedDraftIdx]) selectedDraftIdx = null;
  document.getElementById('draft-tbody').innerHTML = draftLines.map((l, i) => {
    const g = l.qty * l.ws, n = g * (1 - l.disc / 100);
    const rate = courier === 'SPX' ? (region === 'visayas' ? (l.vspx || l.mspx) : l.mspx) : courier === 'J&T' ? l.mjnt : courier === 'FLASH' ? l.flash : 0;
    autoSF += (l.qty / Math.max(1, l.moq)) * rate;
    return `<tr class="selectable ${i === selectedDraftIdx ? 'selected' : ''}" onclick="selectDraftRow(${i})" ondblclick="selectDraftRow(${i}); openDraftQtyModal();"><td>${l.code ? `<span class="badge b-code">${esc(l.code)}</span>` : '<span class="badge b-nocode">NO CODE</span>'}</td><td><strong>${esc(l.name)}</strong></td><td>${esc(l.size)}</td><td class="num"><strong>${l.qty}</strong></td><td class="num">${php(l.ws)}</td><td class="num">${php(g)}</td><td class="num">${l.disc}%</td><td class="num"><strong>${php(n)}</strong></td><td>${l.qty >= l.moq ? `<span class="badge b-served">OK</span>` : `<span class="badge b-partial">&lt;${l.moq}</span>`}</td></tr>`;
  }).join('') || '<tr><td colspan="9" style="text-align:center;color:var(--muted);padding:16px;">No items added yet. Search an item above, enter Qty, and press Enter.</td></tr>';

  const selLine = selectedDraftIdx !== null ? draftLines[selectedDraftIdx] : null;
  document.getElementById('draft-selected-label').textContent = selLine ? `${selLine.name} (Qty: ${selLine.qty})` : 'None (click row to select)';
  document.getElementById('btn-draft-qty').disabled = !selLine;
  document.getElementById('btn-draft-del').disabled = !selLine;
  if (document.getElementById('po-sf-auto').checked) document.getElementById('po-sf').value = autoSF.toFixed(2);
  updateLiveTotalsOnly();
}

function updateLiveTotalsOnly() {
  let totalQty = 0, totalGross = 0, totalNet = 0;
  draftLines.forEach(l => { const g = l.qty * l.ws; totalQty += l.qty; totalGross += g; totalNet += g * (1 - l.disc / 100); });
  const sf = Number(document.getElementById('po-sf').value || 0), reb = Number(document.getElementById('po-rebate').value || 0);
  document.getElementById('draft-qty').textContent = `${draftLines.length} / ${totalQty} pcs`;
  document.getElementById('draft-gross').textContent = php(totalGross);
  document.getElementById('draft-net').textContent = php(totalNet);
  document.getElementById('draft-sf-lbl').textContent = php(sf);
  document.getElementById('draft-reb-lbl').textContent = '-' + php(reb);
  document.getElementById('draft-grand').textContent = php(totalNet + sf - reb);
}

function prepareSubmit() {
  if (!document.getElementById('po-dealer-id').value || !document.getElementById('po-city').value.trim()) {
    alert('Please click "Select Dealer" on the breakdown card to enter Dealer & PO Info first.');
    openPoInfoModal(); return false;
  }
  if (!draftLines.length) { alert('Please add at least one item.'); openItemSearchModal(); return false; }
  document.getElementById('hidden-items-container').innerHTML = draftLines.map((l, i) => `
    <input type="hidden" name="items[${i}][product_id]" value="${esc(l.product_id)}" />
    <input type="hidden" name="items[${i}][code]" value="${esc(l.code)}" />
    <input type="hidden" name="items[${i}][name]" value="${esc(l.name)}" />
    <input type="hidden" name="items[${i}][size]" value="${esc(l.size)}" />
    <input type="hidden" name="items[${i}][brand_type]" value="${esc(l.brand_type || 'house')}" />
    <input type="hidden" name="items[${i}][qty]" value="${l.qty}" />
    <input type="hidden" name="items[${i}][ws]" value="${l.ws}" />
    <input type="hidden" name="items[${i}][disc]" value="${l.disc}" />
    <input type="hidden" name="items[${i}][moq]" value="${l.moq}" />
  `).join('');
  return true;
}

/* ---------------------------------------------------------
   8. CATALOG & INVENTORY MODAL
   --------------------------------------------------------- */
function selectCatalogRow(id, tr) {
  selectedProductId = id;
  document.querySelectorAll('#catalog-tbody tr.selectable').forEach(r => r.classList.remove('selected'));
  if (tr) tr.classList.add('selected');
  const p = PRODUCTS.find(x => x.id === id);
  document.getElementById('cat-selected-label').textContent = p ? `[${p.code || 'NO CODE'}] ${p.name} — ${php(p.wholesale_price)}` : 'None';
  document.getElementById('btn-cat-edit').disabled = !p;
}

function editSelectedProduct() { const p = PRODUCTS.find(x => x.id === selectedProductId); if (p) openProductModal(p); }

function openProductModal(p) {
  document.getElementById('prod-modal-title').textContent = p ? 'Edit Inventory Item / Update Price' : 'Add New Inventory Item';
  document.getElementById('mp-id').value = p ? p.id : '';
  document.getElementById('mp-name').value = p ? p.name : '';
  document.getElementById('mp-code').value = p ? (p.code || '') : '';
  document.getElementById('mp-brand').value = p ? (p.brand_type || 'house') : 'house';
  document.getElementById('mp-cat').value = p ? p.category : 'Dakki Essentials';
  document.getElementById('mp-size').value = p ? (p.size || '') : '';
  document.getElementById('mp-moq').value = p ? p.moq : 1;
  document.getElementById('mp-srp').value = p ? p.srp : 0;
  document.getElementById('mp-ws').value = p ? p.wholesale_price : 0;
  document.getElementById('mp-disc').value = p ? p.default_discount : 5;
  document.getElementById('mp-mspx').value = p ? p.sf_mindanao_spx : 0;
  document.getElementById('mp-mjnt').value = p ? p.sf_mindanao_jnt : 0;
  document.getElementById('mp-vspx').value = p ? p.sf_visayas_spx : 0;
  document.getElementById('mp-flash').value = p ? p.sf_flash : 0;
  document.getElementById('mp-img').value = p ? (p.image_data || '') : '';
  document.getElementById('modal-product').classList.add('open');
}

function compressImg(ev) {
  const file = ev.target.files[0]; if (!file) return;
  const r = new FileReader();
  r.onload = e => {
    const img = new Image();
    img.onload = () => {
      const c = document.createElement('canvas');
      const s = Math.min(1, 160 / Math.max(img.width, img.height));
      c.width = img.width * s; c.height = img.height * s;
      c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
      document.getElementById('mp-img').value = c.toDataURL('image/jpeg', 0.75);
    };
    img.src = e.target.result;
  };
  r.readAsDataURL(file);
}

/* ---------------------------------------------------------
   9. BOOTSTRAP
   --------------------------------------------------------- */
document.getElementById('po-number').value = suggestPoForDate(document.getElementById('po-date').value);
renderDraft();
renderDashboard();
renderCompColCheckboxes();
renderCompletedTable();
renderColCheckboxes();
renderReports();
filterOrders();

if (CREATED_ORDER_ID) {
  switchTab('orders');
  const row = document.querySelector(`.order-row[data-id="${CREATED_ORDER_ID}"]`);
  selectOrderRow(CREATED_ORDER_ID, row);
} else {
  const firstVisible = [...document.querySelectorAll('.order-row')].find(r => r.style.display !== 'none');
  if (firstVisible) selectOrderRow(Number(firstVisible.dataset.id), firstVisible);
}