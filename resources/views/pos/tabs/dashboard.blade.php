<section id="tab-dashboard" class="tab-panel active">
  <div class="page-header">
    <div>
      <h2 class="page-title">Branch Control Dashboard</h2>
      <small style="color:var(--muted);">100% Live MySQL Metrics • Click any KPI card, bar, or alert to drill down</small>
    </div>
    <button type="button" class="btn btn-primary" onclick="switchTab('new-po')">➕ New Purchase Order</button>
  </div>

  <div class="dash-filters">
    <div class="f-item"><label>Period / Month (From MySQL)</label><select id="dash-month"><option value="ALL">All Months</option></select></div>
    <div class="f-item" style="max-width:170px;"><label>Monthly Target (₱)</label><input type="number" id="dash-target" value="650000" step="10000" min="0" /></div>
    <div class="f-item"><label>Region</label><select id="dash-region"><option value="ALL">All Regions</option><option value="mindanao">Mindanao</option><option value="visayas">Visayas</option></select></div>
    <div class="f-item"><label>Courier</label><select id="dash-courier"><option value="ALL">All Couriers</option><option value="SPX">SPX</option><option value="J&T">J&amp;T</option><option value="FLASH">FLASH</option><option value="Southsea Cargo">Southsea Cargo</option></select></div>
    <div><button type="button" class="btn btn-ghost btn-sm" onclick="resetDashFilters()">Reset Filters</button></div>
  </div>

  <div class="kpi-grid" id="dash-kpi-grid"></div>

  <div class="dash-charts-grid">
    <div class="card" style="margin-bottom:0; display:flex; flex-direction:column;">
      <div class="chart-title">
        <span>Monthly Net Booked vs. Served Trend</span>
        <div style="display:flex; gap:10px; font-size:11px; font-weight:700;">
          <span style="color:var(--dakki-navy);">● Net Booked</span>
          <span style="color:var(--dakki-cyan);">● Served Net</span>
          <span style="color:var(--dakki-red);">-- Target</span>
        </div>
      </div>
      <span class="chart-sub">Calculated live from MySQL transactions</span>
      <div id="dash-trend-svg" style="flex:1; min-height:215px;"></div>
    </div>

    <div class="card" style="margin-bottom:0; display:flex; flex-direction:column;">
      <div class="chart-title"><span>Catalog &amp; Price Mix by Category</span><small style="color:var(--muted); font-weight:600;">Click to drill into Inventory</small></div>
      <span class="chart-sub">SKU distribution across House &amp; Outside brands</span>
      <div id="dash-cat-bars" style="flex:1;"></div>
    </div>
  </div>

  <div class="dash-bottom-grid">
    <div class="card" style="margin-bottom:0;">
      <div class="chart-title"><span>Operational Alerts &amp; Threshold Signals</span><span style="font-size:11px; color:var(--muted);">Red / Amber / Green</span></div>
      <span class="chart-sub">Automated diagnostics requiring branch or Main Office action</span>
      <div id="dash-alerts"></div>
    </div>

    <div class="card" style="margin-bottom:0; display:flex; flex-direction:column;">
      <div class="chart-title"><span>Recent Orders — Quick Drill-Down</span><button type="button" class="btn btn-ghost btn-sm" onclick="switchTab('reports')">View All →</button></div>
      <span class="chart-sub">Click any row to open its full breakdown</span>
      <div class="table-wrap" style="max-height:195px;">
        <table>
          <thead><tr><th>PO Control #</th><th>Dealer</th><th>JO #</th><th class="num">Net</th><th class="num">Unserved</th><th>Status</th></tr></thead>
          <tbody id="dash-recent-tbody"></tbody>
        </table>
      </div>
    </div>
  </div>
</section>