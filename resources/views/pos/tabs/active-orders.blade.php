<section id="tab-orders" class="tab-panel">
  <div class="page-header">
    <div>
      <h2 class="page-title">Active Orders &amp; PO Breakdown</h2>
      <small style="color:var(--muted);">Pending / Partial orders awaiting Main Office JO#, shipment, or full payment</small>
    </div>
    <button type="button" class="btn btn-primary" onclick="switchTab('new-po')">➕ New Purchase Order</button>
  </div>

  <div class="split-pane">
    <div class="card pane-card">
      <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:10px; flex-shrink:0;">
        <select id="order-status-filter" style="max-width:215px;">
          <option value="PENDING">Active (Unserved &amp; Partial)</option>
          <option value="Unserved">Unserved Only</option>
          <option value="Partial">Partial Only</option>
          <option value="Cancelled">Cancelled</option>
          <option value="ALL">All (Incl. Completed)</option>
        </select>
        <input type="text" id="order-search" placeholder="Search PO Control#, JO#, City, Dealer..." style="flex:1; min-width:180px;" />
      </div>

      <div class="action-bar">
        <div class="selected-info">Selected: <strong id="ord-selected-label">None</strong></div>
        <div style="display:flex; gap:6px; flex-wrap:wrap;">
          <button type="button" class="btn btn-primary btn-sm" id="btn-ord-fulfill" disabled onclick="openFulfillmentModal()">📝 Update JO / Shipped / Served</button>
          <button type="button" class="btn btn-warn btn-sm" id="btn-ord-cancel" disabled onclick="toggleCancelSelectedOrder()">🚫 Cancel / Restore</button>
        </div>
      </div>

      <div class="table-wrap table-wrap-tall">
        <table id="orders-table">
          <thead>
            <tr><th>PO Control #</th><th>PO Date</th><th>JO #</th><th>Dealer</th><th class="num">Qty</th><th class="num">Net (-5%)</th><th class="num">Unserved</th><th>Status</th></tr>
          </thead>
          <tbody>
            @forelse($orders as $o)
              <tr class="order-row selectable" data-id="{{ $o->id }}" data-status="{{ $o->status }}"
                  onclick="selectOrderRow({{ $o->id }}, this)"
                  style="{{ $o->is_cancelled ? 'opacity:0.55;' : '' }}">
                <td><span class="po-sky">{{ $o->display_control_no }}</span></td>
                <td>{{ $o->order_date->format('Y-m-d') }}</td>
                <td>{!! $o->jo_number ? '<strong>'.e($o->jo_number).'</strong>' : '<span class="badge b-pending">Pending</span>' !!}</td>
                <td><strong>{{ $o->dealer_name_snapshot }}</strong><div style="font-size:11px; color:var(--muted);">{{ $o->courier }} • SF {{ number_format($o->shipping_fee, 0) }}</div></td>
                <td class="num">{{ $o->total_qty }}</td>
                <td class="num"><strong>₱{{ number_format($o->net_amount, 2) }}</strong></td>
                <td class="num" style="font-weight:700; color:{{ $o->unserved_net > 0 ? 'var(--danger)' : 'var(--success)' }};">₱{{ number_format($o->unserved_net, 2) }}</td>
                <td>
                  @php $bClass = match($o->status) { 'Served' => 'b-served', 'Partial' => 'b-partial', 'Cancelled' => 'b-cancel', default => 'b-unserved' }; @endphp
                  <span class="badge {{ $bClass }}">{{ $o->status }}</span>
                </td>
              </tr>
            @empty
              <tr><td colspan="8" style="text-align:center; padding:24px; color:var(--muted);">No POs saved yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="card pane-card">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px; flex-shrink:0;">
        <h3 style="margin:0; color:var(--dakki-navy);">Order Breakdown</h3>
        <button type="button" class="btn btn-accent btn-sm" id="btn-pane-shot" disabled onclick="viewSelectedOrder()">📸 Pop-Out Screenshot</button>
      </div>
      <div id="right-breakdown-body" style="flex:1; display:flex; flex-direction:column; min-height:0;">
        <div style="flex:1; display:flex; align-items:center; justify-content:center; color:var(--muted); border:1.5px dashed var(--border); border-radius:8px; padding:24px;">
          Select any Active Order on the left to view its itemized breakdown here.
        </div>
      </div>
    </div>
  </div>
</section>