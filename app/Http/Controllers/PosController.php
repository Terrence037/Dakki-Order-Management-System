<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PosController extends Controller
{
    public function index()
    {
        $orders = PurchaseOrder::with('items.product')->latest('order_date')->latest('id')->get();
        $products = Product::where('is_active', true)->orderBy('category')->orderBy('name')->get();
        $dealers = Dealer::where('is_active', true)->orderBy('name')->get();

        return view('pos.index', compact('orders', 'products', 'dealers'));
    }

    public function storeOrder(Request $request)
    {
        $data = $request->validate([
            'po_number' => 'required|string|max:50|unique:purchase_orders,po_number',
            'order_date' => 'required|date',
            'dealer_id' => 'required|exists:dealers,id',
            'dealer_address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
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
            'items.*.qty' => 'required|integer|min:1',
            'items.*.ws' => 'required|numeric|min:0',
            'items.*.disc' => 'required|numeric|min:0|max:100',
            'items.*.moq' => 'nullable|integer|min:1',
        ]);

        $po = DB::transaction(function () use ($data) {
            $dealer = Dealer::findOrFail($data['dealer_id']);
            $poNumber = strtoupper(trim($data['po_number']));
            $controlNo = 'DAVAO - ' . $poNumber;

            $cityUpper = !empty($data['city']) ? strtoupper(trim($data['city'])) : ($dealer->city ?? null);
            $address = !empty($data['dealer_address']) ? trim($data['dealer_address']) : ($dealer->address ?? $cityUpper);

            if (empty($dealer->address) && !empty($address)) {
                $dealer->update(['address' => $address]);
            }

            $po = PurchaseOrder::create([
                'po_number' => $poNumber,
                'po_control_no' => $controlNo,
                'order_date' => $data['order_date'],
                'dealer_id' => $dealer->id,
                'dealer_name_snapshot' => $dealer->name,
                'dealer_address' => $address,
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
                    'qty' => $line['qty'],
                    'wholesale_snapshot' => $product ? $product->wholesale_price : $line['ws'],
                    'discount_snapshot' => $product ? $product->default_discount : $line['disc'],
                    'moq_snapshot' => $product ? $product->moq : ($line['moq'] ?? 1),
                ]);
            }

            // If shipping_fee wasn't set manually, persist computed SF
            if ((float) $po->shipping_fee <= 0) {
                $po->load('items.product');
                $po->update(['shipping_fee' => $po->computed_sf]);
            }

            return $po;
        });

        return back()
            ->with('success', "Purchase Order {$po->display_control_no} created! Ready to screenshot & send to Main Office.")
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
        $id = $request->input('id');
        $data = $request->validate([
            'id' => 'nullable|exists:dealers,id',
            'name' => ['required', 'string', 'max:255', Rule::unique('dealers', 'name')->ignore($id)],
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'region' => 'required|in:mindanao,visayas',
            'default_courier' => 'required|string|max:50',
            'notes' => 'nullable|string|max:255',
        ]);

        if (!empty($data['city'])) $data['city'] = strtoupper(trim($data['city']));
        if (!empty($data['address'])) $data['address'] = trim($data['address']);

        if (!empty($data['id'])) {
            Dealer::findOrFail($data['id'])->update($data);
            return back()->with('success', 'Dealer information updated!');
        }

        Dealer::create($data);
        return back()->with('success', 'Dealer added!');
    }

    public function exportCsv()
    {
        return $this->streamOrdersCsv(PurchaseOrder::with('items.product')->orderBy('order_date', 'desc')->get(), 'dakki_all_orders_' . date('Y-m-d') . '.csv');
    }

    public function exportFilteredCsv(Request $request)
    {
        $orders = PurchaseOrder::with('items.product')->orderBy('order_date', 'desc')->get()->filter(function ($o) use ($request) {
            if ($request->filled('from') && $o->order_date->format('Y-m-d') < $request->from) return false;
            if ($request->filled('to') && $o->order_date->format('Y-m-d') > $request->to) return false;
            if ($request->filled('status') && $request->status !== 'ALL' && $o->status !== $request->status) return false;
            if ($request->filled('courier') && $request->courier !== 'ALL' && $o->courier !== $request->courier) return false;
            if ($request->filled('region') && $request->region !== 'ALL' && $o->region !== $request->region) return false;
            if ($request->filled('dealer') && $request->dealer !== 'ALL' && $o->dealer_name_snapshot !== $request->dealer) return false;
            return true;
        });

        if ($request->input('mode') === 'items') {
            return response()->streamDownload(function () use ($orders) {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['PO Control #', 'PO Date', 'JO #', 'Dealer', 'Address', 'Code', 'Item', 'Size', 'Qty', 'Wholesale', 'Gross', 'Disc %', 'Net Total']);
                foreach ($orders as $o) {
                    foreach ($o->items as $l) {
                        $gross = $l->qty * $l->wholesale_snapshot;
                        $net = $gross * (1 - $l->discount_snapshot / 100);
                        fputcsv($out, [
                            $o->display_control_no, $o->order_date->format('Y-m-d'), $o->jo_number ?? '',
                            $o->dealer_name_snapshot, $o->dealer_address ?? $o->city ?? '',
                            $l->code_snapshot ?: 'NO CODE', $l->name_snapshot, $l->size_snapshot,
                            $l->qty, $l->wholesale_snapshot, round($gross, 2), $l->discount_snapshot, round($net, 2)
                        ]);
                    }
                }
                fclose($out);
            }, 'dakki_itemized_report_' . date('Y-m-d') . '.csv');
        }

        return $this->streamOrdersCsv($orders, 'dakki_custom_report_' . date('Y-m-d') . '.csv');
    }

    private function streamOrdersCsv($orders, string $filename)
    {
        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'PO Control #', 'PO #', 'PO Date', 'JO #', 'JO Date', 'Date Shipped',
                'Dealer', 'Address', 'Courier', 'Qty', 'Gross', 'Net', 'Served', 'Unserved', 'Computed SF', 'Status'
            ]);
            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->display_control_no, $o->po_number, $o->order_date->format('Y-m-d'),
                    $o->jo_number ?? '', $o->jo_date?->format('Y-m-d') ?? '', $o->date_shipped?->format('Y-m-d') ?? '',
                    $o->dealer_name_snapshot, $o->dealer_address ?? $o->city ?? '', $o->courier, $o->total_qty,
                    $o->gross_amount, $o->net_amount, $o->served_net, $o->unserved_net, $o->computed_sf, $o->status
                ]);
            }
            fclose($out);
        }, $filename);
    }

    public function downloadSampleCsv()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['po_number', 'order_date', 'dealer', 'address', 'courier', 'region', 'qty', 'gross', 'net', 'served_net', 'shipping_fee', 'jo_number', 'jo_date', 'date_shipped', 'remarks']);
            fputcsv($out, ['18-1201', '2026-12-01', 'JUGARAP, KATHY KIETH P.', 'Tagum City, Davao del Norte', 'SPX', 'mindanao', '20', '7040', '6688', '6688', '904', 'JO-9910', '2026-12-02', '2026-12-04', 'PDC 60 Days']);
            fclose($out);
        }, 'dakki_import_template.csv');
    }

    public function importCsv(Request $request)
    {
        $request->validate(['csv_file' => 'required|file|mimes:csv,txt|max:5120']);
        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $rawHeaders = fgetcsv($handle);
        if (!$rawHeaders) return back()->withErrors(['csv_file' => 'CSV file is empty.']);

        $headers = array_map(fn($h) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $h))), $rawHeaders);
        $imported = 0; $skipped = 0;

        DB::transaction(function () use ($handle, $headers, &$imported, &$skipped) {
            while (($row = fgetcsv($handle)) !== false) {
                if (count(array_filter($row, fn($v) => trim((string)$v) !== '')) === 0) continue;
                $rec = [];
                foreach ($headers as $i => $h) $rec[$h] = isset($row[$i]) ? trim($row[$i]) : '';

                $poNum = strtoupper($rec['po_number'] ?? $rec['po #'] ?? $rec['po#'] ?? '');
                $dealerName = $rec['dealer'] ?? $rec['name of dealer'] ?? $rec['dealer_name'] ?? '';
                if (!$poNum || !$dealerName) { $skipped++; continue; }
                if (PurchaseOrder::where('po_number', $poNum)->exists()) { $skipped++; continue; }

                $dealer = Dealer::firstOrCreate(
                    ['name' => $dealerName],
                    [
                        'address' => $rec['address'] ?? null,
                        'region' => strtolower($rec['region'] ?? 'mindanao') === 'visayas' ? 'visayas' : 'mindanao',
                        'default_courier' => $rec['courier'] ?? 'SPX',
                    ]
                );

                $cleanNum = fn($v) => (float) preg_replace('/[^0-9.\-]/', '', (string) ($v ?? '0'));
                $qty = max(1, (int) $cleanNum($rec['qty'] ?? 1));
                $gross = $cleanNum($rec['gross'] ?? $rec['gross amount'] ?? 0);
                $net = $cleanNum($rec['net'] ?? $rec['net amount'] ?? $gross);
                $served = $cleanNum($rec['served_net'] ?? $rec['served'] ?? $rec['served amount'] ?? 0);
                $sf = $cleanNum($rec['shipping_fee'] ?? $rec['sf'] ?? 0);
                $wsUnit = $qty > 0 ? round($gross / $qty, 2) : 0;
                $discPct = $gross > 0 ? round(max(0, (1 - ($net / $gross)) * 100), 2) : 5.00;

                $parseDate = function ($d) {
                    if (!$d) return null;
                    try { return \Carbon\Carbon::parse($d)->format('Y-m-d'); } catch (\Throwable $e) { return null; }
                };

                $po = PurchaseOrder::create([
                    'po_number' => $poNum,
                    'po_control_no' => 'DAVAO - ' . $poNum,
                    'jo_number' => ($rec['jo_number'] ?? $rec['jo #'] ?? '') ?: null,
                    'jo_date' => $parseDate($rec['jo_date'] ?? null),
                    'date_shipped' => $parseDate($rec['date_shipped'] ?? null),
                    'order_date' => $parseDate($rec['order_date'] ?? $rec['date'] ?? null) ?? date('Y-m-d'),
                    'dealer_id' => $dealer->id,
                    'dealer_name_snapshot' => $dealer->name,
                    'dealer_address' => ($rec['address'] ?? '') ?: $dealer->address,
                    'city' => $dealer->city,
                    'region' => strtolower($rec['region'] ?? $dealer->region) === 'visayas' ? 'visayas' : 'mindanao',
                    'courier' => ($rec['courier'] ?? '') ?: $dealer->default_courier,
                    'remarks' => ($rec['remarks'] ?? '') ?: 'Imported from Excel CSV',
                    'shipping_fee' => $sf,
                    'rebate_deduction' => 0,
                    'served_net' => $served,
                ]);

                $po->items()->create([
                    'product_id' => null,
                    'code_snapshot' => ($rec['code'] ?? '') ?: null,
                    'name_snapshot' => ($rec['item'] ?? '') ?: 'Imported Excel Order Summary',
                    'size_snapshot' => $rec['size'] ?? null,
                    'qty' => $qty,
                    'wholesale_snapshot' => $wsUnit,
                    'discount_snapshot' => $discPct,
                    'moq_snapshot' => 1,
                ]);
                $imported++;
            }
        });
        fclose($handle);

        return back()->with('success', "Orders CSV Import complete: {$imported} imported, {$skipped} skipped.");
    }

    public function importDealersCsv(Request $request)
    {
        $request->validate(['dealer_csv_file' => 'required|file|mimes:csv,txt|max:5120']);
        $handle = fopen($request->file('dealer_csv_file')->getRealPath(), 'r');
        $rawHeaders = fgetcsv($handle);
        if (!$rawHeaders) return back()->withErrors(['dealer_csv_file' => 'Dealer CSV file is empty.']);

        $headers = array_map(fn($h) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $h))), $rawHeaders);
        $updated = 0;

        DB::transaction(function () use ($handle, $headers, &$updated) {
            while (($row = fgetcsv($handle)) !== false) {
                if (count(array_filter($row, fn($v) => trim((string)$v) !== '')) === 0) continue;
                $rec = [];
                foreach ($headers as $i => $h) $rec[$h] = isset($row[$i]) ? trim($row[$i]) : '';

                $name = $rec['name'] ?? $rec['dealer'] ?? $rec['name of dealer'] ?? $rec['dealer_name'] ?? '';
                if (!$name) continue;

                $addr = $rec['address'] ?? $rec['full address'] ?? $rec['dealer_address'] ?? '';
                $city = $rec['city'] ?? '';
                $region = strtolower($rec['region'] ?? 'mindanao') === 'visayas' ? 'visayas' : 'mindanao';
                $courier = $rec['courier'] ?? $rec['default_courier'] ?? 'SPX';

                Dealer::updateOrCreate(
                    ['name' => $name],
                    array_filter([
                        'address' => $addr ?: null,
                        'city' => $city ? strtoupper($city) : null,
                        'region' => $region,
                        'default_courier' => $courier,
                        'notes' => $rec['notes'] ?? null,
                    ], fn($v) => $v !== null)
                );
                $updated++;
            }
        });
        fclose($handle);

        return back()->with('success', "Dealer Addresses updated/imported for {$updated} dealer(s)!");
    }
}