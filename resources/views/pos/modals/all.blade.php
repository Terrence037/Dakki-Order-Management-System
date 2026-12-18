<form id="cancel-order-form" method="POST" style="display:none;">@csrf @method('PATCH')</form>

<!-- MODAL: DEALER & PO INFO -->
<div id="modal-po-info" class="modal-backdrop">
  <div class="modal">
    <div class="modal-head">
      <div><h3>Dealer &amp; Purchase Order Info</h3><small style="color:var(--muted);">JO #, JO Date &amp; Date Shipped are added later when Main Office returns them</small></div>
      <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-po-info')">✕</button>
    </div>
    <div class="modal-body">
      <div class="po-sky-banner">
        <div><small style="display:block; font-weight:700; text-transform:uppercase; opacity:0.8;">PO Control Number</small><strong id="m-ctrl-preview" style="font-size:18px;">CITY - 18-MMNN</strong></div>
        <small>CITY - 18 (Davao Code) - Month/Seq</small>
      </div>
      <div class="row">
        <div class="col" style="flex:2; min-width:240px;">
          <label>Dealer *</label>
          <input type="hidden" id="m-dealer-id" />
          <input type="text" id="m-dealer-display" class="clickable-input" readonly placeholder="🔍 Click here to search & select dealer (141+)..." onclick="openDealerSearchModal()" />
        </div>
        <div class="col"><label>City *</label><input type="text" id="m-city" placeholder="e.g. TAGUM" style="text-transform:uppercase;" /></div>
      </div>
      <div class="row">
        <div class="col"><label>PO # (18-MMNN) *</label><input type="text" id="m-po-number" /></div>
        <div class="col"><label>PO Date *</label><input type="date" id="m-po-date" value="{{ date('Y-m-d') }}" /></div>
        <div class="col"><label>Region (SF)</label><select id="m-region"><option value="mindanao">Mindanao</option><option value="visayas">Visayas</option></select></div>
        <div class="col"><label>Courier</label><select id="m-courier"><option value="SPX">SPX</option><option value="J&T">J&amp;T</option><option value="FLASH">FLASH</option><option value="Southsea Cargo">Southsea Cargo</option></select></div>
      </div>
      <div class="row">
        <div class="col"><label>Payment Terms / Remarks</label><input type="text" id="m-remarks" placeholder="e.g. PDC 60 Days" /></div>
        <div class="col"><label>Bank Name <small>(Opt.)</small></label><input type="text" id="m-bank" placeholder="BDO / RCBC" /></div>
        <div class="col"><label>Cheque # <small>(Opt.)</small></label><input type="text" id="m-cheque" /></div>
        <div class="col"><label>Due Date <small>(Opt.)</small></label><input type="date" id="m-duedate" /></div>
      </div>
      <div style="text-align:right; margin-top:14px; display:flex; justify-content:flex-end; gap:8px;">
        <button type="button" class="btn btn-ghost" onclick="closeModal('modal-po-info')">Cancel</button>
        <button type="button" class="btn btn-success" onclick="applyPoInfoModal()">Apply &amp; Add Items →</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: DEALER SEARCH -->
<div id="modal-dealer-search" class="modal-backdrop modal-top">
  <div class="modal">
    <div class="modal-head"><h3>Select Dealer (141+ Registered)</h3><button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-dealer-search')">✕</button></div>
    <div class="modal-body">
      <div style="margin-bottom:12px;"><input type="text" id="dealer-modal-q" placeholder="Search dealer name, city, region, or courier..." /></div>
      <div class="table-wrap" style="max-height:55vh; overflow-y:auto;">
        <table><thead><tr><th>Dealer Name</th><th>City</th><th>Region</th><th>Courier</th><th>Select</th></tr></thead><tbody id="dealer-modal-tbody"></tbody></table>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: ITEM SEARCH -->
