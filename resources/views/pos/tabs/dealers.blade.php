<section id="tab-dealers" class="tab-panel">
  <div class="page-header">
    <h2 class="page-title">Master Dealer Directory</h2>
    <input type="text" id="dealer-tab-search" placeholder="Filter dealers..." style="width:260px;" />
  </div>
  <div class="card card-fill">
    <form action="{{ route('dealers.store') }}" method="POST" class="row" style="align-items:flex-end; flex-shrink:0;">
      @csrf
      <div class="col" style="flex:2;"><label>Dealer Name *</label><input type="text" name="name" required placeholder="LASTNAME, FIRSTNAME M." /></div>
      <div class="col"><label>City</label><input type="text" name="city" placeholder="e.g. TAGUM" /></div>
      <div class="col"><label>Region</label><select name="region"><option value="mindanao">Mindanao</option><option value="visayas">Visayas</option></select></div>
      <div class="col"><label>Default Courier</label><select name="default_courier"><option value="SPX">SPX</option><option value="J&T">J&amp;T</option><option value="FLASH">FLASH</option><option value="Southsea Cargo">Southsea Cargo</option></select></div>
      <div class="col"><label>Notes</label><input type="text" name="notes" /></div>
      <div><button class="btn btn-primary">+ Add Dealer</button></div>
    </form>
    <div class="table-wrap table-wrap-tall" style="margin-top:8px;">
      <table>
        <thead><tr><th>#</th><th>Name</th><th>City</th><th>Region</th><th>Default Courier</th><th>Notes</th></tr></thead>
        <tbody id="dealers-tab-tbody">
          @foreach($dealers as $idx => $d)
            <tr class="dealer-tab-row" data-search="{{ strtolower($d->name.' '.$d->city.' '.$d->region.' '.$d->default_courier.' '.$d->notes) }}">
              <td>{{ $idx + 1 }}</td><td><strong>{{ $d->name }}</strong></td><td>{{ $d->city ?? '—' }}</td><td>{{ strtoupper($d->region) }}</td><td>{{ $d->default_courier }}</td><td>{{ $d->notes ?? '—' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</section>