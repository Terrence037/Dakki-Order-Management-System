<section id="tab-new-po" class="tab-panel">
  <div class="page-header"><h2 class="page-title">New Purchase Order</h2></div>
  <form action="{{ route('orders.store') }}" method="POST" id="po-form" style="display:flex; flex-direction:column; flex:1; min-height:0;">
    @csrf
    <input type="hidden" name="dealer_id" id="po-dealer-id" />
    <input type="hidden" name="city" id="po-city" />
    <input type="hidden" name="po_number" id="po-number" />
    <input type="hidden" name="order_date" id="po-date" value="{{ date('Y-m-d') }}" />
    <input type="hidden" name="region" id="po-region" value="mindanao" />
    <input type="hidden" name="courier" id="po-courier" value="SPX" />
    <input type="hidden" name="remarks" id="po-remarks" />
    <input type="hidden" name="bank_name" id="po-bank" />
    <input type="hidden" name="cheque_no" id="po-cheque" />
    <input type="hidden" name="due_date" id="po-duedate" />
    <div id="hidden-items-container"></div>

    <div class="split-pane">
      <div class="card pane-card">
        <div class="item-entry-bar">
          <div class="col" style="flex:2.4; min-width:230px;">
            <label>1. Search Item (Select in Pop-Up to Register Here)</label>
            <div class="search-trigger">
              <input type="text" id="registered-item-bar" class="clickable-input" readonly placeholder="Click to search & select item..." onclick="openItemSearchModal()" />
              <button type="button" class="btn btn-accent btn-sm" onclick="openItemSearchModal()">🔍 Search</button>
            </div>
          </div>
          <div class="col" style="max-width:105px;"><label>2. Qty</label><input type="number" id="registered-item-qty" min="1" placeholder="Qty" disabled /></div>
          <div><button type="button" class="btn btn-primary" id="btn-enter-item" disabled onclick="enterRegisteredItem()">↵ Enter</button></div>
          <div><button type="button" class="btn btn-ghost btn-sm" onclick="addCustomLine()">+ Custom</button></div>
        </div>

        <div class="action-bar">
          <div class="selected-info">Selected Line: <strong id="draft-selected-label">None (click row to select)</strong></div>
          <div style="display:flex; gap:6px;">
            <button type="button" class="btn btn-primary btn-sm" id="btn-draft-qty" disabled onclick="openDraftQtyModal()">✏️ Edit Qty</button>
            <button type="button" class="btn btn-danger btn-sm" id="btn-draft-del" disabled onclick="removeSelectedDraftLine()">🗑️ Remove</button>
          </div>
        </div>

        <div class="table-wrap table-wrap-tall">
          <table>
            <thead><tr><th>Code</th><th>Item</th><th>Size</th><th class="num">Qty</th><th class="num">Wholesale</th><th class="num">Gross</th><th class="num">Disc %</th><th class="num">Net Total</th><th>MOQ</th></tr></thead>
            <tbody id="draft-tbody"></tbody>
          </table>
        </div>
      </div>

      <div class="card pane-card">
        <div class="shot-card" style="border:none; padding:0; justify-content:space-between;">
          <div>
            <div class="po-sky-banner po-sky-clickable" style="margin-bottom:12px;" onclick="openPoInfoModal()" title="Click to select Dealer & PO Info">
              <div>
                <strong id="live-b-dealer" style="font-size:15px;">Select Dealer ▾</strong><br/>
                <small id="live-b-meta">Click here to set Dealer, City, PO #, Courier &amp; Terms</small>
              </div>
              <div style="text-align:right;">
                <small style="display:block; font-weight:700; opacity:0.8; font-size:10px;">PO CONTROL #</small>
                <span id="live-b-ctrl" style="font-size:16px; font-weight:800;">CITY - 18-MMNN</span>
              </div>
            </div>

            <div class="row" style="margin-bottom:8px;">
              <div class="col">
                <label>Est. Shipping Fee (₱)</label>
                <input type="number" step="0.01" name="shipping_fee" id="po-sf" value="0" />
                <label style="font-weight:normal; margin-top:4px; display:flex; gap:6px; align-items:center;"><input type="checkbox" id="po-sf-auto" checked style="width:auto;" /> Auto-compute SF</label>
              </div>
              <div class="col"><label>Rebate Offset (₱)</label><input type="number" step="0.01" name="rebate_deduction" id="po-rebate" value="0" /></div>
            </div>
          </div>

          <div>
            <div class="shot-box">
              <div class="shot-line"><span>Line Items / Total Qty:</span><strong id="draft-qty">0 pcs</strong></div>
              <div class="shot-line"><span>Gross Amount:</span><strong id="draft-gross">₱0.00</strong></div>
              <div class="shot-line"><span>Net Amount (-5%):</span><strong id="draft-net">₱0.00</strong></div>
              <div class="shot-line"><span>Est. Shipping Fee:</span><span id="draft-sf-lbl">₱0.00</span></div>
              <div class="shot-line"><span>Less Rebate Offset:</span><span id="draft-reb-lbl">-₱0.00</span></div>
              <div class="shot-line big"><span>Net + SF - Rebate:</span><span id="draft-grand">₱0.00</span></div>
            </div>
            <div style="margin-top:12px;"><button type="submit" class="btn btn-success" style="width:100%; padding:11px;" onclick="return prepareSubmit()">💾 Save Purchase Order</button></div>
          </div>
        </div>
      </div>
    </div>
  </form>
</section>