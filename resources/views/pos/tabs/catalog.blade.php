<section id="tab-catalog" class="tab-panel">
  <div class="page-header">
    <h2 class="page-title">Catalog &amp; Inventory Price Manager</h2>
    <input type="text" id="cat-search" placeholder="Search name, code, category..." style="width:280px;" />
  </div>
  <div class="card card-fill">
    <div class="action-bar">
      <div class="selected-info">Selected Item: <strong id="cat-selected-label">None (click a row to select)</strong></div>
      <div style="display:flex; gap:8px;">
        <button type="button" class="btn btn-primary btn-sm" id="btn-cat-edit" disabled onclick="editSelectedProduct()">✏️ Edit Selected Item / Price</button>
        <button type="button" class="btn btn-success btn-sm" onclick="openProductModal(null)">➕ Add New Item</button>
      </div>
    </div>

    <div class="table-wrap table-wrap-tall">
      <table>
        <thead><tr><th>Item</th><th>Code</th><th>Brand Type</th><th>Category</th><th>Size</th><th class="num">MOQ</th><th class="num">SRP</th><th class="num">Wholesale</th><th class="num">Net (-5%)</th><th class="num">SF (Mind SPX/J&amp;T)</th><th class="num">Tracked Qty</th></tr></thead>
        <tbody id="catalog-tbody">
          @foreach($products as $p)
            <tr class="cat-row selectable" data-id="{{ $p->id }}" data-search="{{ strtolower($p->name.' '.$p->code.' '.$p->category.' '.$p->size.' '.($p->brand_type ?? 'house')) }}"
                onclick="selectCatalogRow({{ $p->id }}, this)"
                ondblclick="selectCatalogRow({{ $p->id }}, this); editSelectedProduct();">
              <td>
                <div style="display:flex; align-items:center; gap:8px;">
                  @if($p->image_data) <img src="{{ $p->image_data }}" class="thumb" /> @else <div class="thumb">IMG</div> @endif
                  <strong>{{ $p->name }}</strong>
                </div>
              </td>
              <td>@if($p->code) <span class="badge b-code">{{ $p->code }}</span> @else <span class="badge b-nocode">NO CODE</span> @endif</td>
              <td>@if(($p->brand_type ?? 'house') === 'outside') <span class="badge b-outside">Outside Brand</span> @else <span class="badge b-house">House Brand</span> @endif</td>
              <td>{{ $p->category }}</td>
              <td>{{ $p->size }}</td>
              <td class="num">{{ $p->moq }}</td>
              <td class="num">₱{{ number_format($p->srp, 2) }}</td>
              <td class="num"><strong>₱{{ number_format($p->wholesale_price, 2) }}</strong></td>
              <td class="num" style="color:var(--primary); font-weight:700;">₱{{ number_format($p->net_price, 2) }}</td>
              <td class="num"><small>₱{{ number_format($p->sf_mindanao_spx, 0) }} / ₱{{ number_format($p->sf_mindanao_jnt, 0) }}</small></td>
              <td class="num"><span class="badge {{ ($p->tracked_qty ?? 0) > 0 ? 'b-served' : 'b-nocode' }}">{{ (int) ($p->tracked_qty ?? 0) }} pcs</span></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</section>