<section id="tab-reports" class="tab-panel">
  <div class="page-header rep-hide-print">
    <div>
      <h2 class="page-title">Custom Reports &amp; CSV Builder</h2>
      <small style="color:var(--muted);">Group by PO, Item, Brand (House vs. Outside), Dealer, or Month • Customize columns &amp; Print to CSV</small>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <button type="button" class="btn btn-ghost btn-sm" onclick="toggleCustomizeCols()">⚙️ Customize Columns</button>
      <button type="button" class="btn btn-accent btn-sm" onclick="exportCustomReportCSV()">📄 Print to CSV</button>
      <button type="button" class="btn btn-primary btn-sm" onclick="printCustomReport()">🖨️ Print Report</button>
    </div>
  </div>

  <div class="brand-summary-bar" id="rep-summary-bar"></div>

  <div class="dash-filters rep-hide-print" style="margin-bottom:10px;">
    <div class="f-item" style="min-width:205px;">
      <label>Report Format / Group By</label>
      <select id="rep-mode">
        <option value="PO">Transaction Records (By PO)</option>
        <option value="ITEMS">Detailed SKU Ledger (By Item)</option>
        <option value="BRAND">Brand Summary (House vs. Outside)</option>
        <option value="DEALER">Dealer Summary</option>
        <option value="MONTH">Monthly Summary</option>
      </select>
    </div>
    <div class="f-item" style="max-width:145px;"><label>From Date</label><input type="date" id="rep-from" /></div>
    <div class="f-item" style="max-width:145px;"><label>To Date</label><input type="date" id="rep-to" /></div>
    <div class="f-item" style="max-width:175px;">
      <label>Brand Filter</label>
      <select id="rep-brand">
        <option value="ALL">All Brands</option>
        <option value="house">House Brands (Dakki)</option>
        <option value="outside">Outside Brands (Licensed)</option>
      </select>
    </div>
    <div class="f-item" style="max-width:165px;">
      <label>PO Status</label>
      <select id="rep-status">
        <option value="ALL">All (Excl. Cancelled)</option>
        <option value="Served">Completed Only (Served)</option>
        <option value="PENDING">Active / Pending Only</option>
        <option value="Cancelled">Cancelled</option>
      </select>
    </div>
    <div class="f-item" style="flex:1.5; min-width:190px;"><label>Search (PO#, JO#, Dealer, City, Item)</label><input type="text" id="rep-search" placeholder="Search records..." /></div>
    <div><button type="button" class="btn btn-ghost btn-sm" onclick="resetReportFilters()">Reset</button></div>
  </div>

  <div id="rep-col-panel" class="card rep-hide-print" style="display:none; margin-bottom:10px; padding:12px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
      <strong style="color:var(--dakki-navy);">Customize Columns for <span id="rep-col-mode-lbl">By PO</span></strong>
      <div style="display:flex; gap:6px; flex-wrap:wrap;">
        <button type="button" class="btn btn-ghost btn-sm" onclick="applyColPreset('all')">All Columns</button>
        <button type="button" class="btn btn-ghost btn-sm" onclick="applyColPreset('standard')">Standard</button>
        <button type="button" class="btn btn-ghost btn-sm" onclick="applyColPreset('accounting')">Accounting / PDC</button>
        <button type="button" class="btn btn-ghost btn-sm" onclick="applyColPreset('mainoffice')">Main Office JO</button>
      </div>
    </div>
    <div id="rep-col-checkboxes" style="display:flex; flex-wrap:wrap; gap:6px;"></div>
  </div>

  <div class="split-pane" id="rep-split-wrap">
    <div class="card pane-card">
      <div class="table-wrap table-wrap-tall">
        <table>
          <thead id="rep-thead"></thead>
          <tbody id="rep-tbody"></tbody>
          <tfoot id="rep-tfoot"></tfoot>
        </table>
      </div>
    </div>

    <div class="card pane-card" id="rep-right-pane">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-shrink:0;">
        <h3 style="margin:0; color:var(--dakki-navy);">Transaction Breakdown</h3>
        <button type="button" class="btn btn-accent btn-sm" id="btn-rep-shot" disabled onclick="openReportSelectedShot()">📸 Pop-Out Screenshot</button>
      </div>
      <div id="rep-breakdown-body" style="flex:1; display:flex; flex-direction:column; min-height:0;">
        <div style="flex:1; display:flex; align-items:center; justify-content:center; color:var(--muted); border:1.5px dashed var(--border); border-radius:8px; padding:24px;">
          Click any PO transaction on the left to inspect its full itemized breakdown.
        </div>
      </div>
    </div>
  </div>
</section>