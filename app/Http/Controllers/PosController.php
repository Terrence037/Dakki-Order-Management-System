<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $orders = PurchaseOrder::with('items')->latest('order_date')->latest('id')->get();
        $products = Product::where('is_active', true)
            ->withSum(['orderItems as tracked_qty' => fn($q) => $q->whereHas('purchaseOrder', fn($po) => $po->where('is_cancelled', false))], 'qty')
            ->orderBy('category')->orderBy('name')->get();
        $dealers = Dealer::where('is_active', true)->orderBy('name')->get();

        return view('pos.index', compact('orders', 'products', 'dealers'));
    }

    public function storeOrder(Request $request)
    {
        $data = $request->validate([
            'po_number' => 'required|string|max:50|unique:purchase_orders,po_number',
            'order_date' => 'required|date',
            'dealer_id' => 'required|exists:dealers,id',
            'city' => 'required|string|max:100',
            'region' => 'required|in:mindanao,visayas',
            'courier' => 'required|string|max:50',
            'remarks' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:100',
            'cheque_no' => 'nullable|string|max:100',
            'due_date' => 'nullable|date',
            'shipping_fee' => 'nullable|numeric|min:0',
            'rebate_deduction' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.code' => 'nullable|string|max:50',
            'items.*.name' => 'required|string|max:255',
            'items.*.size' => 'nullable|string|max:50',
            'items.*.brand_type' => 'nullable|in:house,outside',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.ws' => 'required|numeric|min:0',
            'items.*.disc' => 'required|numeric|min:0|max:100',
            'items.*.moq' => 'nullable|integer|min:1',
        ]);

        $po = DB::transaction(function () use ($data) {
            $dealer = Dealer::findOrFail($data['dealer_id']);
            $cityUpper = strtoupper(trim($data['city']));
            $poNumber = strtoupper(trim($data['po_number']));
            $controlNo = $cityUpper . ' - ' . $poNumber;

            if (empty($dealer->city)) {
                $dealer->update(['city' => $cityUpper]);
            }

            $po = PurchaseOrder::create([
                'po_number' => $poNumber,
                'po_control_no' => $controlNo,
                'order_date' => $data['order_date'],
                'dealer_id' => $dealer->id,
                'dealer_name_snapshot' => $dealer->name,
                'city' => $cityUpper,
                'region' => $data['region'],
                'courier' => $data['courier'],
                'remarks' => $data['remarks'] ?? null,
                'bank_name' => $data['bank_name'] ?? null,
                'cheque_no' => $data['cheque_no'] ?? null,
                'due_date' => $data['due_date'] ?? null,
                'shipping_fee' => $data['shipping_fee'] ?? 0,
                'rebate_deduction' => $data['rebate_deduction'] ?? 0,
                'served_net' => 0,
            ]);

            foreach ($data['items'] as $line) {
                $product = !empty($line['product_id']) ? Product::find($line['product_id']) : null;
                $po->items()->create([
                    'product_id' => $product?->id,
                    'code_snapshot' => $product ? $product->code : ($line['code'] ?: null),
                    'name_snapshot' => $product ? $product->name : $line['name'],
                    'size_snapshot' => $product ? $product->size : ($line['size'] ?? null),
                    'brand_type_snapshot' => $product ? ($product->brand_type ?? 'house') : ($line['brand_type'] ?? 'house'),
                    'qty' => $line['qty'],
                    'wholesale_snapshot' => $product ? $product->wholesale_price : $line['ws'],
                    'discount_snapshot' => $product ? $product->default_discount : $line['disc'],
                    'moq_snapshot' => $product ? $product->moq : ($line['moq'] ?? 1),
                ]);
            }

            return $po;
        });

        return back()
            ->with('success', "Purchase Order {$po->display_control_no} created!")
            ->with('created_order_id', $po->id);
    }

    public function updateFulfillment(Request $request, PurchaseOrder $order)
    {
        $data = $request->validate([
            'jo_number' => 'nullable|string|max:60',
            'jo_date' => 'nullable|date',
            'date_shipped' => 'nullable|date',
            'served_net' => 'required|numeric|min:0',
            'bank_name' => 'nullable|string|max:100',
            'cheque_no' => 'nullable|string|max:100',
            'due_date' => 'nullable|date',
            'remarks' => 'nullable|string|max:255',
        ]);

        $order->update($data);
        return back()->with('success', "Updated JO / Shipping / Served details for {$order->display_control_no}.");
    }

    public function toggleCancel(PurchaseOrder $order)
    {
        $order->update(['is_cancelled' => !$order->is_cancelled]);
        return back()->with('success', 'Order status updated.');
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'id' => 'nullable|exists:products,id',
            'code' => 'nullable|string|max:50',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'brand_type' => 'required|in:house,outside',
            'size' => 'nullable|string|max:50',
            'moq' => 'required|integer|min:1',
            'srp' => 'required|numeric|min:0',
            'wholesale_price' => 'required|numeric|min:0',
            'default_discount' => 'required|numeric|min:0|max:100',
            'sf_mindanao_spx' => 'nullable|numeric|min:0',
            'sf_mindanao_jnt' => 'nullable|numeric|min:0',
            'sf_visayas_spx' => 'nullable|numeric|min:0',
            'sf_flash' => 'nullable|numeric|min:0',
            'image_data' => 'nullable|string',
        ]);

        if (!empty($data['id'])) {
            Product::findOrFail($data['id'])->update($data);
        } else {
            Product::create($data);
        }

        return back()->with('success', 'Inventory / Catalog item saved!');
    }

    public function storeDealer(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:dealers,name',
            'city' => 'nullable|string|max:100',
            'region' => 'required|in:mindanao,visayas',
            'default_courier' => 'required|string|max:50',
            'notes' => 'nullable|string|max:255',
        ]);
        if (!empty($data['city'])) {
            $data['city'] = strtoupper(trim($data['city']));
        }
        Dealer::create($data);
        return back()->with('success', 'Dealer added!');
    }

    private function detectBrandType(?string $name, ?string $explicit = null): string
    {
        if ($explicit) {
            $e = strtolower(trim($explicit));
            if (str_contains($e, 'out') || str_contains($e, 'lic')) return 'outside';
            if (str_contains($e, 'house') || str_contains($e, 'dakki')) return 'house';
        }
        $n = strtolower((string) $name);
        foreach (['kitty', 'hello kitty', 'kt ', 'spongebob', 'sb ', 'sanrio', 'kuromi', 'cinnamoroll', 'mymelody', 'disney', 'pokemon'] as $kw) {
            if (str_contains($n, $kw)) return 'outside';
        }
        return 'house';
    }

    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $rawHeaders = fgetcsv($handle);
        if (!$rawHeaders) {
            return back()->withErrors(['csv_file' => 'CSV file is empty.']);
        }

        $headers = array_map(fn($h) => strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '_', $h), '_')), $rawHeaders);
        $col = fn($row, $candidates) => collect($candidates)->map(function ($key) use ($headers, $row) {
            $idx = array_search($key, $headers, true);
            return $idx !== false && isset($row[$idx]) ? trim($row[$idx]) : null;
        })->first(fn($v) => $v !== null && $v !== '');

        $num = fn($v) => $v === null || $v === '' ? 0.0 : (float) preg_replace('/[^0-9.\-]/', '', $v);
        $parseDate = function ($v) {
            if (!$v) return null;
            try { return Carbon::parse($v)->format('Y-m-d'); } catch (\Throwable $e) { return null; }
        };

        $grouped = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (!array_filter($row, fn($v) => trim((string) $v) !== '')) continue;

            $poNum = strtoupper((string) $col($row, ['po_number', 'po', 'po_no', 'control_no']));
            $dealerName = (string) $col($row, ['dealer', 'dealer_name', 'customer', 'name']);
            if (!$poNum || !$dealerName || str_contains(strtolower($dealerName), 'total')) continue;

            if (!isset($grouped[$poNum])) {
                $grouped[$poNum] = [
                    'po_number' => $poNum,
                    'order_date' => $parseDate($col($row, ['order_date', 'po_date', 'date'])) ?? now()->format('Y-m-d'),
                    'dealer_name' => $dealerName,
                    'city' => strtoupper((string) ($col($row, ['city', 'area', 'location']) ?? '')),
                    'region' => strtolower((string) ($col($row, ['region']) ?? 'mindanao')) === 'visayas' ? 'visayas' : 'mindanao',
                    'courier' => (string) ($col($row, ['courier', 'shipping', 'via']) ?? 'SPX'),
                    'jo_number' => $col($row, ['jo_number', 'jo', 'jo_no']),
                    'jo_date' => $parseDate($col($row, ['jo_date'])),
                    'date_shipped' => $parseDate($col($row, ['date_shipped', 'shipped_date'])),
                    'shipping_fee' => $num($col($row, ['sf', 'shipping_fee'])),
                    'served_net' => $num($col($row, ['served', 'served_net', 'served_amount'])),
                    'remarks' => $col($row, ['remarks', 'terms']),
                    'bank_name' => $col($row, ['bank', 'bank_name']),
                    'cheque_no' => $col($row, ['cheque', 'cheque_no']),
                    'due_date' => $parseDate($col($row, ['due_date'])),
                    'is_cancelled' => str_contains(strtolower((string) $col($row, ['status'])), 'cancel'),
                    'lines' => [],
                ];
            }

            $qty = max(1, (int) $num($col($row, ['qty', 'quantity', 'pcs'])));
            $itemName = $col($row, ['item', 'item_description', 'description', 'product']);
            $code = $col($row, ['code', 'sku']);
            $brandExplicit = $col($row, ['brand_type', 'brand']);
            $ws = $num($col($row, ['wholesale', 'wholesale_price', 'ws', 'unit_price']));
            $disc = $col($row, ['disc', 'discount', 'disc_pct']);
            $discVal = $disc !== null ? $num($disc) : 5.0;

            if ($itemName) {
                $grouped[$poNum]['lines'][] = [
                    'code' => $code, 'name' => $itemName,
                    'brand_type' => $this->detectBrandType($itemName, $brandExplicit),
                    'size' => $col($row, ['size']), 'qty' => $qty, 'ws' => $ws, 'disc' => $discVal,
                ];
            } else {
                $gross = $num($col($row, ['gross', 'gross_amount']));
                $net = $num($col($row, ['net', 'net_amount']));
                $unitWs = $gross > 0 ? round($gross / $qty, 2) : ($net > 0 ? round(($net / 0.95) / $qty, 2) : 0);
                $calcDisc = ($gross > 0 && $net > 0) ? round((1 - ($net / $gross)) * 100, 2) : 5.0;
                $grouped[$poNum]['lines'][] = [
                    'code' => null, 'name' => 'Excel Imported Order (' . $qty . ' pcs)',
                    'brand_type' => $this->detectBrandType(null, $brandExplicit),
                    'size' => null, 'qty' => $qty, 'ws' => $unitWs, 'disc' => $calcDisc,
                ];
            }
        }
        fclose($handle);

        $imported = 0; $skipped = 0;
        DB::transaction(function () use ($grouped, &$imported, &$skipped) {
            foreach ($grouped as $poData) {
                if (PurchaseOrder::where('po_number', $poData['po_number'])->exists()) {
                    $skipped++;
                    continue;
                }

                $dealer = Dealer::firstOrCreate(
                    ['name' => $poData['dealer_name']],
                    ['city' => $poData['city'] ?: null, 'region' => $poData['region'], 'default_courier' => $poData['courier']]
                );

                $city = $poData['city'] ?: ($dealer->city ?: 'DAVAO');
                $po = PurchaseOrder::create([
                    'po_number' => $poData['po_number'],
                    'po_control_no' => $city . ' - ' . $poData['po_number'],
                    'jo_number' => $poData['jo_number'],
                    'jo_date' => $poData['jo_date'],
                    'date_shipped' => $poData['date_shipped'],
                    'order_date' => $poData['order_date'],
                    'dealer_id' => $dealer->id,
                    'dealer_name_snapshot' => $dealer->name,
                    'city' => $city,
                    'region' => $poData['region'],
                    'courier' => $poData['courier'],
                    'remarks' => $poData['remarks'],
                    'bank_name' => $poData['bank_name'],
                    'cheque_no' => $poData['cheque_no'],
                    'due_date' => $poData['due_date'],
                    'shipping_fee' => $poData['shipping_fee'],
                    'served_net' => $poData['served_net'],
                    'is_cancelled' => $poData['is_cancelled'],
                ]);

                foreach ($poData['lines'] as $l) {
                    $product = $l['code'] ? Product::where('code', $l['code'])->first() : null;
                    $po->items()->create([
                        'product_id' => $product?->id,
                        'code_snapshot' => $l['code'],
                        'name_snapshot' => $product ? $product->name : $l['name'],
                        'size_snapshot' => $product ? $product->size : $l['size'],
                        'brand_type_snapshot' => $product ? ($product->brand_type ?? 'house') : $l['brand_type'],
                        'qty' => $l['qty'],
                        'wholesale_snapshot' => $l['ws'] > 0 ? $l['ws'] : ($product?->wholesale_price ?? 0),
                        'discount_snapshot' => $l['disc'],
                        'moq_snapshot' => $product?->moq ?? 1,
                    ]);
                }
                $imported++;
            }
        });

        return back()->with('success', "Excel CSV import complete: {$imported} PO(s) imported into MySQL" . ($skipped ? ", {$skipped} duplicate(s) skipped." : "."));
    }

    public function exportCsv()
    {
        $orders = PurchaseOrder::with('items')->orderBy('order_date', 'desc')->get();
        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'PO Control #', 'PO #', 'PO Date', 'JO #', 'JO Date', 'Date Shipped',
                'City', 'Dealer', 'Courier', 'Qty', 'Gross',
                'House Brands Net', 'Outside Brands Net', 'Total Net',
                'Served', 'Unserved', 'SF', 'Status'
            ]);
            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->display_control_no, $o->po_number, $o->order_date->format('Y-m-d'),
                    $o->jo_number ?? '', $o->jo_date?->format('Y-m-d') ?? '', $o->date_shipped?->format('Y-m-d') ?? '',
                    $o->city, $o->dealer_name_snapshot, $o->courier, $o->total_qty, $o->gross_amount,
                    $o->house_net, $o->outside_net, $o->net_amount,
                    $o->served_net, $o->unserved_net, $o->shipping_fee, $o->status
                ]);
            }
            fclose($out);
        }, 'dakki_orders_brand_summary_' . date('Y-m-d') . '.csv');
    }

    public function exportBrandItemsCsv()
    {
        $orders = PurchaseOrder::with('items')->orderBy('order_date', 'desc')->get();
        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'PO Control #', 'PO Date', 'JO #', 'Date Shipped', 'Dealer', 'Brand Type',
                'Code', 'Item Description', 'Size', 'Qty', 'Wholesale', 'Gross', 'Disc %', 'Net Total', 'PO Status'
            ]);
            foreach ($orders as $o) {
                foreach ($o->items as $l) {
                    $g = round($l->qty * $l->wholesale_snapshot, 2);
                    $n = round($g * (1 - $l->discount_snapshot / 100), 2);
                    $bLabel = ($l->brand_type_snapshot === 'outside') ? 'Outside Brand (Licensed)' : 'House Brand (Dakki)';
                    fputcsv($out, [
                        $o->display_control_no, $o->order_date->format('Y-m-d'),
                        $o->jo_number ?? '', $o->date_shipped?->format('Y-m-d') ?? '',
                        $o->dealer_name_snapshot, $bLabel,
                        $l->code_snapshot ?? 'NO CODE', $l->name_snapshot, $l->size_snapshot ?? '',
                        $l->qty, $l->wholesale_snapshot, $g, $l->discount_snapshot, $n, $o->status
                    ]);
                }
            }
            fclose($out);
        }, 'dakki_brand_itemized_report_' . date('Y-m-d') . '.csv');
    }
}