<div id="modal-item-search" class="modal-backdrop modal-mid">
  <div class="modal modal-xl">
    <div class="modal-head">
      <div><h3>Select Item from Inventory</h3><small style="color:var(--muted);">Click any item to register it into the search bar, then enter Qty &amp; press Enter</small></div>
      <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-item-search')">✕</button>
    </div>
    <div class="modal-body">
      <div class="row" style="margin-bottom:12px;">
        <div class="col" style="flex:2; min-width:240px;"><label>Search (Name, SKU/Code, Size, or Category)</label><input type="text" id="item-modal-q" placeholder="Type e.g. Kitty, 96499, King Colored, Contour, Paper Bag..." /></div>
        <div class="col" style="max-width:220px;"><label>Category</label><select id="item-modal-cat"></select></div>
        <div class="col" style="max-width:170px;"><label>SKU Status</label><select id="item-modal-code"><option value="ALL">All Items</option><option value="CODED">Has Code Only</option><option value="UNCODED">No Code (Uncoded)</option></select></div>
      </div>
      <div class="table-wrap" style="max-height:58vh; overflow-y:auto;">
        <table>
          <thead><tr><th>Item &amp; Photo</th><th>Code / SKU</th><th>Category &amp; Size</th><th class="num">MOQ</th><th class="num">SRP</th><th class="num">Wholesale</th><th class="num">Net (-5%)</th><th class="num">SF (Mind SPX/J&amp;T)</th><th>Select</th></tr></thead>
          <tbody id="item-modal-tbody"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: EDIT DRAFT LINE QTY -->
<div id="modal-draft-qty" class="modal-backdrop modal-mid">
  <div class="modal modal-sm">
    <div class="modal-head"><h3>Edit Line Quantity</h3><button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-draft-qty')">✕</button></div>
    <div class="modal-body">
      <p id="draft-qty-item-name" style="margin-top:0; font-weight:700;"></p>
      <label>Quantity *</label><input type="number" min="1" id="draft-qty-input" />
      <div style="text-align:right; margin-top:14px;">
        <button type="button" class="btn btn-ghost" onclick="closeModal('modal-draft-qty')">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="saveDraftQtyModal()">Update Qty</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: UPDATE MAIN OFFICE JO#, JO DATE, DATE SHIPPED & SERVED -->
<div id="modal-fulfillment" class="modal-backdrop">
  <div class="modal">
    <div class="modal-head"><h3>Update Main Office JO, Shipping &amp; Served Details</h3><button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-fulfillment')">✕</button></div>
    <div class="modal-body">
      <form id="fulfill-order-form" method="POST">
        @csrf @method('PATCH')
        <div class="po-sky-banner" style="margin-bottom:14px;"><strong id="fulfill-po-label">PO Control #</strong><small id="fulfill-dealer-label"></small></div>
        <div class="row">
          <div class="col"><label>JO # (From Main Office)</label><input type="text" name="jo_number" id="f-jo-no" placeholder="Enter JO #" /></div>
          <div class="col"><label>JO Date</label><input type="date" name="jo_date" id="f-jo-date" /></div>
          <div class="col"><label>Date Shipped</label><input type="date" name="date_shipped" id="f-ship-date" /></div>
          <div class="col"><label>Served Net Amount (₱) *</label><input type="number" step="0.01" min="0" name="served_net" id="f-served" required /></div>
        </div>
        <div class="row">
          <div class="col"><label>Bank Name</label><input type="text" name="bank_name" id="f-bank" /></div>
          <div class="col"><label>Cheque No.</label><input type="text" name="cheque_no" id="f-cheque" /></div>
          <div class="col"><label>Due Date</label><input type="date" name="due_date" id="f-due" /></div>
          <div class="col"><label>Remarks / Terms</label><input type="text" name="remarks" id="f-remarks" /></div>
        </div>
        <div style="text-align:right; margin-top:14px;">
          <button type="button" class="btn btn-ghost" onclick="closeModal('modal-fulfillment')">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Updates</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL: PRODUCT (INVENTORY PRICE EDITOR) -->
