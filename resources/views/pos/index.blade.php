<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Dakki-Order-Management-System</title>
<style>
  :root {
    --dakki-navy: #16134a;
    --dakki-navy-deep: #0f0d36;
    --dakki-cyan: #29abe2;
    --dakki-cyan-soft: #e0f2fe;
    --dakki-cyan-border: #38bdf8;
    --dakki-cyan-text: #0c4a6e;
    --dakki-red: #e11d48;

    --bg: #f8fafc;
    --card: #ffffff;
    --text: #0f172a;
    --muted: #475569;
    --border: #e2e8f0;
    --success: #15803d;
    --success-bg: #dcfce7;
    --warn: #b45309;
    --warn-bg: #fef3c7;
    --danger: #be123c;
    --danger-bg: #ffe4e6;
    --radius: 10px;
  }

  * { box-sizing: border-box; }
  html, body { height: 100%; }
  body {
    margin: 0;
    font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    background: var(--bg);
    color: var(--text);
    font-size: 13.5px;
    line-height: 1.45;
  }

  .app-shell { display: flex; min-height: 100vh; width: 100%; }

  /* SIDEBAR (Expanded by default; minimizable with Dakki mini logo & SVG icons) */
  aside.sidebar {
    width: 252px; flex-shrink: 0;
    background: linear-gradient(180deg, var(--dakki-navy) 0%, var(--dakki-navy-deep) 100%);
    color: #e2e8f0; display: flex; flex-direction: column; justify-content: space-between;
    position: sticky; top: 0; height: 100vh; padding: 16px 14px;
    box-shadow: 2px 0 16px rgba(15, 13, 54, 0.22);
    transition: width 0.18s ease, padding 0.18s ease;
  }
  .brand-box { padding: 4px 8px 14px; border-bottom: 1px solid rgba(255, 255, 255, 0.12); margin-bottom: 12px; }
  .brand-top-row { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
  .dakki-wordmark { font-size: 27px; font-weight: 900; letter-spacing: -0.8px; color: #fff; line-height: 1; display: flex; align-items: center; gap: 8px; }
  .dakki-dot { width: 9px; height: 9px; border-radius: 50%; background: var(--dakki-red); display: inline-block; box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.25); }
  .dakki-tagline { margin-top: 6px; display: inline-block; background: var(--dakki-cyan); color: #082f49; font-weight: 800; font-size: 10px; letter-spacing: 0.6px; padding: 3px 8px; border-radius: 5px; text-transform: uppercase; }
  .brand-sub { color: #cbd5e1; font-size: 11px; margin-top: 7px; display: block; }

  .sidebar-toggle {
    background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.22);
    color: #fff; border-radius: 6px; width: 28px; height: 28px; cursor: pointer;
    display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
  }
  .sidebar-toggle:hover { background: var(--dakki-cyan); color: #082f49; border-color: var(--dakki-cyan); }
  .sidebar-toggle svg { transition: transform 0.18s ease; }

  .dakki-mini-logo {
    display: none; flex-direction: column; align-items: center; justify-content: center;
    background: rgba(255,255,255,0.08); border: 1.5px solid var(--dakki-cyan);
    border-radius: 8px; padding: 6px 4px; width: 100%;
  }
  .dakki-mini-word { font-size: 13px; font-weight: 900; color: #fff; letter-spacing: -0.3px; display: inline-flex; align-items: center; gap: 3px; line-height: 1; }
  .dakki-mini-bar { margin-top: 4px; width: 88%; height: 4px; border-radius: 3px; background: var(--dakki-cyan); }

  .side-nav { display: flex; flex-direction: column; gap: 4px; }
  .tab-btn {
    width: 100%; text-align: left; background: transparent; border: none; border-left: 3px solid transparent;
    color: #cbd5e1; padding: 9px 11px; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer;
    display: flex; justify-content: space-between; align-items: center; gap: 6px; transition: all 0.15s ease;
  }
  .tab-btn:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
  .tab-btn.active { background: rgba(41, 171, 226, 0.18); border-left-color: var(--dakki-cyan); color: #fff; }
  .nav-left { display: inline-flex; align-items: center; gap: 10px; min-width: 0; }
  .nav-ico { width: 18px; height: 18px; flex-shrink: 0; display: inline-block; vertical-align: middle; }
  .nav-count { font-size: 11px; background: rgba(255, 255, 255, 0.16); padding: 2px 7px; border-radius: 999px; flex-shrink: 0; }
  .side-footer { border-top: 1px solid rgba(255, 255, 255, 0.12); padding-top: 12px; display: flex; flex-direction: column; gap: 7px; }
  .btn-import-side { background: #ffffff; color: #0f172a; }
  .btn-import-side:hover { background: #e2e8f0; }

  /* COLLAPSED STATE */
  aside.sidebar.collapsed { width: 76px; padding: 14px 8px; }
  aside.sidebar.collapsed .brand-box { padding: 2px 0 12px; text-align: center; }
  aside.sidebar.collapsed .brand-top-row { flex-direction: column; gap: 8px; }
  aside.sidebar.collapsed .sidebar-toggle svg { transform: rotate(180deg); }
  aside.sidebar.collapsed .dakki-wordmark,
  aside.sidebar.collapsed .dakki-tagline,
  aside.sidebar.collapsed .brand-sub,
  aside.sidebar.collapsed .nav-text,
  aside.sidebar.collapsed .nav-count { display: none !important; }
  aside.sidebar.collapsed .dakki-mini-logo { display: flex !important; }
  aside.sidebar.collapsed .tab-btn { justify-content: center; padding: 10px 6px; }
  aside.sidebar.collapsed .nav-ico { width: 20px; height: 20px; }
  aside.sidebar.collapsed .side-footer .btn { padding: 8px 6px; justify-content: center; }

  /* WORKSPACE */
  main.content { flex: 1; min-width: 0; padding: 16px 18px 18px; display: flex; flex-direction: column; }
  .page-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 12px; flex-shrink: 0; }
  .page-title { margin: 0; font-size: 20px; font-weight: 800; color: var(--dakki-navy); }
  .tab-panel { display: none; }
  .tab-panel.active { display: flex; flex-direction: column; flex: 1; min-height: 0; }

  .card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 14px; margin-bottom: 12px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); }
  .card-fill { flex: 1; display: flex; flex-direction: column; min-height: 0; margin-bottom: 0; }

  .dash-filters {
    display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end;
    background: #fff; border: 1px solid var(--border); border-radius: var(--radius);
    padding: 10px 14px; margin-bottom: 12px; flex-shrink: 0;
  }
  .dash-filters .f-item { flex: 1; min-width: 150px; }

  .kpi-grid { display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(215px, 1fr)); margin-bottom: 12px; flex-shrink: 0; }
  .kpi-card {
    background: var(--card); border: 1px solid var(--border); border-top: 4px solid var(--dakki-navy);
    border-radius: var(--radius); padding: 14px 16px; cursor: pointer; text-align: left; width: 100%; font-family: inherit;
    transition: transform 0.14s ease, box-shadow 0.14s ease, border-color 0.14s ease; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    display: flex; flex-direction: column; justify-content: space-between;
  }
  .kpi-card:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(22, 19, 74, 0.1); border-color: var(--dakki-cyan); }
  .kpi-card.sig-green { border-top-color: var(--success); }
  .kpi-card.sig-amber { border-top-color: #d97706; }
  .kpi-card.sig-red { border-top-color: var(--dakki-red); }
  .kpi-top { display: flex; justify-content: space-between; align-items: center; gap: 6px; }
  .kpi-label { font-size: 11px; color: var(--muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.35px; }
  .kpi-pill { font-size: 10.5px; font-weight: 800; padding: 2px 7px; border-radius: 999px; white-space: nowrap; }
  .pill-green { background: var(--success-bg); color: var(--success); }
  .pill-amber { background: var(--warn-bg); color: var(--warn); }
  .pill-red { background: var(--danger-bg); color: var(--danger); }
  .kpi-val { font-size: 24px; font-weight: 800; margin: 6px 0 4px; color: var(--dakki-navy); font-variant-numeric: tabular-nums; }
  .kpi-sub { font-size: 11.5px; color: var(--muted); }
  .kpi-hint { font-size: 11.5px; color: #0284c7; font-weight: 700; margin-top: 8px; display: flex; justify-content: space-between; border-top: 1px dashed var(--border); padding-top: 6px; }

  .dash-charts-grid { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(320px, 1fr); gap: 12px; margin-bottom: 12px; }
  .dash-bottom-grid { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(320px, 1fr); gap: 12px; flex: 1; }
  .chart-title { margin: 0 0 4px; font-size: 14.5px; font-weight: 800; color: var(--dakki-navy); display: flex; justify-content: space-between; align-items: center; }
  .chart-sub { font-size: 11.5px; color: var(--muted); margin-bottom: 10px; display: block; }

  .bar-row { margin-bottom: 9px; cursor: pointer; padding: 4px 6px; border-radius: 6px; transition: background 0.12s; }
  .bar-row:hover { background: #f1f5f9; }
  .bar-head { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 3px; }
  .bar-track { height: 9px; background: #e2e8f0; border-radius: 999px; overflow: hidden; }
  .bar-fill { height: 100%; background: linear-gradient(90deg, var(--dakki-navy), var(--dakki-cyan)); border-radius: 999px; }

  .alert-item {
    display: flex; justify-content: space-between; align-items: center; gap: 10px;
    padding: 9px 12px; border-radius: 8px; margin-bottom: 8px; border-left: 4px solid transparent; font-size: 12.5px;
  }
  .alert-item.a-red { background: #fff1f2; border-left-color: var(--dakki-red); color: #881337; }
  .alert-item.a-amber { background: #fffbeb; border-left-color: #d97706; color: #78350f; }
  .alert-item.a-green { background: #f0fdf4; border-left-color: var(--success); color: #14532d; }

  .split-pane {
    flex: 1; display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(360px, 1fr);
    gap: 14px; align-items: stretch; min-height: calc(100vh - 88px);
  }
  .pane-card { display: flex; flex-direction: column; height: 100%; margin-bottom: 0; min-height: 0; }

  .po-sky {
    background: var(--dakki-cyan-soft); border: 1.5px solid var(--dakki-cyan-border); color: var(--dakki-cyan-text);
    padding: 3px 9px; border-radius: 6px; font-weight: 800; font-size: 12px; letter-spacing: 0.25px; display: inline-block; white-space: nowrap;
  }
  .po-sky-banner {
    background: linear-gradient(90deg, #bae6fd 0%, #e0f2fe 100%);
    border: 2px solid var(--dakki-cyan-border); color: var(--dakki-cyan-text);
    padding: 10px 14px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 10px; flex-shrink: 0;
  }
  .po-sky-clickable { cursor: pointer; transition: transform 0.12s ease, box-shadow 0.12s ease, border-color 0.12s ease; }
  .po-sky-clickable:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(2, 132, 199, 0.2); border-color: #0284c7; }

  .action-bar {
    background: #f8fafc; border: 1px solid var(--border); border-radius: 8px;
    padding: 8px 12px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; flex-shrink: 0;
  }
  .selected-info { font-size: 12.5px; color: var(--muted); }
  .selected-info strong { color: var(--dakki-navy); }

  .row { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px; }
  .col { flex: 1; min-width: 145px; }
  label { display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px; }
  input, select {
    width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px;
    font-size: 13.5px; font-family: inherit; background: #fff; color: var(--text);
  }
  input:focus, select:focus { outline: 2px solid rgba(41, 171, 226, 0.35); border-color: var(--dakki-cyan); }

  .btn {
    border: none; border-radius: 6px; padding: 8px 13px; font-weight: 700; cursor: pointer;
    font-size: 12.5px; display: inline-flex; align-items: center; justify-content: center; gap: 6px; text-decoration: none;
  }
  .btn:disabled { opacity: 0.42; cursor: not-allowed; }
  .btn-primary { background: var(--dakki-navy); color: #fff; }
  .btn-primary:hover:not(:disabled) { background: #231f6b; }
  .btn-accent { background: var(--dakki-cyan); color: #082f49; }
  .btn-accent:hover:not(:disabled) { background: #38bdf8; }
  .btn-success { background: var(--success); color: #fff; }
  .btn-warn { background: #d97706; color: #fff; }
  .btn-danger { background: var(--dakki-red); color: #fff; }
  .btn-ghost { background: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; }
  .btn-sm { padding: 5px 10px; font-size: 12px; }

  .table-wrap { width: 100%; flex: 1; overflow: auto; border: 1px solid var(--border); border-radius: 8px; background: #fff; }
  .table-wrap-tall { max-height: calc(100vh - 205px); }
  table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
  th, td { padding: 8px 10px; border-bottom: 1px solid var(--border); text-align: left; vertical-align: middle; }
  thead th {
    position: sticky; top: 0; z-index: 2; background: #f1f5f9;
    font-weight: 700; color: #1e293b; white-space: nowrap; font-size: 12px; box-shadow: inset 0 -1px 0 var(--border);
  }
  tr.selectable { cursor: pointer; }
  tr.selectable:hover td { background: #f8fafc; }
  tr.selectable.selected td { background: #e0f2fe !important; border-bottom-color: #7dd3fc; }
  .num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
  .cust-addr { font-size: 11px; color: var(--muted); display: block; margin-top: 2px; }

  .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; }
  .b-served { background: var(--success-bg); color: var(--success); }
  .b-partial { background: var(--warn-bg); color: var(--warn); }
  .b-unserved { background: var(--danger-bg); color: var(--danger); }
  .b-cancel { background: #e2e8f0; color: #475569; text-decoration: line-through; }
  .b-nocode { background: #f1f5f9; color: #64748b; border: 1px dashed #cbd5e1; }
  .b-code { background: #e0e7ff; color: #1e1b4b; font-family: monospace; }
  .b-pending { background: #f1f5f9; color: #64748b; font-style: italic; }

  .alert { padding: 10px 14px; border-radius: 8px; margin-bottom: 12px; font-size: 13px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; flex-shrink: 0; }
  .alert-ok { background: var(--success-bg); color: var(--success); border: 1px solid #86efac; }
  .alert-err { background: var(--danger-bg); color: var(--danger); border: 1px solid #fca5a5; display: block; }
  .thumb { width: 38px; height: 38px; border-radius: 6px; object-fit: cover; border: 1px solid var(--border); background: #f8fafc; display: inline-flex; align-items: center; justify-content: center; font-size: 10px; color: #64748b; flex-shrink: 0; }

  .modal-backdrop { position: fixed; inset: 0; background: rgba(15, 13, 54, 0.62); display: none; align-items: center; justify-content: center; z-index: 50; padding: 16px; }
  .modal-backdrop.open { display: flex; }
  .modal-backdrop.modal-mid { z-index: 65; }
  .modal-backdrop.modal-top { z-index: 80; background: rgba(15, 13, 54, 0.74); }
  .modal { background: #fff; border-radius: 12px; max-width: 820px; width: 100%; max-height: 92vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 24px 60px rgba(0, 0, 0, 0.32); }
  .modal-xl { max-width: 1120px; }
  .modal-sm { max-width: 500px; }
  .modal-head { display: flex; justify-content: space-between; align-items: center; padding: 14px 20px; border-bottom: 1px solid var(--border); background: #f8fafc; }
  .modal-head h3 { margin: 0; color: var(--dakki-navy); }
  .modal-body { padding: 16px 20px; overflow-y: auto; }
  .search-trigger { display: flex; gap: 8px; align-items: center; }
  .clickable-input { cursor: pointer; background: #fff; }

  .item-entry-bar {
    background: #f0f9ff; border: 1.5px solid #bae6fd; border-radius: 8px;
    padding: 10px 12px; margin-bottom: 10px; display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; flex-shrink: 0;
  }

  .shot-card { background: #fff; border: 1.5px solid #cbd5e1; border-radius: 10px; padding: 14px; display: flex; flex-direction: column; flex: 1; }
  .shot-meta {
    display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px;
    background: #f8fafc; border: 1px solid var(--border); border-radius: 8px;
    padding: 10px 12px; margin-bottom: 10px; font-size: 12px; flex-shrink: 0;
  }
  .shot-meta small { display: block; color: var(--muted); font-weight: 700; text-transform: uppercase; font-size: 10px; }
  .shot-box { background: #f0f9ff; border: 1.5px solid #7dd3fc; border-radius: 8px; padding: 10px 14px; margin-top: 10px; flex-shrink: 0; }
  .shot-line { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 4px; font-size: 12.5px; }
  .shot-line.big { font-size: 15px; font-weight: 800; color: var(--dakki-navy); border-top: 1px solid #bae6fd; padding-top: 6px; margin-top: 6px; }

  @media (max-width: 1080px) {
    .split-pane, .dash-charts-grid, .dash-bottom-grid { grid-template-columns: 1fr; min-height: auto; }
  }
  @media (max-width: 820px) {
    .app-shell { flex-direction: column; }
    aside.sidebar { width: 100% !important; height: auto; position: static; }
    .side-nav { flex-direction: row; flex-wrap: wrap; }
    .tab-btn { width: auto; flex: 1; min-width: 135px; }
  }
  @media print {
    aside.sidebar, main.content, .no-print { display: none !important; }
    .modal-backdrop { position: static; background: none; display: block !important; }
    .modal { box-shadow: none; max-height: none; max-width: 100%; }
    .modal-body { overflow: visible; padding: 0; }
    .shot-card { border: none; padding: 0; }
  }
</style>
</head>
<body>

@php
  $activeOrdersList = $orders->filter(fn($o) => !$o->is_cancelled && $o->status !== 'Served')->values();
  $completedOrdersList = $orders->filter(fn($o) => !$o->is_cancelled && $o->status === 'Served')->values();
  $existingPoNumbers = $orders->pluck('po_number')->values();
  $ordersPayload = $orders->map(function($o) {
      return [
          'id' => $o->id,
          'po_number' => $o->po_number,
          'po_control_no' => $o->display_control_no,
          'jo_number' => $o->jo_number,
          'jo_date' => $o->jo_date?->format('Y-m-d'),
          'date_shipped' => $o->date_shipped?->format('Y-m-d'),
          'order_date' => $o->order_date->format('Y-m-d'),
          'month' => $o->order_date->format('Y-m'),
          'dealer_name' => $o->dealer_name_snapshot,
          'dealer_address' => $o->dealer_address ?? $o->city,
          'city' => $o->city,
          'region' => $o->region,
          'courier' => $o->courier,
          'qty' => $o->total_qty,
          'gross' => $o->gross_amount,
          'net' => $o->net_amount,
          'served' => (float) $o->served_net,
          'unserved' => $o->unserved_net,
          'sf' => $o->computed_sf,
          'status' => $o->status,
          'is_cancelled' => $o->is_cancelled,
      ];
  })->values();
@endphp

<div class="app-shell">
  <!-- LEFT SIDEBAR (Expanded by default; minimizable with Dakki mini logo & crisp SVG icons) -->
  <aside class="sidebar no-print">
    <div>
      <div class="brand-box">
        <div class="brand-top-row">
          <div class="dakki-wordmark">
            <span>dakki</span>
            <span class="dakki-dot"></span>
          </div>
          <div class="dakki-mini-logo" title="Dakki — Comfort Made For You!">
            <span class="dakki-mini-word">dakki<span class="dakki-dot" style="width:5px;height:5px;box-shadow:none;"></span></span>
            <span class="dakki-mini-bar"></span>
          </div>
          <button type="button" class="sidebar-toggle" id="sidebar-toggle-btn" onclick="toggleSidebar()" title="Minimize / Expand Sidebar">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
          </button>
        </div>
        <span class="dakki-tagline">Comfort Made For You!</span>
        <span class="brand-sub">Davao Branch (Code 18) &bull; User: {{ session('dakki_user', '1200') }}</span>
      </div>

      <nav class="side-nav">
        <button type="button" class="tab-btn active" data-tab="dashboard" title="Dashboard">
          <span class="nav-left">
            <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
            <span class="nav-text">Dashboard</span>
          </span>
        </button>

        <button type="button" class="tab-btn" data-tab="active-orders" title="Active Orders ({{ $activeOrdersList->count() }})">
          <span class="nav-left">
            <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
            <span class="nav-text">Active Orders</span>
          </span>
          <span class="nav-count">{{ $activeOrdersList->count() }}</span>
        </button>

        <button type="button" class="tab-btn" data-tab="completed-orders" title="Completed Transactions ({{ $completedOrdersList->count() }})">
          <span class="nav-left">
            <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span class="nav-text">Completed Transactions</span>
          </span>
          <span class="nav-count">{{ $completedOrdersList->count() }}</span>
        </button>

        <button type="button" class="tab-btn" data-tab="reports" title="Custom Reports & CSV">
          <span class="nav-left">
            <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            <span class="nav-text">Custom Reports &amp; CSV</span>
          </span>
        </button>

        <button type="button" class="tab-btn" data-tab="new-po" title="New Purchase Order">
          <span class="nav-left">
            <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            <span class="nav-text">New Purchase Order</span>
          </span>
        </button>

        <button type="button" class="tab-btn" data-tab="catalog" title="Catalog & Inventory ({{ $products->count() }})">
          <span class="nav-left">
            <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><path d="M7 7h.01"/></svg>
            <span class="nav-text">Catalog &amp; Inventory</span>
          </span>
          <span class="nav-count">{{ $products->count() }}</span>
        </button>

        <button type="button" class="tab-btn" data-tab="dealers" title="Dealers ({{ $dealers->count() }})">
          <span class="nav-left">
            <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="nav-text">Dealers</span>
          </span>
          <span class="nav-count">{{ $dealers->count() }}</span>
        </button>
      </nav>
    </div>

    <div class="side-footer">
      <button type="button" class="btn btn-import-side btn-sm" style="width:100%;" onclick="openImportModal()" title="Import Excel CSV">
        <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        <span class="nav-text">Import Excel CSV</span>
      </button>
      <a href="{{ route('orders.csv') }}" class="btn btn-accent btn-sm" style="width:100%;" title="Export All CSV">
        <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        <span class="nav-text">Export All CSV</span>
      </a>
      <form action="{{ route('logout') }}" method="POST" style="margin:0;">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" style="width:100%;" title="Logout ({{ session('dakki_user', '1200') }})">
          <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          <span class="nav-text">Logout ({{ session('dakki_user', '1200') }})</span>
        </button>
      </form>
    </div>
  </aside>

  <!-- MAIN WORKSPACE -->
  <main class="content" id="app-main">
    @if(session('success'))
      <div class="alert alert-ok">
        <span>{{ session('success') }}</span>
        @if(session('created_order_id'))
          <button type="button" class="btn btn-primary btn-sm" onclick="openPoModalById({{ session('created_order_id') }})">📸 Pop-Out Screenshot View</button>
        @endif
      </div>
    @endif
    @if($errors->any())
      <div class="alert alert-err">
        <strong>Please check the form:</strong>
        <ul style="margin:6px 0 0 18px; padding:0;">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <!-- TAB 1: DASHBOARD -->
    <section id="tab-dashboard" class="tab-panel active">
      <div class="page-header" style="margin-bottom:10px;">
        <div>
          <h2 class="page-title">Branch Control Dashboard</h2>
          <small style="color:var(--muted);">Real-time health vs. targets &bull; Click any metric, bar, or alert to investigate</small>
        </div>
        <button type="button" class="btn btn-primary" onclick="switchTab('new-po')">+ New Purchase Order</button>
      </div>

      <div class="dash-filters">
        <div class="f-item">
          <label>Data Scope</label>
          <select id="dash-scope">
            <option value="COMBINED">Combined (2026 Baseline + Live DB)</option>
            <option value="LIVE">Live System Orders Only</option>
          </select>
        </div>
        <div class="f-item">
          <label>Period / Month</label>
          <select id="dash-month">
            <option value="ALL">All Months</option>
            <option value="2026-09">Sept 2026</option>
            <option value="2026-10">Oct 2026</option>
            <option value="2026-11">Nov 2026</option>
            <option value="2026-12">Dec 2026</option>
          </select>
        </div>
        <div class="f-item">
          <label>Region</label>
          <select id="dash-region">
            <option value="ALL">All Regions</option>
            <option value="mindanao">Mindanao</option>
            <option value="visayas">Visayas</option>
          </select>
        </div>
        <div class="f-item">
          <label>Courier</label>
          <select id="dash-courier">
            <option value="ALL">All Couriers</option>
            <option value="SPX">SPX</option>
            <option value="J&T">J&amp;T</option>
            <option value="FLASH">FLASH</option>
            <option value="Southsea Cargo">Southsea Cargo</option>
          </select>
        </div>
        <div>
          <button type="button" class="btn btn-ghost btn-sm" onclick="resetDashFilters()">Reset Filters</button>
        </div>
      </div>

      <div class="kpi-grid" id="dash-kpi-grid"></div>

      <div class="dash-charts-grid">
        <div class="card" style="margin-bottom:0; display:flex; flex-direction:column;">
          <div class="chart-title">
            <span>Monthly Net Booked vs. Served Trend</span>
            <div style="display:flex; gap:10px; font-size:11px; font-weight:700;">
              <span style="color:var(--dakki-navy);">&#9679; Net Booked</span>
              <span style="color:var(--dakki-cyan);">&#9679; Served Net</span>
              <span style="color:var(--dakki-red);">-- Target (₱650k/mo)</span>
            </div>
          </div>
          <span class="chart-sub">Annotated with Q4 ramp-up, Nov fulfillment drop, and Dec 2026 paper bag price revision</span>
          <div id="dash-trend-svg" style="flex:1; min-height:215px;"></div>
        </div>

        <div class="card" style="margin-bottom:0; display:flex; flex-direction:column;">
          <div class="chart-title">
            <span>Catalog &amp; Price Mix by Category</span>
            <small style="color:var(--muted); font-weight:600;">Click to drill into Inventory</small>
          </div>
          <span class="chart-sub">Shows SKU distribution &amp; coded vs. uncoded readiness</span>
          <div id="dash-cat-bars" style="flex:1;"></div>
        </div>
      </div>

      <div class="dash-bottom-grid">
        <div class="card" style="margin-bottom:0;">
          <div class="chart-title">
            <span>Operational Alerts &amp; Threshold Signals</span>
            <span style="font-size:11px; color:var(--muted);">Red / Amber / Green</span>
          </div>
          <span class="chart-sub">Automated diagnostics requiring branch or Main Office action</span>
          <div id="dash-alerts"></div>
        </div>

        <div class="card" style="margin-bottom:0; display:flex; flex-direction:column;">
          <div class="chart-title">
            <span>Live System Orders &mdash; Quick Drill-Down</span>
            <button type="button" class="btn btn-ghost btn-sm" onclick="switchTab('active-orders')">Active Orders &rarr;</button>
          </div>
          <span class="chart-sub">Full address below dealer name &bull; Auto-computed SF</span>
          <div class="table-wrap" style="max-height:195px;">
            <table>
              <thead><tr><th>PO Control #</th><th>Dealer &amp; Full Address</th><th>JO #</th><th class="num">Net</th><th class="num">Computed SF</th><th class="num">Unserved</th><th>Status</th></tr></thead>
              <tbody id="dash-recent-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    <!-- TAB 2: ACTIVE ORDERS -->
    <section id="tab-active-orders" class="tab-panel">
      <div class="page-header">
        <h2 class="page-title">Active Orders (Pending Main Office / Fulfillment)</h2>
        <button type="button" class="btn btn-primary" onclick="switchTab('new-po')">+ New Purchase Order</button>
      </div>

      <div class="split-pane">
        <div class="card pane-card">
          <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:10px; flex-shrink:0;">
            <select id="active-status-filter" style="max-width:190px;">
              <option value="ALL">Unserved &amp; Partial</option>
              <option value="Unserved">Unserved Only</option>
              <option value="Partial">Partial Only</option>
              <option value="Cancelled">Include Cancelled</option>
            </select>
            <input type="text" id="active-search" placeholder="Search PO Control#, JO#, Dealer, Address..." style="flex:1; min-width:180px;" />
          </div>

          <div class="action-bar">
            <div class="selected-info">Selected: <strong id="act-selected-label">None</strong></div>
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
              <button type="button" class="btn btn-primary btn-sm" id="btn-act-fulfill" disabled onclick="openFulfillmentModal('active')">Update JO / Shipped / Served</button>
              <button type="button" class="btn btn-warn btn-sm" id="btn-act-cancel" disabled onclick="toggleCancelOrder('active')">Cancel / Restore</button>
            </div>
          </div>

          <div class="table-wrap table-wrap-tall">
            <table id="active-orders-table">
              <thead>
                <tr>
                  <th>PO Control #</th><th>PO Date</th><th>JO #</th><th>Dealer &amp; Full Address</th>
                  <th class="num">Qty</th><th class="num">Net (-5%)</th><th class="num">Computed SF</th><th class="num">Unserved</th><th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse($orders->filter(fn($o) => $o->status !== 'Served') as $o)
                  <tr class="active-row selectable" data-id="{{ $o->id }}" data-status="{{ $o->status }}"
                      onclick="selectOrderPane('active', {{ $o->id }}, this)"
                      style="{{ $o->is_cancelled ? 'opacity:0.55; display:none;' : '' }}">
                    <td><span class="po-sky">{{ $o->display_control_no }}</span></td>
                    <td>{{ $o->order_date->format('Y-m-d') }}</td>
                    <td>{!! $o->jo_number ? '<strong>'.e($o->jo_number).'</strong>' : '<span class="badge b-pending">Pending</span>' !!}</td>
                    <td>
                      <strong>{{ $o->dealer_name_snapshot }}</strong>
                      <span class="cust-addr">{{ $o->dealer_address ?? $o->city ?? 'No address' }} &bull; {{ $o->courier }}</span>
                    </td>
                    <td class="num">{{ $o->total_qty }}</td>
                    <td class="num"><strong>₱{{ number_format($o->net_amount, 2) }}</strong></td>
                    <td class="num"><strong>₱{{ number_format($o->computed_sf, 2) }}</strong></td>
                    <td class="num" style="font-weight:700; color:var(--danger);">₱{{ number_format($o->unserved_net, 2) }}</td>
                    <td>
                      @php $bClass = match($o->status) { 'Partial' => 'b-partial', 'Cancelled' => 'b-cancel', default => 'b-unserved' }; @endphp
                      <span class="badge {{ $bClass }}">{{ $o->status }}</span>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="9" style="text-align:center; padding:24px; color:var(--muted);">No active pending orders!</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <div class="card pane-card">
          <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px; flex-shrink:0;">
            <h3 style="margin:0; color:var(--dakki-navy);">Order Breakdown</h3>
            <button type="button" class="btn btn-accent btn-sm" id="btn-act-shot" disabled onclick="viewOrderModal('active')">Pop-Out Screenshot</button>
          </div>
          <div id="act-breakdown-body" style="flex:1; display:flex; flex-direction:column; min-height:0;">
            <div style="flex:1; display:flex; align-items:center; justify-content:center; color:var(--muted); border:1.5px dashed var(--border); border-radius:8px; padding:24px;">
              Select any Active Order on the left to view its breakdown.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- TAB 3: COMPLETED TRANSACTIONS -->
    <section id="tab-completed-orders" class="tab-panel">
      <div class="page-header">
        <h2 class="page-title">Completed Transactions (Served)</h2>
      </div>

      <div class="split-pane">
        <div class="card pane-card">
          <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:10px; flex-shrink:0;">
            <input type="text" id="comp-search" placeholder="Search completed PO Control#, JO#, Dealer, Address..." style="flex:1;" />
          </div>

          <div class="action-bar">
            <div class="selected-info">Selected: <strong id="comp-selected-label">None</strong></div>
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
              <button type="button" class="btn btn-primary btn-sm" id="btn-comp-fulfill" disabled onclick="openFulfillmentModal('completed')">Edit JO / Shipped / PDC</button>
            </div>
          </div>

          <div class="table-wrap table-wrap-tall">
            <table id="completed-orders-table">
              <thead>
                <tr>
                  <th>PO Control #</th><th>PO Date</th><th>JO #</th><th>Date Shipped</th><th>Dealer &amp; Full Address</th>
                  <th class="num">Qty</th><th class="num">Served Net</th><th class="num">Computed SF</th><th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse($completedOrdersList as $o)
                  <tr class="comp-row selectable" data-id="{{ $o->id }}"
                      onclick="selectOrderPane('completed', {{ $o->id }}, this)">
                    <td><span class="po-sky">{{ $o->display_control_no }}</span></td>
                    <td>{{ $o->order_date->format('Y-m-d') }}</td>
                    <td><strong>{{ $o->jo_number ?? '—' }}</strong></td>
                    <td>{{ $o->date_shipped?->format('Y-m-d') ?? '—' }}</td>
                    <td>
                      <strong>{{ $o->dealer_name_snapshot }}</strong>
                      <span class="cust-addr">{{ $o->dealer_address ?? $o->city ?? 'No address' }} &bull; {{ $o->courier }}</span>
                    </td>
                    <td class="num">{{ $o->total_qty }}</td>
                    <td class="num"><strong style="color:var(--success);">₱{{ number_format($o->served_net, 2) }}</strong></td>
                    <td class="num"><strong>₱{{ number_format($o->computed_sf, 2) }}</strong></td>
                    <td><span class="badge b-served">Served</span></td>
                  </tr>
                @empty
                  <tr><td colspan="9" style="text-align:center; padding:24px; color:var(--muted);">No completed orders yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <div class="card pane-card">
          <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px; flex-shrink:0;">
            <h3 style="margin:0; color:var(--dakki-navy);">Completed Transaction Breakdown</h3>
            <button type="button" class="btn btn-accent btn-sm" id="btn-comp-shot" disabled onclick="viewOrderModal('completed')">Pop-Out Screenshot</button>
          </div>
          <div id="comp-breakdown-body" style="flex:1; display:flex; flex-direction:column; min-height:0;">
            <div style="flex:1; display:flex; align-items:center; justify-content:center; color:var(--muted); border:1.5px dashed var(--border); border-radius:8px; padding:24px;">
              Select any Completed Transaction on the left to view its breakdown.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- TAB 4: CUSTOM REPORTS & CSV -->
    <section id="tab-reports" class="tab-panel">
      <div class="page-header">
        <h2 class="page-title">Custom Reports &amp; CSV Generator</h2>
      </div>

      <div class="card" style="flex-shrink:0;">
        <div class="row" style="align-items:flex-end; margin-bottom:6px;">
          <div class="col"><label>From Date</label><input type="date" id="rep-from" /></div>
          <div class="col"><label>To Date</label><input type="date" id="rep-to" /></div>
          <div class="col">
            <label>Status</label>
            <select id="rep-status">
              <option value="ALL">All Statuses</option>
              <option value="Served">Served</option>
              <option value="Partial">Partial</option>
              <option value="Unserved">Unserved</option>
              <option value="Cancelled">Cancelled</option>
            </select>
          </div>
          <div class="col">
            <label>Courier</label>
            <select id="rep-courier">
              <option value="ALL">All Couriers</option>
              <option value="SPX">SPX</option>
              <option value="J&T">J&amp;T</option>
              <option value="FLASH">FLASH</option>
              <option value="Southsea Cargo">Southsea Cargo</option>
            </select>
          </div>
          <div class="col">
            <label>Region</label>
            <select id="rep-region">
              <option value="ALL">All Regions</option>
              <option value="mindanao">Mindanao</option>
              <option value="visayas">Visayas</option>
            </select>
          </div>
          <div class="col" style="flex:1.4;">
            <label>Dealer</label>
            <select id="rep-dealer">
              <option value="ALL">All Dealers</option>
              @foreach($dealers as $d)
                <option value="{{ $d->name }}">{{ $d->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-top:10px;">
          <div id="rep-summary-line" style="font-size:13px; font-weight:700; color:var(--dakki-navy);"></div>
          <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <button type="button" class="btn btn-ghost btn-sm" onclick="resetReportFilters()">Reset</button>
            <button type="button" class="btn btn-primary btn-sm" onclick="downloadCustomReportCsv('summary')">Export Summary CSV</button>
            <button type="button" class="btn btn-accent btn-sm" onclick="downloadCustomReportCsv('items')">Export Itemized SKU CSV</button>
          </div>
        </div>
      </div>

      <div class="card card-fill">
        <div class="table-wrap table-wrap-tall">
          <table>
            <thead>
              <tr>
                <th>PO Control #</th><th>PO Date</th><th>JO #</th><th>Date Shipped</th><th>Dealer &amp; Full Address</th>
                <th>Courier</th><th class="num">Qty</th><th class="num">Gross</th><th class="num">Net (-5%)</th>
                <th class="num">Served</th><th class="num">Unserved</th><th class="num">Computed SF</th><th>Status</th>
              </tr>
            </thead>
            <tbody id="rep-tbody"></tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- TAB 5: NEW PO BUILDER -->
    <section id="tab-new-po" class="tab-panel">
      <div class="page-header">
        <h2 class="page-title">New Purchase Order</h2>
      </div>

      <form action="{{ route('orders.store') }}" method="POST" id="po-form" style="display:flex; flex-direction:column; flex:1; min-height:0;">
        @csrf
        <input type="hidden" name="dealer_id" id="po-dealer-id" />
        <input type="hidden" name="dealer_address" id="po-address" />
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
                  <button type="button" class="btn btn-accent btn-sm" onclick="openItemSearchModal()">Search</button>
                </div>
              </div>
              <div class="col" style="max-width:105px;">
                <label>2. Qty</label>
                <input type="number" id="registered-item-qty" min="1" placeholder="Qty" disabled />
              </div>
              <div>
                <button type="button" class="btn btn-primary" id="btn-enter-item" disabled onclick="enterRegisteredItem()">Enter</button>
              </div>
              <div>
                <button type="button" class="btn btn-ghost btn-sm" onclick="addCustomLine()">+ Custom</button>
              </div>
            </div>

            <div class="action-bar">
              <div class="selected-info">Selected Line: <strong id="draft-selected-label">None (click row to select)</strong></div>
              <div style="display:flex; gap:6px;">
                <button type="button" class="btn btn-primary btn-sm" id="btn-draft-qty" disabled onclick="openDraftQtyModal()">Edit Qty</button>
                <button type="button" class="btn btn-danger btn-sm" id="btn-draft-del" disabled onclick="removeSelectedDraftLine()">Remove</button>
              </div>
            </div>

            <div class="table-wrap table-wrap-tall">
              <table>
                <thead>
                  <tr><th>Code</th><th>Item</th><th>Size</th><th class="num">Qty</th><th class="num">Wholesale</th><th class="num">Gross</th><th class="num">Disc %</th><th class="num">Net Total</th><th class="num">Computed SF</th><th>MOQ</th></tr>
                </thead>
                <tbody id="draft-tbody"></tbody>
              </table>
            </div>
          </div>

          <div class="card pane-card">
            <div class="shot-card" style="border:none; padding:0; justify-content:space-between;">
              <div>
                <div class="po-sky-banner po-sky-clickable" style="margin-bottom:12px;" onclick="openPoInfoModal()" title="Click to select Dealer & PO Info">
                  <div>
                    <strong id="live-b-dealer" style="font-size:15px;">Select Dealer &#9662;</strong>
                    <div id="live-b-address" style="font-size:11.5px; font-weight:600; margin-top:2px;">Click here to set Dealer, Full Address, PO #, Courier &amp; Terms</div>
                    <small id="live-b-meta"></small>
                  </div>
                  <div style="text-align:right;">
                    <small style="display:block; font-weight:700; opacity:0.8; font-size:10px;">PO CONTROL #</small>
                    <span id="live-b-ctrl" style="font-size:16px; font-weight:800;">DAVAO - 18-MMNN</span>
                  </div>
                </div>

                <div class="row" style="margin-bottom:8px;">
                  <div class="col">
                    <label>Computed Shipping Fee (₱)</label>
                    <input type="number" step="0.01" name="shipping_fee" id="po-sf" value="0" />
                    <label style="font-weight:normal; margin-top:4px; display:flex; gap:6px; align-items:center;">
                      <input type="checkbox" id="po-sf-auto" checked style="width:auto;" /> Auto-compute SF
                    </label>
                  </div>
                  <div class="col">
                    <label>Rebate Offset (₱)</label>
                    <input type="number" step="0.01" name="rebate_deduction" id="po-rebate" value="0" />
                  </div>
                </div>
              </div>

              <div>
                <div class="shot-box">
                  <div class="shot-line"><span>Line Items / Total Qty:</span><strong id="draft-qty">0 pcs</strong></div>
                  <div class="shot-line"><span>Gross Amount:</span><strong id="draft-gross">₱0.00</strong></div>
                  <div class="shot-line"><span>Net Amount (-5%):</span><strong id="draft-net">₱0.00</strong></div>
                  <div class="shot-line"><span>Computed Shipping Fee:</span><strong id="draft-sf-lbl">₱0.00</strong></div>
                  <div class="shot-line"><span>Less Rebate Offset:</span><span id="draft-reb-lbl">-₱0.00</span></div>
                  <div class="shot-line big"><span>Net + SF - Rebate:</span><span id="draft-grand">₱0.00</span></div>
                </div>

                <div style="margin-top:12px;">
                  <button type="submit" class="btn btn-success" style="width:100%; padding:11px;" onclick="return prepareSubmit()">Save Purchase Order</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </section>

    <!-- TAB 6: CATALOG & INVENTORY -->
    <section id="tab-catalog" class="tab-panel">
      <div class="page-header">
        <h2 class="page-title">Catalog &amp; Inventory Price Manager</h2>
        <input type="text" id="cat-search" placeholder="Search name, code, category..." style="width:280px;" />
      </div>
      <div class="card card-fill">
        <div class="action-bar">
          <div class="selected-info">Selected Item: <strong id="cat-selected-label">None (click a row to select)</strong></div>
          <div style="display:flex; gap:8px;">
            <button type="button" class="btn btn-primary btn-sm" id="btn-cat-edit" disabled onclick="editSelectedProduct()">Edit Selected Item / Price</button>
            <button type="button" class="btn btn-success btn-sm" onclick="openProductModal(null)">+ Add New Item</button>
          </div>
        </div>

        <div class="table-wrap table-wrap-tall">
          <table>
            <thead>
              <tr><th>Item</th><th>Code</th><th>Category</th><th>Size</th><th class="num">MOQ</th><th class="num">SRP</th><th class="num">Wholesale</th><th class="num">Net (-5%)</th><th class="num">SF (Mind SPX/J&amp;T)</th></tr>
            </thead>
            <tbody id="catalog-tbody">
              @foreach($products as $p)
                <tr class="cat-row selectable" data-id="{{ $p->id }}" data-search="{{ strtolower($p->name.' '.$p->code.' '.$p->category.' '.$p->size) }}"
                    onclick="selectCatalogRow({{ $p->id }}, this)"
                    ondblclick="selectCatalogRow({{ $p->id }}, this); editSelectedProduct();">
                  <td>
                    <div style="display:flex; align-items:center; gap:8px;">
                      @if($p->image_data) <img src="{{ $p->image_data }}" class="thumb" /> @else <div class="thumb">IMG</div> @endif
                      <strong>{{ $p->name }}</strong>
                    </div>
                  </td>
                  <td>@if($p->code) <span class="badge b-code">{{ $p->code }}</span> @else <span class="badge b-nocode">NO CODE</span> @endif</td>
                  <td>{{ $p->category }}</td>
                  <td>{{ $p->size }}</td>
                  <td class="num">{{ $p->moq }}</td>
                  <td class="num">₱{{ number_format($p->srp, 2) }}</td>
                  <td class="num"><strong>₱{{ number_format($p->wholesale_price, 2) }}</strong></td>
                  <td class="num" style="color:var(--primary); font-weight:700;">₱{{ number_format($p->net_price, 2) }}</td>
                  <td class="num"><small>₱{{ number_format($p->sf_mindanao_spx, 0) }} / ₱{{ number_format($p->sf_mindanao_jnt, 0) }}</small></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- TAB 7: DEALERS -->
    <section id="tab-dealers" class="tab-panel">
      <div class="page-header">
        <h2 class="page-title">Master Dealer Directory</h2>
        <input type="text" id="dealer-tab-search" placeholder="Filter by name, address, city, courier..." style="width:280px;" />
      </div>
      <div class="card card-fill">
        <div class="action-bar">
          <div class="selected-info">Selected Dealer: <strong id="dlr-selected-label">None (click a row to select)</strong></div>
          <div style="display:flex; gap:8px;">
            <button type="button" class="btn btn-ghost btn-sm" onclick="openImportModal('dealers')">Import Dealer Addresses CSV</button>
            <button type="button" class="btn btn-primary btn-sm" id="btn-dlr-edit" disabled onclick="editSelectedDealer()">Edit Selected Dealer</button>
            <button type="button" class="btn btn-success btn-sm" onclick="openDealerEditModal(null)">+ Add New Dealer</button>
          </div>
        </div>

        <div class="table-wrap table-wrap-tall">
          <table>
            <thead><tr><th>#</th><th>Dealer Name &amp; Full Address</th><th>City</th><th>Region</th><th>Default Courier</th><th>Notes</th></tr></thead>
            <tbody id="dealers-tab-tbody">
              @foreach($dealers as $idx => $d)
                <tr class="dealer-tab-row selectable" data-id="{{ $d->id }}"
                    data-search="{{ strtolower($d->name.' '.$d->address.' '.$d->city.' '.$d->region.' '.$d->default_courier.' '.$d->notes) }}"
                    onclick="selectDealerRow({{ $d->id }}, this)"
                    ondblclick="selectDealerRow({{ $d->id }}, this); editSelectedDealer();">
                  <td>{{ $idx + 1 }}</td>
                  <td>
                    <strong>{{ $d->name }}</strong>
                    <span class="cust-addr">{{ $d->address ?? $d->city ?? 'No address saved yet' }}</span>
                  </td>
                  <td>{{ $d->city ?? '—' }}</td>
                  <td>{{ strtoupper($d->region) }}</td>
                  <td>{{ $d->default_courier }}</td>
                  <td>{{ $d->notes ?? '—' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </main>
</div>

<form id="cancel-order-form" method="POST" style="display:none;">@csrf @method('PATCH')</form>

<!-- MODAL: IMPORT EXCEL CSV -->
<div id="modal-import" class="modal-backdrop">
  <div class="modal modal-sm">
    <div class="modal-head">
      <h3>Import Excel CSV</h3>
      <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-import')">&#10005;</button>
    </div>
    <div class="modal-body">
      <div style="display:flex; gap:6px; margin-bottom:12px;">
        <button type="button" class="btn btn-primary btn-sm" id="imp-tab-orders" onclick="switchImportTab('orders')">Import Orders CSV</button>
        <button type="button" class="btn btn-ghost btn-sm" id="imp-tab-dealers" onclick="switchImportTab('dealers')">Import Dealer Addresses CSV</button>
      </div>

      <div id="imp-pane-orders">
        <p style="margin-top:0; color:var(--muted);">Save your Excel sales sheet as <strong>CSV</strong> and upload here. Duplicate PO#s are skipped.</p>
        <div style="margin-bottom:12px;">
          <a href="{{ route('orders.sampleCsv') }}" class="btn btn-ghost btn-sm">Download Sample Orders CSV</a>
        </div>
        <form action="{{ route('orders.import') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <label>Select Orders CSV File *</label>
          <input type="file" name="csv_file" accept=".csv,.txt" required />
          <div style="text-align:right; margin-top:14px;">
            <button type="button" class="btn btn-ghost" onclick="closeModal('modal-import')">Cancel</button>
            <button type="submit" class="btn btn-primary">Import Orders</button>
          </div>
        </form>
      </div>

      <div id="imp-pane-dealers" style="display:none;">
        <p style="margin-top:0; color:var(--muted);">Upload a CSV with columns: <code>name, address, city, region, courier</code> to bulk-update all dealer addresses.</p>
        <form action="{{ route('dealers.import') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <label>Select Dealers CSV File *</label>
          <input type="file" name="dealer_csv_file" accept=".csv,.txt" required />
          <div style="text-align:right; margin-top:14px;">
            <button type="button" class="btn btn-ghost" onclick="closeModal('modal-import')">Cancel</button>
            <button type="submit" class="btn btn-primary">Update Dealer Addresses</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: DEALER & PO INFO -->
<div id="modal-po-info" class="modal-backdrop">
  <div class="modal">
    <div class="modal-head">
      <div>
        <h3>Dealer &amp; Purchase Order Info</h3>
        <small style="color:var(--muted);">PO Control # is always DAVAO - 18-MMNN &bull; JO # &amp; Shipped Date come later</small>
      </div>
      <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-po-info')">&#10005;</button>
    </div>
    <div class="modal-body">
      <div class="po-sky-banner">
        <div>
          <small style="display:block; font-weight:700; text-transform:uppercase; opacity:0.8;">PO Control Number</small>
          <strong id="m-ctrl-preview" style="font-size:18px;">DAVAO - 18-MMNN</strong>
        </div>
        <small>DAVAO - 18 (Branch Code) - Month/Seq</small>
      </div>

      <div class="row">
        <div class="col" style="flex:1.6; min-width:220px;">
          <label>Dealer *</label>
          <input type="hidden" id="m-dealer-id" />
          <input type="text" id="m-dealer-display" class="clickable-input" readonly placeholder="Click here to search & select dealer..." onclick="openDealerSearchModal()" />
        </div>
        <div class="col" style="flex:2; min-width:240px;">
          <label>Full Dealer Address * <small>(Shown below dealer name)</small></label>
          <input type="text" id="m-address" placeholder="e.g. Purok 3, Magugpo East, Tagum City" />
        </div>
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
        <button type="button" class="btn btn-success" onclick="applyPoInfoModal()">Apply &amp; Add Items &rarr;</button>
      </div>
    </div>
  </div>
</div>

<!-- POP-UP MODAL: DEALER SEARCH -->
<div id="modal-dealer-search" class="modal-backdrop modal-top">
  <div class="modal">
    <div class="modal-head">
      <h3>Select Dealer ({{ $dealers->count() }} Registered)</h3>
      <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-dealer-search')">&#10005;</button>
    </div>
    <div class="modal-body">
      <div style="margin-bottom:12px;"><input type="text" id="dealer-modal-q" placeholder="Search dealer name, address, city, region, or courier..." /></div>
      <div class="table-wrap" style="max-height:55vh; overflow-y:auto;">
        <table>
          <thead><tr><th>Dealer Name &amp; Full Address</th><th>Region</th><th>Courier</th><th>Select</th></tr></thead>
          <tbody id="dealer-modal-tbody"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: ADD / EDIT DEALER -->
<div id="modal-dealer-edit" class="modal-backdrop">
  <div class="modal">
    <div class="modal-head">
      <h3 id="dlr-modal-title">Add / Edit Dealer</h3>
      <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-dealer-edit')">&#10005;</button>
    </div>
    <div class="modal-body">
      <form action="{{ route('dealers.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id" id="md-id" />
        <div class="row">
          <div class="col" style="flex:2;"><label>Dealer Name *</label><input type="text" name="name" id="md-name" required /></div>
          <div class="col"><label>City / Municipality</label><input type="text" name="city" id="md-city" placeholder="e.g. TAGUM" /></div>
        </div>
        <div class="row">
          <div class="col" style="flex:2;"><label>Full Address</label><input type="text" name="address" id="md-address" placeholder="Street / Barangay / City / Province" /></div>
        </div>
        <div class="row">
          <div class="col"><label>Region *</label><select name="region" id="md-region"><option value="mindanao">Mindanao</option><option value="visayas">Visayas</option></select></div>
          <div class="col"><label>Default Courier *</label><select name="default_courier" id="md-courier"><option value="SPX">SPX</option><option value="J&T">J&amp;T</option><option value="FLASH">FLASH</option><option value="Southsea Cargo">Southsea Cargo</option></select></div>
          <div class="col"><label>Contact / Notes</label><input type="text" name="notes" id="md-notes" /></div>
        </div>
        <div style="text-align:right; margin-top:14px;">
          <button type="button" class="btn btn-ghost" onclick="closeModal('modal-dealer-edit')">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Dealer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- POP-UP MODAL: SEARCH ITEM -->
<div id="modal-item-search" class="modal-backdrop modal-mid">
  <div class="modal modal-xl">
    <div class="modal-head">
      <div>
        <h3>Select Item from Inventory</h3>
        <small style="color:var(--muted);">Click any item to register it into the search bar, then enter Qty &amp; press Enter</small>
      </div>
      <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-item-search')">&#10005;</button>
    </div>
    <div class="modal-body">
      <div class="row" style="margin-bottom:12px;">
        <div class="col" style="flex:2; min-width:240px;">
          <label>Search (Name, SKU/Code, Size, or Category)</label>
          <input type="text" id="item-modal-q" placeholder="Type e.g. Kitty, 96499, King Colored, Contour, Paper Bag..." />
        </div>
        <div class="col" style="max-width:220px;"><label>Category</label><select id="item-modal-cat"></select></div>
        <div class="col" style="max-width:170px;">
          <label>SKU Status</label>
          <select id="item-modal-code"><option value="ALL">All Items</option><option value="CODED">Has Code Only</option><option value="UNCODED">No Code (Uncoded)</option></select>
        </div>
      </div>
      <div class="table-wrap" style="max-height:58vh; overflow-y:auto;">
        <table>
          <thead>
            <tr><th>Item &amp; Photo</th><th>Code / SKU</th><th>Category &amp; Size</th><th class="num">MOQ</th><th class="num">SRP</th><th class="num">Wholesale</th><th class="num">Net (-5%)</th><th class="num">SF (Mind SPX/J&amp;T)</th><th>Select</th></tr>
          </thead>
          <tbody id="item-modal-tbody"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- MODAL: EDIT DRAFT LINE QTY -->
<div id="modal-draft-qty" class="modal-backdrop modal-mid">
  <div class="modal modal-sm">
    <div class="modal-head">
      <h3>Edit Line Quantity</h3>
      <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-draft-qty')">&#10005;</button>
    </div>
    <div class="modal-body">
      <p id="draft-qty-item-name" style="margin-top:0; font-weight:700;"></p>
      <label>Quantity *</label>
      <input type="number" min="1" id="draft-qty-input" />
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
    <div class="modal-head">
      <h3>Update Main Office JO, Shipping &amp; Served Details</h3>
      <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-fulfillment')">&#10005;</button>
    </div>
    <div class="modal-body">
      <form id="fulfill-order-form" method="POST">
        @csrf @method('PATCH')
        <div class="po-sky-banner" style="margin-bottom:14px;">
          <strong id="fulfill-po-label">PO Control #</strong>
          <small id="fulfill-dealer-label"></small>
        </div>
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

<!-- PRODUCT MODAL -->
<div id="modal-product" class="modal-backdrop">
  <div class="modal">
    <div class="modal-head">
      <h3 id="prod-modal-title">Add / Edit Inventory Item</h3>
      <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-product')">&#10005;</button>
    </div>
    <div class="modal-body">
      <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id" id="mp-id" />
        <div class="row">
          <div class="col" style="flex:2;"><label>Item Name *</label><input type="text" name="name" id="mp-name" required /></div>
          <div class="col"><label>Code / SKU (Optional)</label><input type="text" name="code" id="mp-code" placeholder="Leave blank if uncoded" /></div>
        </div>
        <div class="row">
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
            <label>Photo Upload</label>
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

<!-- FULL-SIZE SCREENSHOT BREAKDOWN MODAL -->
<div id="modal-po" class="modal-backdrop">
  <div class="modal modal-xl">
    <div class="modal-head no-print">
      <div>
        <h3>Purchase Order Breakdown (Screenshot View)</h3>
        <small style="color:var(--muted);">Press <code>Win + Shift + S</code> on the card below, or click Print</small>
      </div>
      <div style="display:flex; gap:8px;">
        <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">Print</button>
        <button type="button" class="btn btn-ghost btn-sm" onclick="closeModal('modal-po')">&#10005;</button>
      </div>
    </div>
    <div class="modal-body" id="po-print-body"></div>
  </div>
</div>

<script>
const PRODUCTS = @json($products);
const DEALERS = @json($dealers);
const ORDERS = @json($orders);
const LIVE_DASH_ORDERS = @json($ordersPayload);
const EXISTING_PO_NUMS = @json($existingPoNumbers);
const BASE_ORDERS_URL = "{{ url('/orders') }}";
const EXPORT_FILTERED_URL = "{{ route('orders.exportFiltered') }}";
const CREATED_ORDER_ID = @json(session('created_order_id'));

const HISTORICAL_MONTHS = [
  { month: '2026-09', label: 'Sept', pos: 18, qty: 617, net: 189332.60, served: 169891.40, unserved: 19441.20, sf: 28526.00, sfNet: 189332.60 },
  { month: '2026-10', label: 'Oct',  pos: 37, qty: 2617, net: 814225.00, served: 688505.44, unserved: 125719.56, sf: 111252.28, sfNet: 814225.00 },
  { month: '2026-11', label: 'Nov',  pos: 42, qty: 2753, net: 700826.45, served: 433349.70, unserved: 267476.75, sf: 0, sfNet: 0 },
  { month: '2026-12', label: 'Dec',  pos: 28, qty: 1486, net: 435229.18, served: 103831.70, unserved: 331397.48, sf: 0, sfNet: 0 },
];
const MONTHLY_NET_TARGET = 650000;

let draftLines = [];
let registeredProduct = null;
let selectedDraftIdx = null;
let selectedProductId = null;
let selectedDealerId = null;
let selectedOrderIds = { active: null, completed: null };

function applySidebarState() {
  const collapsed = localStorage.getItem('dakki_sidebar_collapsed') === 'true';
  const sb = document.querySelector('aside.sidebar');
  if (sb) sb.classList.toggle('collapsed', collapsed);
}
function toggleSidebar() {
  const sb = document.querySelector('aside.sidebar');
  const nowCollapsed = !sb.classList.contains('collapsed');
  localStorage.setItem('dakki_sidebar_collapsed', nowCollapsed ? 'true' : 'false');
  applySidebarState();
}

function switchTab(tabId) {
  document.querySelectorAll('.tab-btn[data-tab]').forEach(b => b.classList.toggle('active', b.dataset.tab === tabId));
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.toggle('active', p.id === 'tab-' + tabId));
}
document.querySelectorAll('.tab-btn[data-tab]').forEach(btn => {
  btn.addEventListener('click', () => switchTab(btn.dataset.tab));
});

function drillToCategory(cat) {
  switchTab('catalog');
  document.getElementById('cat-search').value = cat;
  document.querySelectorAll('.cat-row').forEach(r => {
    r.style.display = r.dataset.search.includes(cat.toLowerCase()) ? '' : 'none';
  });
}

function openOrderInPane(o) {
  if (o.status === 'Served') {
    switchTab('completed-orders');
    const row = document.querySelector(`.comp-row[data-id="${o.id}"]`);
    selectOrderPane('completed', o.id, row);
  } else {
    switchTab('active-orders');
    const row = document.querySelector(`.active-row[data-id="${o.id}"]`);
    selectOrderPane('active', o.id, row);
  }
}

function filterActiveOrders() {
  const q = document.getElementById('active-search').value.toLowerCase();
  const st = document.getElementById('active-status-filter').value;
  document.querySelectorAll('.active-row').forEach(r => {
    const rowSt = r.dataset.status;
    let matchSt = st === 'ALL' ? (rowSt === 'Unserved' || rowSt === 'Partial') : st === 'Cancelled' ? true : (rowSt === st);
    const matchQ = !q || r.textContent.toLowerCase().includes(q);
    r.style.display = (matchSt && matchQ) ? '' : 'none';
  });
}
document.getElementById('active-search').addEventListener('input', filterActiveOrders);
document.getElementById('active-status-filter').addEventListener('change', filterActiveOrders);

document.getElementById('comp-search').addEventListener('input', e => {
  const q = e.target.value.toLowerCase();
  document.querySelectorAll('.comp-row').forEach(r => { r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none'; });
});
document.getElementById('cat-search').addEventListener('input', e => {
  const q = e.target.value.toLowerCase();
  document.querySelectorAll('.cat-row').forEach(r => { r.style.display = r.dataset.search.includes(q) ? '' : 'none'; });
});
document.getElementById('dealer-tab-search').addEventListener('input', e => {
  const q = e.target.value.toLowerCase();
  document.querySelectorAll('.dealer-tab-row').forEach(r => { r.style.display = r.dataset.search.includes(q) ? '' : 'none'; });
});

function esc(s) {
  return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function php(v) {
  return '\u20B1' + Number(v || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
function phpShort(v) {
  if (v >= 1000000) return '\u20B1' + (v / 1000000).toFixed(2) + 'M';
  if (v >= 1000) return '\u20B1' + Math.round(v / 1000) + 'k';
  return '\u20B1' + Math.round(v);
}

function openImportModal(defaultTab = 'orders') {
  switchImportTab(defaultTab);
  document.getElementById('modal-import').classList.add('open');
}
function switchImportTab(tab) {
  document.getElementById('imp-pane-orders').style.display = tab === 'orders' ? 'block' : 'none';
  document.getElementById('imp-pane-dealers').style.display = tab === 'dealers' ? 'block' : 'none';
  document.getElementById('imp-tab-orders').className = tab === 'orders' ? 'btn btn-primary btn-sm' : 'btn btn-ghost btn-sm';
  document.getElementById('imp-tab-dealers').className = tab === 'dealers' ? 'btn btn-primary btn-sm' : 'btn btn-ghost btn-sm';
}

/* ========================================================
   DASHBOARD
   ======================================================== */
['dash-scope', 'dash-month', 'dash-region', 'dash-courier'].forEach(id => {
  document.getElementById(id).addEventListener('change', renderDashboard);
});
function resetDashFilters() {
  document.getElementById('dash-scope').value = 'COMBINED';
  document.getElementById('dash-month').value = 'ALL';
  document.getElementById('dash-region').value = 'ALL';
  document.getElementById('dash-courier').value = 'ALL';
  renderDashboard();
}

function renderDashboard() {
  const scope = document.getElementById('dash-scope').value;
  const fMonth = document.getElementById('dash-month').value;
  const fReg = document.getElementById('dash-region').value;
  const fCour = document.getElementById('dash-courier').value;

  const filteredLive = LIVE_DASH_ORDERS.filter(o => {
    if (o.is_cancelled) return false;
    if (fMonth !== 'ALL' && o.month !== fMonth) return false;
    if (fReg !== 'ALL' && o.region !== fReg) return false;
    if (fCour !== 'ALL' && o.courier !== fCour) return false;
    return true;
  });

  const includeHist = (scope === 'COMBINED') && (fReg === 'ALL') && (fCour === 'ALL');
  const histSlice = includeHist ? HISTORICAL_MONTHS.filter(m => fMonth === 'ALL' || m.month === fMonth) : [];

  let net = 0, served = 0, unserved = 0, pos = 0, sfSum = 0, sfNetSum = 0;
  histSlice.forEach(m => {
    net += m.net; served += m.served; unserved += m.unserved; pos += m.pos;
    if (m.sf > 0) { sfSum += m.sf; sfNetSum += m.sfNet; }
  });
  filteredLive.forEach(o => {
    net += o.net; served += o.served; unserved += o.unserved; pos += 1;
    if (o.sf > 0) { sfSum += o.sf; sfNetSum += o.net; }
  });

  const fulfillPct = net > 0 ? (served / net) * 100 : 0;
  const sfPct = sfNetSum > 0 ? (sfSum / sfNetSum) * 100 : 0;
  const pendingJoCount = filteredLive.filter(o => !o.jo_number).length;
  const zeroPriceItems = PRODUCTS.filter(p => Number(p.wholesale_price) <= 0);
  const codedCount = PRODUCTS.filter(p => Boolean(p.code)).length;
  const uncodedCount = PRODUCTS.length - codedCount;

  const targetMonths = fMonth === 'ALL' ? (includeHist ? 4 : Math.max(1, new Set(filteredLive.map(o => o.month)).size)) : 1;
  const targetNet = MONTHLY_NET_TARGET * targetMonths;
  const targetPct = targetNet > 0 ? (net / targetNet) * 100 : 0;

  const netSig = targetPct >= 95 ? 'green' : targetPct >= 70 ? 'amber' : 'red';
  const fulSig = fulfillPct >= 85 ? 'green' : fulfillPct >= 70 ? 'amber' : 'red';
  const unservSig = unserved <= 50000 ? 'green' : unserved <= 150000 ? 'amber' : 'red';
  const joSig = pendingJoCount === 0 ? 'green' : pendingJoCount <= 3 ? 'amber' : 'red';
  const sfSig = sfNetSum === 0 ? 'green' : sfPct <= 10 ? 'green' : sfPct <= 13 ? 'amber' : 'red';
  const invSig = zeroPriceItems.length === 0 ? 'green' : 'amber';

  const kpis = [
    { label: 'Net Booked Sales', val: php(net), pill: `${targetPct.toFixed(0)}% of Target`, sig: netSig, sub: `Target: ${phpShort(targetNet)} (${pos} active POs)`, hint: 'Open Reports', onClick: `switchTab('reports')` },
    { label: 'Fulfillment Rate', val: `${fulfillPct.toFixed(1)}%`, pill: fulSig === 'green' ? 'On Track >=85%' : fulSig === 'amber' ? 'Watch 70-84%' : 'Critical <70%', sig: fulSig, sub: `Served: ${php(served)}`, hint: 'Completed POs', onClick: `switchTab('completed-orders')` },
    { label: 'Unserved Backlog', val: php(unserved), pill: unservSig === 'green' ? 'Low <50k' : unservSig === 'amber' ? 'Moderate' : 'High >150k', sig: unservSig, sub: 'Pending Main Office shipment', hint: 'Active Orders', onClick: `switchTab('active-orders')` },
    { label: 'Awaiting Main Office JO#', val: `${pendingJoCount}`, pill: joSig === 'green' ? 'All Assigned' : `${pendingJoCount} Pending`, sig: joSig, sub: 'Live POs without JO# / Shipped date', hint: 'Update JO Details', onClick: `switchTab('active-orders')` },
    { label: 'Shipping Cost Ratio (SF)', val: sfNetSum > 0 ? `${sfPct.toFixed(1)}%` : 'N/A', pill: sfNetSum === 0 ? 'No SF Data' : (sfSig === 'green' ? 'Healthy <=10%' : sfSig === 'amber' ? 'Elevated' : 'High >13%'), sig: sfSig, sub: `Computed SF: ${php(sfSum)}`, hint: 'Custom Reports', onClick: `switchTab('reports')` },
    { label: 'Catalog & Dealers', val: `${PRODUCTS.length} / ${DEALERS.length}`, pill: zeroPriceItems.length ? `${zeroPriceItems.length} Unpriced` : 'All Priced', sig: invSig, sub: `${codedCount} coded | ${uncodedCount} uncoded`, hint: 'Open Inventory', onClick: `switchTab('catalog')` }
  ];

  document.getElementById('dash-kpi-grid').innerHTML = kpis.map(k => `
    <button type="button" class="kpi-card sig-${k.sig}" onclick="${k.onClick}">
      <div>
        <div class="kpi-top"><span class="kpi-label">${k.label}</span><span class="kpi-pill pill-${k.sig}">${k.pill}</span></div>
        <div class="kpi-val">${k.val}</div>
        <div class="kpi-sub">${k.sub}</div>
      </div>
      <div class="kpi-hint"><span>Drill-down</span><span>${k.hint} &rarr;</span></div>
    </button>
  `).join('');

  renderTrendChart(scope, fReg, fCour);
  renderCategoryBars();
  renderAlerts(fulfillPct, unserved, pendingJoCount, sfPct, sfNetSum, zeroPriceItems);
  renderRecentLiveTable(filteredLive);
}

function renderTrendChart(scope, fReg, fCour) {
  const months = ['2026-09', '2026-10', '2026-11', '2026-12'];
  const labels = { '2026-09': 'Sept', '2026-10': 'Oct', '2026-11': 'Nov', '2026-12': 'Dec' };
  const notes  = { '2026-09': '', '2026-10': 'Q4 +330%', '2026-11': '61.8% Drop', '2026-12': 'Bag Price Up' };

  const series = months.map(m => {
    const h = (scope === 'COMBINED' && fReg === 'ALL' && fCour === 'ALL') ? HISTORICAL_MONTHS.find(x => x.month === m) : null;
    const live = LIVE_DASH_ORDERS.filter(o => !o.is_cancelled && o.month === m && (fReg === 'ALL' || o.region === fReg) && (fCour === 'ALL' || o.courier === fCour));
    return {
      month: m, label: labels[m], note: notes[m],
      net: (h ? h.net : 0) + live.reduce((s, o) => s + o.net, 0),
      served: (h ? h.served : 0) + live.reduce((s, o) => s + o.served, 0)
    };
  });

  const maxVal = Math.max(MONTHLY_NET_TARGET * 1.1, ...series.map(s => s.net), 10000);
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
  const targetY = y(MONTHLY_NET_TARGET);
  gridHtml += `<line x1="${padL}" y1="${targetY}" x2="${W - padR}" y2="${targetY}" stroke="#e11d48" stroke-dasharray="5,4" stroke-width="1.5"/>`;

  let barsHtml = '', linePts = [], servedPts = [], labelsHtml = '';
  series.forEach((s, i) => {
    const cx = padL + stepX * i + stepX / 2, bw = 24, yNet = y(s.net), ySrv = y(s.served);
    linePts.push(`${cx},${yNet}`); servedPts.push(`${cx},${ySrv}`);
    barsHtml += `<rect x="${cx - bw - 2}" y="${yNet}" width="${bw}" height="${Math.max(2, padT + plotH - yNet)}" rx="4" fill="#16134a" opacity="0.88"><title>${s.label} Net: ${php(s.net)}</title></rect>`;
    barsHtml += `<rect x="${cx + 2}" y="${ySrv}" width="${bw}" height="${Math.max(2, padT + plotH - ySrv)}" rx="4" fill="#29abe2"><title>${s.label} Served: ${php(s.served)}</title></rect>`;
    barsHtml += `<text x="${cx}" y="${Math.min(yNet, ySrv) - 6}" text-anchor="middle" font-size="10.5" font-weight="700" fill="#0f172a">${phpShort(s.net)}</text>`;
    if (s.note) {
      barsHtml += `<rect x="${cx - 38}" y="4" width="76" height="16" rx="4" fill="#fef3c7" stroke="#f59e0b" stroke-width="0.8"/>`;
      barsHtml += `<text x="${cx}" y="15" text-anchor="middle" font-size="9.5" font-weight="700" fill="#92400e">${s.note}</text>`;
    }
    labelsHtml += `<text x="${cx}" y="${H - 10}" text-anchor="middle" font-size="11.5" font-weight="700" fill="#334155">${s.label}</text>`;
  });

  document.getElementById('dash-trend-svg').innerHTML = `
    <svg viewBox="0 0 ${W} ${H}" width="100%" height="100%" style="max-height:245px; display:block;">
      ${gridHtml}${barsHtml}
      <polyline fill="none" stroke="#16134a" stroke-width="2" points="${linePts.join(' ')}" opacity="0.5"/>
      <polyline fill="none" stroke="#0284c7" stroke-width="2" points="${servedPts.join(' ')}" opacity="0.8"/>
      ${labelsHtml}
    </svg>`;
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

function renderAlerts(fulfillPct, unserved, pendingJoCount, sfPct, sfNetSum, zeroPriceItems) {
  const alerts = [];
  if (unserved > 150000) alerts.push({ cls: 'a-red', text: `<strong>High Unserved Backlog (${php(unserved)}):</strong> Exceeds 150k threshold.`, btn: 'Active Orders', act: `switchTab('active-orders')` });
  else if (unserved > 50000) alerts.push({ cls: 'a-amber', text: `<strong>Moderate Unserved Backlog (${php(unserved)}):</strong> Follow up with Main Office.`, btn: 'Active Orders', act: `switchTab('active-orders')` });
  else alerts.push({ cls: 'a-green', text: `<strong>Unserved Backlog Healthy (${php(unserved)}):</strong> Within 50k limit.`, btn: 'Reports', act: `switchTab('reports')` });

  if (fulfillPct > 0 && fulfillPct < 70) alerts.push({ cls: 'a-red', text: `<strong>Fulfillment Below 70% (${fulfillPct.toFixed(1)}%):</strong> Target is 85%+.`, btn: 'Active Orders', act: `switchTab('active-orders')` });
  else if (fulfillPct >= 70 && fulfillPct < 85) alerts.push({ cls: 'a-amber', text: `<strong>Fulfillment Watch (${fulfillPct.toFixed(1)}%):</strong> Approaching 85% target.`, btn: 'Active Orders', act: `switchTab('active-orders')` });

  if (pendingJoCount > 0) alerts.push({ cls: 'a-amber', text: `<strong>${pendingJoCount} Live PO(s) Awaiting JO #:</strong> Enter Main Office JO# & Date Shipped once received.`, btn: 'Update JO#', act: `switchTab('active-orders')` });
  if (sfNetSum > 0 && sfPct > 13) alerts.push({ cls: 'a-red', text: `<strong>High Shipping Ratio (${sfPct.toFixed(1)}%):</strong> Check SPX vs J&T courier selection.`, btn: 'Reports', act: `switchTab('reports')` });
  if (zeroPriceItems.length > 0) alerts.push({ cls: 'a-amber', text: `<strong>${zeroPriceItems.length} Unpriced Inventory Item(s):</strong> Ancillary items still set to 0.00.`, btn: 'Set Prices', act: `drillToCategory('Uncoded / Other')` });

  document.getElementById('dash-alerts').innerHTML = alerts.map(a => `<div class="alert-item ${a.cls}"><span>${a.text}</span><button type="button" class="btn btn-ghost btn-sm" onclick="${a.act}">${a.btn} &rarr;</button></div>`).join('');
}

function renderRecentLiveTable(filteredLive) {
  const tbody = document.getElementById('dash-recent-tbody');
  if (!filteredLive.length) {
    tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;color:var(--muted);padding:16px;">No live POs match current filter.</td></tr>`;
    return;
  }
  tbody.innerHTML = filteredLive.slice(0, 8).map(o => {
    const bCls = o.status === 'Served' ? 'b-served' : o.status === 'Partial' ? 'b-partial' : 'b-unserved';
    return `
      <tr class="selectable" onclick="openOrderInPane(${JSON.stringify(o).replace(/"/g, '&quot;')})">
        <td><span class="po-sky">${esc(o.po_control_no)}</span></td>
        <td><strong>${esc(o.dealer_name)}</strong><span class="cust-addr">${esc(o.dealer_address || 'No address')}</span></td>
        <td>${o.jo_number ? esc(o.jo_number) : '<span class="badge b-pending">Pending</span>'}</td>
        <td class="num">${php(o.net)}</td>
        <td class="num">${php(o.sf)}</td>
        <td class="num" style="color:${o.unserved > 0 ? 'var(--danger)' : 'var(--success)'}; font-weight:700;">${php(o.unserved)}</td>
        <td><span class="badge ${bCls}">${o.status}</span></td>
      </tr>`;
  }).join('');
}

/* ========================================================
   CUSTOM REPORTS & CSV
   ======================================================== */
['rep-from', 'rep-to', 'rep-status', 'rep-courier', 'rep-region', 'rep-dealer'].forEach(id => {
  document.getElementById(id).addEventListener('change', renderCustomReport);
});

function resetReportFilters() {
  document.getElementById('rep-from').value = '';
  document.getElementById('rep-to').value = '';
  document.getElementById('rep-status').value = 'ALL';
  document.getElementById('rep-courier').value = 'ALL';
  document.getElementById('rep-region').value = 'ALL';
  document.getElementById('rep-dealer').value = 'ALL';
  renderCustomReport();
}

function getFilteredReportRows() {
  const f = document.getElementById('rep-from').value;
  const t = document.getElementById('rep-to').value;
  const st = document.getElementById('rep-status').value;
  const cr = document.getElementById('rep-courier').value;
  const rg = document.getElementById('rep-region').value;
  const dl = document.getElementById('rep-dealer').value;

  return LIVE_DASH_ORDERS.filter(o => {
    if (f && o.order_date < f) return false;
    if (t && o.order_date > t) return false;
    if (st !== 'ALL' && o.status !== st) return false;
    if (cr !== 'ALL' && o.courier !== cr) return false;
    if (rg !== 'ALL' && o.region !== rg) return false;
    if (dl !== 'ALL' && o.dealer_name !== dl) return false;
    return true;
  });
}

function renderCustomReport() {
  const rows = getFilteredReportRows();
  let sumQty = 0, sumGross = 0, sumNet = 0, sumSrv = 0, sumUn = 0, sumSf = 0;
  rows.forEach(o => {
    if (!o.is_cancelled) {
      sumQty += o.qty; sumGross += o.gross; sumNet += o.net; sumSrv += o.served; sumUn += o.unserved; sumSf += o.sf;
    }
  });
  const sfPct = sumNet > 0 ? ((sumSf / sumNet) * 100).toFixed(1) : '0.0';
  document.getElementById('rep-summary-line').textContent = `${rows.length} PO(s) | Qty: ${sumQty} | Net: ${php(sumNet)} | Served: ${php(sumSrv)} | Unserved: ${php(sumUn)} | Computed SF: ${php(sumSf)} (${sfPct}%)`;

  document.getElementById('rep-tbody').innerHTML = rows.map(o => {
    const bCls = o.status === 'Served' ? 'b-served' : o.status === 'Partial' ? 'b-partial' : o.status === 'Cancelled' ? 'b-cancel' : 'b-unserved';
    return `
      <tr class="selectable" onclick="openOrderInPane(${JSON.stringify(o).replace(/"/g, '&quot;')})">
        <td><span class="po-sky">${esc(o.po_control_no)}</span></td>
        <td>${esc(o.order_date)}</td>
        <td>${o.jo_number ? esc(o.jo_number) : '—'}</td>
        <td>${o.date_shipped ? esc(o.date_shipped) : '—'}</td>
        <td><strong>${esc(o.dealer_name)}</strong><span class="cust-addr">${esc(o.dealer_address || 'No address')}</span></td>
        <td>${esc(o.courier)}</td>
        <td class="num">${o.qty}</td>
        <td class="num">${php(o.gross)}</td>
        <td class="num"><strong>${php(o.net)}</strong></td>
        <td class="num">${php(o.served)}</td>
        <td class="num" style="color:${o.unserved > 0 ? 'var(--danger)' : 'var(--success)'}; font-weight:700;">${php(o.unserved)}</td>
        <td class="num"><strong>${php(o.sf)}</strong></td>
        <td><span class="badge ${bCls}">${o.status}</span></td>
      </tr>`;
  }).join('') || '<tr><td colspan="13" style="text-align:center;color:var(--muted);padding:20px;">No matching POs found.</td></tr>';
}

function downloadCustomReportCsv(mode) {
  const params = new URLSearchParams({
    from: document.getElementById('rep-from').value,
    to: document.getElementById('rep-to').value,
    status: document.getElementById('rep-status').value,
    courier: document.getElementById('rep-courier').value,
    region: document.getElementById('rep-region').value,
    dealer: document.getElementById('rep-dealer').value,
    mode: mode
  });
  window.location.href = EXPORT_FILTERED_URL + '?' + params.toString();
}

/* ---- DEALER & PO INFO MODAL ---- */
function suggestPoForDate(dateVal) {
  const mm = (dateVal || new Date().toISOString().slice(0, 10)).slice(5, 7) || '01';
  const prefix = '18-' + mm;
  let maxSeq = 0;
  EXISTING_PO_NUMS.forEach(num => {
    const m = String(num || '').match(/^18-(\d{2})(\d+)$/);
    if (m && m[1] === mm) {
      const seq = parseInt(m[2], 10);
      if (seq > maxSeq) maxSeq = seq;
    }
  });
  return prefix + String(maxSeq + 1).padStart(2, '0');
}

function updateModalControlPreview() {
  const p = (document.getElementById('m-po-number').value || '').trim().toUpperCase() || '18-MMNN';
  document.getElementById('m-ctrl-preview').textContent = 'DAVAO - ' + p;
}

function openPoInfoModal() {
  const curDate = document.getElementById('po-date').value || new Date().toISOString().slice(0, 10);
  document.getElementById('m-dealer-id').value = document.getElementById('po-dealer-id').value;
  const existingDlr = DEALERS.find(d => String(d.id) === String(document.getElementById('po-dealer-id').value));
  document.getElementById('m-dealer-display').value = existingDlr ? existingDlr.name : '';
  document.getElementById('m-address').value = document.getElementById('po-address').value;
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

document.getElementById('m-po-date').addEventListener('change', e => {
  document.getElementById('m-po-number').value = suggestPoForDate(e.target.value);
  updateModalControlPreview();
});
document.getElementById('m-po-number').addEventListener('input', updateModalControlPreview);

function applyPoInfoModal() {
  const dId = document.getElementById('m-dealer-id').value;
  const dName = document.getElementById('m-dealer-display').value;
  const addr = document.getElementById('m-address').value.trim();
  const poNum = document.getElementById('m-po-number').value.trim().toUpperCase();
  const poDate = document.getElementById('m-po-date').value;
  if (!dId) { alert('Please select a Dealer first.'); openDealerSearchModal(); return; }
  if (!poNum) { alert('Please enter PO #.'); document.getElementById('m-po-number').focus(); return; }

  const d = DEALERS.find(x => String(x.id) === String(dId));
  document.getElementById('po-dealer-id').value = dId;
  document.getElementById('po-address').value = addr;
  document.getElementById('po-city').value = d && d.city ? d.city : '';
  document.getElementById('po-number').value = poNum;
  document.getElementById('po-date').value = poDate;
  document.getElementById('po-region').value = document.getElementById('m-region').value;
  document.getElementById('po-courier').value = document.getElementById('m-courier').value;
  document.getElementById('po-remarks').value = document.getElementById('m-remarks').value.trim();
  document.getElementById('po-bank').value = document.getElementById('m-bank').value.trim();
  document.getElementById('po-cheque').value = document.getElementById('m-cheque').value.trim();
  document.getElementById('po-duedate').value = document.getElementById('m-duedate').value;

  const ctrl = 'DAVAO - ' + poNum;
  const region = document.getElementById('po-region').value.toUpperCase();
  const courier = document.getElementById('po-courier').value;
  const remarks = document.getElementById('po-remarks').value;

  document.getElementById('live-b-ctrl').textContent = ctrl;
  document.getElementById('live-b-dealer').innerHTML = esc(dName) + ' &#9662;';
  document.getElementById('live-b-address').textContent = addr || 'No address specified (click to edit)';
  document.getElementById('live-b-meta').textContent = `${courier} (${region}) | PO Date: ${poDate}${remarks ? ' | ' + remarks : ''}`;

  closeModal('modal-po-info');
  renderDraft();
  document.getElementById('registered-item-bar').focus();
}

/* ---- DEALER SEARCH & EDIT ---- */
function openDealerSearchModal() {
  document.getElementById('modal-dealer-search').classList.add('open');
  document.getElementById('dealer-modal-q').value = '';
  renderDealerModal();
  setTimeout(() => document.getElementById('dealer-modal-q').focus(), 60);
}
document.getElementById('dealer-modal-q').addEventListener('input', renderDealerModal);

function renderDealerModal() {
  const q = document.getElementById('dealer-modal-q').value.trim().toLowerCase();
  const list = DEALERS.filter(d => !q || (d.name + ' ' + (d.address || '') + ' ' + (d.city || '') + ' ' + d.region + ' ' + d.default_courier).toLowerCase().includes(q));
  document.getElementById('dealer-modal-tbody').innerHTML = list.map(d => `
    <tr class="selectable" onclick="selectDealer(${d.id})">
      <td>
        <strong>${esc(d.name)}</strong>
        <span class="cust-addr">${esc(d.address || d.city || 'No address saved')}</span>
      </td>
      <td>${esc((d.region || '').toUpperCase())}</td>
      <td>${esc(d.default_courier)}</td>
      <td><button type="button" class="btn btn-primary btn-sm" onclick="event.stopPropagation();selectDealer(${d.id})">Select</button></td>
    </tr>
  `).join('') || '<tr><td colspan="4" style="text-align:center;color:var(--muted);padding:16px;">No matching dealer found.</td></tr>';
}

function selectDealer(id) {
  const d = DEALERS.find(x => x.id === id);
  if (!d) return;
  document.getElementById('m-dealer-id').value = d.id;
  document.getElementById('m-dealer-display').value = d.name;
  document.getElementById('m-address').value = d.address || d.city || '';
  document.getElementById('m-region').value = d.region || 'mindanao';
  document.getElementById('m-courier').value = d.default_courier || 'SPX';
  updateModalControlPreview();
  closeModal('modal-dealer-search');
  if (!document.getElementById('m-address').value) setTimeout(() => document.getElementById('m-address').focus(), 50);
}

function selectDealerRow(id, tr) {
  selectedDealerId = id;
  document.querySelectorAll('#dealers-tab-tbody tr.selectable').forEach(r => r.classList.remove('selected'));
  if (tr) tr.classList.add('selected');
  const d = DEALERS.find(x => x.id === id);
  document.getElementById('dlr-selected-label').textContent = d ? `${d.name}${d.address ? ' — ' + d.address : ''}` : 'None';
  document.getElementById('btn-dlr-edit').disabled = !d;
}
function editSelectedDealer() { const d = DEALERS.find(x => x.id === selectedDealerId); if (d) openDealerEditModal(d); }
function openDealerEditModal(d) {
  document.getElementById('dlr-modal-title').textContent = d ? 'Edit Dealer Information' : 'Add New Dealer';
  document.getElementById('md-id').value = d ? d.id : '';
  document.getElementById('md-name').value = d ? d.name : '';
  document.getElementById('md-city').value = d ? (d.city || '') : '';
  document.getElementById('md-address').value = d ? (d.address || '') : '';
  document.getElementById('md-region').value = d ? (d.region || 'mindanao') : 'mindanao';
  document.getElementById('md-courier').value = d ? (d.default_courier || 'SPX') : 'SPX';
  document.getElementById('md-notes').value = d ? (d.notes || '') : '';
  document.getElementById('modal-dealer-edit').classList.add('open');
  setTimeout(() => document.getElementById('md-name').focus(), 60);
}

/* ---- BREAKDOWN CARD ---- */
function buildBreakdownHTML(o, compact = false) {
  let gross = 0, net = 0, qty = 0, calcSf = 0;
  const ctrlNo = 'DAVAO - ' + o.po_number;
  const addr = o.dealer_address || o.city || 'No address specified';
  const rows = (o.items || []).map((l, idx) => {
    const g = l.qty * l.wholesale_snapshot;
    const netUnit = l.wholesale_snapshot * (1 - l.discount_snapshot / 100);
    const n = g * (1 - l.discount_snapshot / 100);
    qty += Number(l.qty); gross += g; net += n;
    if (l.product) {
      const moq = Math.max(1, Number(l.moq_snapshot || l.product.moq || 1));
      let r = 0;
      if (o.courier === 'SPX') r = o.region === 'visayas' ? Number(l.product.sf_visayas_spx || l.product.sf_mindanao_spx) : Number(l.product.sf_mindanao_spx);
      else if (o.courier === 'J&T') r = o.region === 'visayas' ? Number(l.product.sf_visayas_jnt || l.product.sf_mindanao_jnt) : Number(l.product.sf_mindanao_jnt);
      else if (o.courier === 'FLASH') r = Number(l.product.sf_flash);
      calcSf += (Number(l.qty) / moq) * r;
    }
    return `
      <tr>
        ${compact ? '' : `<td>${idx + 1}</td>`}
        <td>${l.code_snapshot ? `<span class="badge b-code">${esc(l.code_snapshot)}</span>` : '<span class="badge b-nocode">NO CODE</span>'}</td>
        <td><strong>${esc(l.name_snapshot)}</strong>${compact && l.size_snapshot ? `<div style="font-size:11px;color:var(--muted);">${esc(l.size_snapshot)}</div>` : ''}</td>
        ${compact ? '' : `<td>${esc(l.size_snapshot || '—')}</td>`}
        <td class="num"><strong>${l.qty}</strong></td>
        <td class="num">${php(l.wholesale_snapshot)}</td>
        ${compact ? '' : `<td class="num">${php(g)}</td>`}
        ${compact ? '' : `<td class="num">${php(netUnit)} <small style="color:var(--muted);">(-${l.discount_snapshot}%)</small></td>`}
        <td class="num"><strong>${php(n)}</strong></td>
      </tr>`;
  }).join('');

  const finalSf = Number(o.shipping_fee || 0) > 0 ? Number(o.shipping_fee) : calcSf;
  const unserved = o.is_cancelled ? 0 : Math.max(0, net - Number(o.served_net || 0));

  return `
    <div class="shot-card">
      <div class="po-sky-banner" style="margin-bottom:10px;">
        <div>
          <strong style="font-size:15px;">${esc(o.dealer_name_snapshot)}</strong>
          <div style="font-size:12px; font-weight:600; margin-top:2px;">${esc(addr)}</div>
          <small>${esc(o.courier)} (${esc((o.region||'').toUpperCase())})${o.remarks ? ' &bull; ' + esc(o.remarks) : ''}</small>
        </div>
        <div style="text-align:right;">
          <small style="display:block; font-weight:700; opacity:0.8; font-size:10px;">PO CONTROL #</small>
          <span style="font-size:17px; font-weight:800;">${esc(ctrlNo)}</span>
        </div>
      </div>

      <div class="shot-meta">
        <div><small>PO Date</small><strong>${esc((o.order_date||'').slice(0,10))}</strong></div>
        <div><small>JO # (Main Office)</small><strong>${esc(o.jo_number || 'Pending')}</strong></div>
        <div><small>JO Date</small><strong>${esc((o.jo_date||'').slice(0,10) || '—')}</strong></div>
        <div><small>Date Shipped</small><strong>${esc((o.date_shipped||'').slice(0,10) || '—')}</strong></div>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              ${compact ? '' : '<th>#</th>'}<th>Code</th><th>Item</th>${compact ? '' : '<th>Size</th>'}
              <th class="num">Qty</th><th class="num">Wholesale</th>${compact ? '' : '<th class="num">Gross</th>'}${compact ? '' : '<th class="num">Net Unit</th>'}<th class="num">Net Total</th>
            </tr>
          </thead>
          <tbody>${rows}</tbody>
        </table>
      </div>

      <div class="shot-box">
        <div class="shot-line"><span>Total Qty (${(o.items||[]).length} lines):</span><strong>${qty} pcs</strong></div>
        <div class="shot-line"><span>Gross Amount:</span><strong>${php(gross)}</strong></div>
        <div class="shot-line"><span>Net Amount (-5%):</span><strong>${php(net)}</strong></div>
        <div class="shot-line"><span>Computed SF (${esc(o.courier)}):</span><strong>${php(finalSf)}</strong></div>
        ${Number(o.rebate_deduction || 0) > 0 ? `<div class="shot-line"><span>Less Rebate:</span><span>-${php(o.rebate_deduction)}</span></div>` : ''}
        <div class="shot-line"><span>Served Net:</span><strong style="color:var(--success);">${php(o.served_net)}</strong></div>
        <div class="shot-line big"><span>Unserved Balance:</span><span>${php(unserved)}</span></div>
      </div>
    </div>`;
}

function selectOrderPane(pane, id, tr) {
  selectedOrderIds[pane] = id;
  const tableSelector = pane === 'active' ? '#active-orders-table' : '#completed-orders-table';
  document.querySelectorAll(tableSelector + ' tr.selectable').forEach(r => r.classList.remove('selected'));
  if (tr) tr.classList.add('selected');
  const o = ORDERS.find(x => x.id === id);
  const ctrl = o ? ('DAVAO - ' + o.po_number) : 'None';

  if (pane === 'active') {
    document.getElementById('act-selected-label').textContent = ctrl;
    document.getElementById('btn-act-shot').disabled = !o;
    document.getElementById('btn-act-fulfill').disabled = !o || o.is_cancelled;
    document.getElementById('btn-act-cancel').disabled = !o;
    if (o) {
      document.getElementById('btn-act-cancel').textContent = o.is_cancelled ? 'Restore' : 'Cancel / Restore';
      document.getElementById('act-breakdown-body').innerHTML = buildBreakdownHTML(o, true);
    }
  } else {
    document.getElementById('comp-selected-label').textContent = ctrl;
    document.getElementById('btn-comp-shot').disabled = !o;
    document.getElementById('btn-comp-fulfill').disabled = !o;
    if (o) document.getElementById('comp-breakdown-body').innerHTML = buildBreakdownHTML(o, true);
  }
}

function viewOrderModal(pane) { const o = ORDERS.find(x => x.id === selectedOrderIds[pane]); if (o) openPoModal(o); }
function openPoModalById(id) { const o = ORDERS.find(x => x.id === id); if (o) openPoModal(o); }

function openFulfillmentModal(pane) {
  const o = ORDERS.find(x => x.id === selectedOrderIds[pane]);
  if (!o || o.is_cancelled) return;
  document.getElementById('fulfill-po-label').textContent = 'DAVAO - ' + o.po_number;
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

function toggleCancelOrder(pane) {
  const o = ORDERS.find(x => x.id === selectedOrderIds[pane]);
  if (!o) return;
  const form = document.getElementById('cancel-order-form');
  form.action = BASE_ORDERS_URL + '/' + o.id + '/cancel';
  form.submit();
}

/* ---- CATALOG / INVENTORY ---- */
function selectCatalogRow(id, tr) {
  selectedProductId = id;
  document.querySelectorAll('#catalog-tbody tr.selectable').forEach(r => r.classList.remove('selected'));
  if (tr) tr.classList.add('selected');
  const p = PRODUCTS.find(x => x.id === id);
  document.getElementById('cat-selected-label').textContent = p ? `[${p.code || 'NO CODE'}] ${p.name} — ${php(p.wholesale_price)}` : 'None';
  document.getElementById('btn-cat-edit').disabled = !p;
}
function editSelectedProduct() { const p = PRODUCTS.find(x => x.id === selectedProductId); if (p) openProductModal(p); }

/* ---- 2-STEP ITEM SELECTION ---- */
function initItemModalCats() {
  const cats = ['ALL', ...new Set(PRODUCTS.map(p => p.category))];
  document.getElementById('item-modal-cat').innerHTML = cats.map(c => `<option value="${esc(c)}">${c === 'ALL' ? 'All Categories' : esc(c)}</option>`).join('');
}
function openItemSearchModal() {
  initItemModalCats();
  document.getElementById('modal-item-search').classList.add('open');
  renderItemModal();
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
    return `
      <tr class="selectable" onclick="registerItemInBar(${p.id})">
        <td><div style="display:flex; align-items:center; gap:8px;">${thumb}<div><strong>${esc(p.name)}</strong></div></div></td>
        <td>${p.code ? `<span class="badge b-code">${esc(p.code)}</span>` : '<span class="badge b-nocode">NO CODE</span>'}</td>
        <td><small>${esc(p.category)}</small><br/><strong>${esc(p.size || '—')}</strong></td>
        <td class="num">${p.moq || 1}</td>
        <td class="num">${php(p.srp)}</td>
        <td class="num"><strong>${php(p.wholesale_price)}</strong></td>
        <td class="num" style="color:var(--primary); font-weight:700;">${php(net)}</td>
        <td class="num"><small>${php(p.sf_mindanao_spx)} / ${php(p.sf_mindanao_jnt)}</small></td>
        <td><button type="button" class="btn btn-primary btn-sm" onclick="event.stopPropagation();registerItemInBar(${p.id})">Select</button></td>
      </tr>
    `;
  }).join('') || '<tr><td colspan="9" style="text-align:center;color:var(--muted);padding:18px;">No matching items found.</td></tr>';
}

function registerItemInBar(id) {
  const p = PRODUCTS.find(x => x.id === id);
  if (!p) return;
  registeredProduct = p;
  const codeTag = p.code ? `[${p.code}]` : '[NO CODE]';
  document.getElementById('registered-item-bar').value = `${codeTag} ${p.name} (${p.size || '—'}) | Whs ${php(p.wholesale_price)} | MOQ ${p.moq || 1}`;
  const qtyInput = document.getElementById('registered-item-qty');
  qtyInput.disabled = false;
  qtyInput.value = p.moq || 1;
  document.getElementById('btn-enter-item').disabled = false;
  closeModal('modal-item-search');
  setTimeout(() => { qtyInput.focus(); qtyInput.select(); }, 50);
}

function enterRegisteredItem() {
  if (!registeredProduct) return;
  const p = registeredProduct;
  const qty = Math.max(1, Number(document.getElementById('registered-item-qty').value || 1));
  draftLines.push({
    product_id: p.id, code: p.code || '', name: p.name, size: p.size || '',
    qty, ws: Number(p.wholesale_price || 0), disc: Number(p.default_discount ?? 5), moq: p.moq || 1,
    mspx: Number(p.sf_mindanao_spx || 0), mjnt: Number(p.sf_mindanao_jnt || 0),
    vspx: Number(p.sf_visayas_spx || 0), flash: Number(p.sf_flash || 0)
  });

  registeredProduct = null;
  document.getElementById('registered-item-bar').value = '';
  const qtyInput = document.getElementById('registered-item-qty');
  qtyInput.value = ''; qtyInput.disabled = true;
  document.getElementById('btn-enter-item').disabled = true;

  renderDraft();
  document.getElementById('registered-item-bar').focus();
}

document.getElementById('registered-item-qty').addEventListener('keydown', function(e) {
  if (e.key === 'Enter') { e.preventDefault(); enterRegisteredItem(); }
});
document.getElementById('po-form').addEventListener('keydown', function(e) {
  if (e.key === 'Enter' && e.target.tagName === 'INPUT' && e.target.type !== 'submit') e.preventDefault();
});

document.getElementById('po-sf-auto').addEventListener('change', renderDraft);
document.getElementById('po-sf').addEventListener('input', updateLiveTotalsOnly);
document.getElementById('po-rebate').addEventListener('input', updateLiveTotalsOnly);

function addCustomLine() {
  const name = prompt('Enter uncoded / custom item name:');
  if (!name) return;
  const size = prompt('Enter size (optional):', '') || '';
  const ws = Number(prompt('Enter Wholesale Price:', '0') || 0);
  const qty = Math.max(1, Number(prompt('Quantity:', '1') || 1));
  draftLines.push({ product_id: '', code: '', name, size, qty, ws, disc: 5, moq: 1, mspx: 0, mjnt: 0, vspx: 0, flash: 0 });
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
  closeModal('modal-draft-qty');
  renderDraft();
}

function removeSelectedDraftLine() {
  if (selectedDraftIdx === null || !draftLines[selectedDraftIdx]) return;
  draftLines.splice(selectedDraftIdx, 1);
  selectedDraftIdx = null;
  renderDraft();
}

function renderDraft() {
  const region = document.getElementById('po-region').value;
  const courier = document.getElementById('po-courier').value;
  let autoSF = 0;

  if (selectedDraftIdx !== null && !draftLines[selectedDraftIdx]) selectedDraftIdx = null;

  document.getElementById('draft-tbody').innerHTML = draftLines.map((l, i) => {
    const g = l.qty * l.ws;
    const n = g * (1 - l.disc / 100);
    let rate = courier === 'SPX' ? (region === 'visayas' ? (l.vspx || l.mspx) : l.mspx) : courier === 'J&T' ? l.mjnt : courier === 'FLASH' ? l.flash : 0;
    const lineSF = (l.qty / Math.max(1, l.moq)) * rate;
    autoSF += lineSF;
    const selClass = i === selectedDraftIdx ? 'selected' : '';
    return `
      <tr class="selectable ${selClass}" onclick="selectDraftRow(${i})" ondblclick="selectDraftRow(${i}); openDraftQtyModal();">
        <td>${l.code ? `<span class="badge b-code">${esc(l.code)}</span>` : '<span class="badge b-nocode">NO CODE</span>'}</td>
        <td><strong>${esc(l.name)}</strong></td>
        <td>${esc(l.size)}</td>
        <td class="num"><strong>${l.qty}</strong></td>
        <td class="num">${php(l.ws)}</td>
        <td class="num">${php(g)}</td>
        <td class="num">${l.disc}%</td>
        <td class="num"><strong>${php(n)}</strong></td>
        <td class="num">${lineSF > 0 ? php(lineSF) : '—'}</td>
        <td>${l.qty >= l.moq ? `<span class="badge b-served">OK</span>` : `<span class="badge b-partial">&lt;${l.moq}</span>`}</td>
      </tr>`;
  }).join('') || '<tr><td colspan="10" style="text-align:center;color:var(--muted);padding:16px;">No items added yet. Search an item above, enter Qty, and press Enter.</td></tr>';

  const selLine = selectedDraftIdx !== null ? draftLines[selectedDraftIdx] : null;
  document.getElementById('draft-selected-label').textContent = selLine ? `${selLine.name} (Qty: ${selLine.qty})` : 'None (click row to select)';
  document.getElementById('btn-draft-qty').disabled = !selLine;
  document.getElementById('btn-draft-del').disabled = !selLine;

  if (document.getElementById('po-sf-auto').checked) {
    document.getElementById('po-sf').value = autoSF.toFixed(2);
  }
  updateLiveTotalsOnly();
}

function updateLiveTotalsOnly() {
  let totalQty = 0, totalGross = 0, totalNet = 0;
  draftLines.forEach(l => {
    const g = l.qty * l.ws;
    totalQty += l.qty; totalGross += g; totalNet += g * (1 - l.disc / 100);
  });
  const sf = Number(document.getElementById('po-sf').value || 0);
  const reb = Number(document.getElementById('po-rebate').value || 0);
  document.getElementById('draft-qty').textContent = `${draftLines.length} / ${totalQty} pcs`;
  document.getElementById('draft-gross').textContent = php(totalGross);
  document.getElementById('draft-net').textContent = php(totalNet);
  document.getElementById('draft-sf-lbl').textContent = php(sf);
  document.getElementById('draft-reb-lbl').textContent = '-' + php(reb);
  document.getElementById('draft-grand').textContent = php(totalNet + sf - reb);
}

function prepareSubmit() {
  if (!document.getElementById('po-dealer-id').value) {
    alert('Please click "Select Dealer" on the breakdown card to select a Dealer & PO Info first.');
    openPoInfoModal();
    return false;
  }
  if (!draftLines.length) {
    alert('Please add at least one item.');
    openItemSearchModal();
    return false;
  }
  const c = document.getElementById('hidden-items-container');
  c.innerHTML = draftLines.map((l, i) => `
    <input type="hidden" name="items[${i}][product_id]" value="${esc(l.product_id)}" />
    <input type="hidden" name="items[${i}][code]" value="${esc(l.code)}" />
    <input type="hidden" name="items[${i}][name]" value="${esc(l.name)}" />
    <input type="hidden" name="items[${i}][size]" value="${esc(l.size)}" />
    <input type="hidden" name="items[${i}][qty]" value="${l.qty}" />
    <input type="hidden" name="items[${i}][ws]" value="${l.ws}" />
    <input type="hidden" name="items[${i}][disc]" value="${l.disc}" />
    <input type="hidden" name="items[${i}][moq]" value="${l.moq}" />
  `).join('');
  return true;
}

function openProductModal(p) {
  document.getElementById('prod-modal-title').textContent = p ? 'Edit Inventory Item / Update Price' : 'Add New Inventory Item';
  document.getElementById('mp-id').value = p ? p.id : '';
  document.getElementById('mp-name').value = p ? p.name : '';
  document.getElementById('mp-code').value = p ? (p.code || '') : '';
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

function openPoModal(o) {
  document.getElementById('po-print-body').innerHTML = buildBreakdownHTML(o, false);
  document.getElementById('modal-po').classList.add('open');
}
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    const open = [...document.querySelectorAll('.modal-backdrop.open')];
    if (open.length) open[open.length - 1].classList.remove('open');
  }
});

// Initialize
applySidebarState();
const initPo = suggestPoForDate(document.getElementById('po-date').value);
document.getElementById('po-number').value = initPo;
document.getElementById('live-b-ctrl').textContent = 'DAVAO - ' + initPo;
renderDraft();
renderDashboard();
renderCustomReport();

if (CREATED_ORDER_ID) {
  const created = ORDERS.find(x => x.id === CREATED_ORDER_ID);
  if (created) openOrderInPane(created);
} else {
  const firstAct = document.querySelector('.active-row');
  if (firstAct) selectOrderPane('active', Number(firstAct.dataset.id), firstAct);
  const firstComp = document.querySelector('.comp-row');
  if (firstComp) selectOrderPane('completed', Number(firstComp.dataset.id), firstComp);
}
</script>
</body>
</html>