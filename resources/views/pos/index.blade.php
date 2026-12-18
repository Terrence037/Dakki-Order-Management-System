@php
  $activeOrders      = $orders->where('is_cancelled', false);
  $completedOrders   = $activeOrders->filter(fn($o) => $o->status === 'Served');
  $servedCount       = $completedOrders->count();
  $ongoingCount      = $orders->filter(fn($o) => $o->status !== 'Served')->count();
  $existingPoNumbers = $orders->pluck('po_number')->values();

  $ordersPayload = $orders->map(function ($o) {
      return [
          'id'            => $o->id,
          'po_number'     => $o->po_number,
          'po_control_no' => $o->display_control_no,
          'jo_number'     => $o->jo_number,
          'jo_date'       => $o->jo_date?->format('Y-m-d'),
          'date_shipped'  => $o->date_shipped?->format('Y-m-d'),
          'order_date'    => $o->order_date->format('Y-m-d'),
          'month'         => $o->order_date->format('Y-m'),
          'dealer_name'   => $o->dealer_name_snapshot,
          'city'          => $o->city,
          'region'        => $o->region,
          'courier'       => $o->courier,
          'qty'           => $o->total_qty,
          'gross'         => $o->gross_amount,
          'house_net'     => $o->house_net,
          'outside_net'   => $o->outside_net,
          'house_qty'     => $o->house_qty,
          'outside_qty'   => $o->outside_qty,
          'net'           => $o->net_amount,
          'served'        => (float) $o->served_net,
          'unserved'      => $o->unserved_net,
          'sf'            => (float) $o->shipping_fee,
          'bank_name'     => $o->bank_name,
          'cheque_no'     => $o->cheque_no,
          'due_date'      => $o->due_date?->format('Y-m-d'),
          'remarks'       => $o->remarks,
          'status'        => $o->status,
          'is_cancelled'  => $o->is_cancelled,
          'items'         => $o->items->map(fn ($i) => [
              'product_id' => $i->product_id,
              'code'       => $i->code_snapshot,
              'name'       => $i->name_snapshot,
              'size'       => $i->size_snapshot,
              'brand_type' => $i->brand_type_snapshot ?? 'house',
              'qty'        => $i->qty,
              'ws'         => (float) $i->wholesale_snapshot,
              'disc'       => (float) $i->discount_snapshot,
              'gross'      => round($i->qty * $i->wholesale_snapshot, 2),
              'net'        => round($i->qty * $i->wholesale_snapshot * (1 - $i->discount_snapshot / 100), 2),
          ])->values(),
      ];
  })->values();
@endphp

@extends('layouts.app')

@section('content')
  @include('pos.tabs.dashboard')
  @include('pos.tabs.active-orders')
  @include('pos.tabs.completed')
  @include('pos.tabs.reports')
  @include('pos.tabs.new-po')
  @include('pos.tabs.catalog')
  @include('pos.tabs.dealers')
@endsection

@push('modals')
  @include('pos.modals.all')
@endpush

@push('scripts')
  <script>
    window.DAKKI_BOOT = {
      products: @json($products),
      dealers: @json($dealers),
      orders: @json($orders),
      dashOrders: @json($ordersPayload),
      existingPoNums: @json($existingPoNumbers),
      baseOrdersUrl: "{{ url('/orders') }}",
      createdOrderId: @json(session('created_order_id')),
    };
  </script>
  <script src="{{ asset('js/dakki-app.js') }}"></script>
@endpush