<div id="modal-product" class="modal-backdrop">
  <div class="modal">
    <div class="modal-head"><h3 id="prod-modal-title">Add / Edit Inventory Item</h3><button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-product')">✕</button></div>
    <div class="modal-body">
      <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id" id="mp-id" />
        <div class="row">
          <div class="col" style="flex:2;"><label>Item Name *</label><input type="text" name="name" id="mp-name" required /></div>
          <div class="col"><label>Code / SKU (Optional)</label><input type="text" name="code" id="mp-code" placeholder="Leave blank if uncoded" /></div>
        </div>
        <div class="row">
          <div class="col"><label>Brand Type *</label><select name="brand_type" id="mp-brand"><option value="house">House Brand (Dakki)</option><option value="outside">Outside Brand (Licensed)</option></select></div>
          <div class="col"><label>Category *</label><input type="text" name="category" id="mp-cat" required value="Dakki Essentials" /></div>
          <div class="col"><label>Size</label><input type="text" name="size" id="mp-size" placeholder='20" x 30"' /></div>
          <div class="col" style="max-width:100px;"><label>MOQ *</label><input type="number" name="moq" id="mp-moq" min="1" value="1" required /></div>
        </div>
        <div class="row">
          <div class="col"><label>SRP (₱) *</label><input type="number" step="0.01" name="srp" id="mp-srp" value="0" required /></div>
          <div class="col"><label>Wholesale Price (₱) *</label><input type="number" step="0.01" name="wholesale_price" id="mp-ws" value="0" required /></div>
          <div class="col"><label>Disc % *</label><input type="number" step="0.1" name="default_discount" id="mp-disc" value="5" required /></div>
        </div>
        <div class="row">
          <div class="col"><label>Mindanao SPX SF</label><input type="number" step="0.01" name="sf_mindanao_spx" id="mp-mspx" value="0" /></div>
          <div class="col"><label>Mindanao J&amp;T SF</label><input type="number" step="0.01" name="sf_mindanao_jnt" id="mp-mjnt" value="0" /></div>
          <div class="col"><label>Visayas SPX SF</label><input type="number" step="0.01" name="sf_visayas_spx" id="mp-vspx" value="0" /></div>
          <div class="col"><label>FLASH SF</label><input type="number" step="0.01" name="sf_flash" id="mp-flash" value="0" /></div>
        </div>
        <div class="row">
          <div class="col">
            <label>Photo Upload (Stored in DB so Render restarts keep it)</label>
            <input type="file" accept="image/*" onchange="compressImg(event)" />
            <input type="hidden" name="image_data" id="mp-img" />
          </div>
        </div>
        <div style="text-align:right; margin-top:12px;">
          <button type="button" class="btn btn-ghost" onclick="closeModal('modal-product')">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Inventory Item</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL: IMPORT EXCEL CSV -->
<div id="modal-import" class="modal-backdrop">
  <div class="modal">
    <div class="modal-head"><h3>Import Excel Data into MySQL</h3><button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-import')">✕</button></div>
    <div class="modal-body">
      <p style="margin-top:0; color:var(--muted);">Save any sheet from your Excel workbook as <strong>CSV (Comma delimited)</strong> and upload it here. Duplicate <code>PO #</code> rows are skipped automatically.</p>
      <form action="{{ route('orders.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Select CSV File *</label><input type="file" name="csv_file" accept=".csv,.txt" required />
        <div style="text-align:right; margin-top:14px;">
          <button type="button" class="btn btn-ghost" onclick="closeModal('modal-import')">Cancel</button>
          <button type="submit" class="btn btn-primary">Import into Database</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL: FULL-SIZE SCREENSHOT BREAKDOWN -->
<div id="modal-po" class="modal-backdrop">
  <div class="modal modal-xl">
    <div class="modal-head no-print">
      <div><h3>Purchase Order Breakdown (Screenshot View)</h3><small style="color:var(--muted);">Press <code>Win + Shift + S</code> on the card below, or click Print</small></div>
      <div style="display:flex; gap:8px;">
        <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">🖨️ Print</button>
        <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-po')">✕</button>
      </div>
    </div>
    <div class="modal-body" id="po-print-body"></div>
  </div>
</div>