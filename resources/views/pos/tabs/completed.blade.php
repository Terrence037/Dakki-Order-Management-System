<section id="tab-completed" class="tab-panel">
  <div class="page-header comp-hide-print">
    <div>
      <h2 class="page-title">Completed Transactions (Served)</h2>
      <small style="color:var(--muted);">Separated from Active Orders • Customize columns, view breakdown, print, or export to CSV</small>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
      <button type="button" class="btn btn-ghost btn-sm" onclick="toggleCompCols()">⚙️ Format / Columns</button>
      <button type="button" class="btn btn-accent btn-sm" onclick="exportCompletedCSV()">📄 Print to CSV</button>
      <button type="button" class="btn btn-primary btn-sm" onclick="printCompletedTable()">🖨️ Print Table</button>
    </div>
  </div>

  <div class="dash-filters comp-hide-print" style="margin-bottom:10px;">
    <div class="f-item" style="max-width:150px;"><label>From Date</label><input type="date" id="comp-from" /></div>
    <div class="f-item" style="max-width:150px;"><label>To Date</label><input type="date" id="comp-to" /></div>
    <div class="f-item" style="max-width:190px;">
      <label>Brand Filter</label>
      <select id="comp-brand">
        <option value="ALL">All Brands</option>
        <option value="house">Has House Brand (Dakki)</option>
        <option value="outside">Has Outside Brand (Licensed)</option>
      </select>
    </div>
    <div class="f-item" style="flex:1.6; min-width:220px;"><label>Search (PO#, JO#, Dealer, City, Bank, Cheque)</label><input type="text" id="comp-search" placeholder="Search completed transactions..." /></div>
    <div><button type="button" class="btn btn-ghost btn-sm" onclick="resetCompletedFilters()">Reset</button></div>
  </div>

  <div id="comp-col-panel" class="card comp-hide-print" style="display:none; margin-bottom:10px; padding:12px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
      <strong style="color:var(--dakki-navy);">Format Columns for Completed Transactions</strong>
      <div style="display:flex; gap:6px; flex-wrap:wrap;">
        <button type="button" class="btn btn-ghost btn-sm" onclick="applyCompPreset('all')">All Columns</button>
        <button type="button" class="btn btn-ghost btn-sm" onclick="applyCompPreset('standard')">Standard</button>
        <button type="button" class="btn btn-ghost btn-sm" onclick="applyCompPreset('accounting')">Accounting / PDC</button>
      </div>
    </div>
    <div id="comp-col-checkboxes" style="display:flex; flex-wrap:wrap; gap:6px;"></div>
  </div>

  <div class="card card-fill">
    <div class="action-bar comp-hide-print">
      <div class="selected-info">Selected Transaction: <strong id="comp-selected-label">None (click a row to select)</strong></div>
      <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <button type="button" class="btn btn-accent btn-sm" id="btn-comp-view" disabled onclick="viewSelectedCompleted()">👁️ View Breakdown</button>
        <button type="button" class="btn btn-primary btn-sm" id="btn-comp-edit" disabled onclick="editSelectedCompleted()">📝 Edit JO / Details</button>
      </div>
    </div>

    <div class="table-wrap table-wrap-tall">
      <table>
        <thead id="completed-thead"></thead>
        <tbody id="completed-tbody"></tbody>
        <tfoot id="completed-tfoot"></tfoot>
      </table>
    </div>
  </div>
</section>