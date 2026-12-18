<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dakki-Order-Management-System</title>
  <link rel="stylesheet" href="{{ asset('css/dakki.css') }}" />
</head>
<body>
  <div class="app-shell">
    <aside class="sidebar no-print">
      <div>
        <div class="brand-box">
          <div class="dakki-wordmark">dakki <span class="dakki-dot"></span></div>
          <span class="dakki-tagline">Comfort Made For You!</span>
          <span class="brand-sub">Davao Branch (Code 18) • OMS</span>
        </div>

        <nav class="side-nav">
          <button type="button" class="tab-btn active" data-tab="dashboard"><span>📊 Dashboard</span></button>
          <button type="button" class="tab-btn" data-tab="orders"><span>📦 Active Orders</span><span class="nav-count">{{ $ongoingCount }}</span></button>
          <button type="button" class="tab-btn" data-tab="completed"><span>✅ Completed Transactions</span><span class="nav-count">{{ $servedCount }}</span></button>
          <button type="button" class="tab-btn" data-tab="reports"><span>📊 Custom Reports &amp; CSV</span></button>
          <button type="button" class="tab-btn" data-tab="new-po"><span>➕ New Purchase Order</span></button>
          <button type="button" class="tab-btn" data-tab="catalog"><span>🏷️ Catalog &amp; Inventory</span><span class="nav-count">{{ $products->count() }}</span></button>
          <button type="button" class="tab-btn" data-tab="dealers"><span>👥 Dealers</span><span class="nav-count">{{ $dealers->count() }}</span></button>
        </nav>
      </div>

      <div class="side-footer">
        <button type="button" class="btn btn-ghost btn-sm" style="width:100%;" onclick="document.getElementById('modal-import').classList.add('open')">📥 Import Excel CSV</button>
        <a href="{{ route('orders.csv') }}" class="btn btn-accent btn-sm" style="width:100%;">⬇ Export All CSV</a>
      </div>
    </aside>

    <main class="content" id="app-main">
      @if(session('success'))
        <div class="alert alert-ok no-print">
          <span>{{ session('success') }}</span>
          @if(session('created_order_id'))
            <button type="button" class="btn btn-primary btn-sm" onclick="openPoModalById({{ session('created_order_id') }})">📸 Pop-Out Screenshot View</button>
          @endif
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-err no-print">
          <strong>Please check the form:</strong>
          <ul style="margin:6px 0 0 18px; padding:0;">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  @stack('modals')
  @stack('scripts')
</body>
</html>