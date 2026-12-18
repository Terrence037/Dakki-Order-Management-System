<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\PurchaseOrderItem;

class DakkiExtraItemsSeeder extends Seeder
{
    public function run(): void
    {
        $mk = fn($code, $name, $cat, $brand, $size, $moq, $srp, $ws, $disc=5, $mspx=0, $mjnt=0, $vspx=0, $flash=0) => [
            'code' => $code ?: null,
            'name' => $name,
            'category' => $cat,
            'brand_type' => $brand,
            'size' => $size,
            'moq' => $moq,
            'srp' => $srp,
            'wholesale_price' => $ws,
            'default_discount' => $disc,
            'sf_mindanao_spx' => $mspx,
            'sf_mindanao_jnt' => $mjnt,
            'sf_visayas_spx' => $vspx,
            'sf_visayas_jnt' => $mjnt,
            'sf_flash' => $flash,
        ];

        $extras = [
            // --- KING COLORED SKU CODES (FROM 18-1205) ---
            $mk('1173', 'King Colored - Fuchsia', 'Dakki Essentials', 'house', '20" x 30"', 10, 695, 352, 5, 452, 904, 452, 0),
            $mk('1182', 'King Colored - White', 'Dakki Essentials', 'house', '20" x 30"', 10, 695, 352, 5, 452, 904, 452, 0),
            $mk('25417', 'King Colored - Violet', 'Dakki Essentials', 'house', '20" x 30"', 10, 695, 352, 5, 452, 904, 452, 0),
            $mk('1172', 'King Colored - Navy Blue', 'Dakki Essentials', 'house', '20" x 30"', 10, 695, 352, 5, 452, 904, 452, 0),
            $mk('94156', 'King Colored - Royal Blue', 'Dakki Essentials', 'house', '20" x 30"', 10, 695, 352, 5, 452, 904, 452, 0),
            $mk('1174', 'King Colored - Aqua Blue', 'Dakki Essentials', 'house', '20" x 30"', 10, 695, 352, 5, 452, 904, 452, 0),
            $mk('1622', 'King Colored - Cool Green', 'Dakki Essentials', 'house', '20" x 30"', 10, 695, 352, 5, 452, 904, 452, 0),

            // --- PRICED ITEMS FROM TRANSACTIONS ---
            $mk(null, '16x16 Colored Throw Pillow', 'Throw Pillows & Cushions', 'house', '16" x 16"', 1, 275, 275, 40, 0, 0, 0, 0),
            $mk(null, 'King Panel Pillowcase (Character)', 'Pillowcases & Accessories', 'outside', '20" x 30"', 1, 235, 235, 20, 0, 0, 0, 0),
            $mk(null, '20x30 Pattern Character Pillowcases', 'Pillowcases & Accessories', 'outside', '20" x 30"', 1, 100, 100, 20, 0, 0, 0, 0),

            // --- ADDITIONAL HOUSE BRAND DESIGNS & KIDDIE GENERIC ---
            $mk('97517', 'King Generic Panel 97517', 'Printed & Verses', 'house', '20" x 30"', 10, 750, 327, 5, 452, 904, 452, 0),
            $mk(null, 'Through Christ KG (King Generic Panel)', 'Printed & Verses', 'house', '20" x 30"', 10, 750, 327, 5, 452, 904, 452, 0),
            $mk(null, 'Trust in Him KG (King Generic Panel)', 'Printed & Verses', 'house', '20" x 30"', 10, 750, 327, 5, 452, 904, 452, 0),
            $mk(null, 'FL Unicorn Magic KG (King Generic Panel)', 'Printed & Verses', 'house', '20" x 30"', 10, 750, 327, 5, 452, 904, 452, 0),
            $mk(null, 'Red Dino KG (King Generic Panel)', 'Printed & Verses', 'house', '20" x 30"', 10, 750, 327, 5, 452, 904, 452, 0),
            $mk(null, 'Dad My Hero KG (King Generic Panel)', 'Printed & Verses', 'house', '20" x 30"', 10, 750, 327, 5, 452, 904, 452, 0),
            $mk(null, 'Mom Love KG (King Generic Panel)', 'Printed & Verses', 'house', '20" x 30"', 10, 750, 327, 5, 452, 904, 452, 0),
            $mk(null, 'Safari Animal KG (King Generic Panel)', 'Printed & Verses', 'house', '20" x 30"', 10, 750, 327, 5, 452, 904, 452, 0),
            $mk(null, 'Ocean Animal KG (King Generic Panel)', 'Printed & Verses', 'house', '20" x 30"', 10, 750, 327, 5, 452, 904, 452, 0),
            $mk(null, 'Forest Animal KG (King Generic Panel)', 'Printed & Verses', 'house', '20" x 30"', 10, 750, 327, 5, 452, 904, 452, 0),
            $mk(null, 'Billiard Dog KG (King Generic Panel)', 'Printed & Verses', 'house', '20" x 30"', 10, 750, 327, 5, 452, 904, 452, 0),
            $mk(null, 'Dog Road Trip KG (King Generic Panel)', 'Printed & Verses', 'house', '20" x 30"', 10, 750, 327, 5, 452, 904, 452, 0),
            $mk(null, 'XO Love Bear KG (2-in-1 Couple)', 'Printed & Verses', 'house', '20" x 30"', 4, 1595, 732, 5, 400, 799, 400, 0),
            $mk(null, 'Hubby Wifey KG (2-in-1 Couple)', 'Printed & Verses', 'house', '20" x 30"', 4, 1595, 732, 5, 400, 799, 400, 0),
            $mk(null, 'Sweet-tea / Cute-tea KG (2-in-1 Couple)', 'Printed & Verses', 'house', '20" x 30"', 4, 1595, 732, 5, 400, 799, 400, 0),
            $mk(null, 'King & Queen / Mommy & Daddy KG (2-in-1 Couple)', 'Printed & Verses', 'house', '20" x 30"', 4, 1595, 732, 5, 400, 799, 400, 0),
            $mk(null, '13x18 Kiddie Generic - Kawaii Doggy', 'Printed & Verses', 'house', '13" x 18"', 12, 395, 143, 5, 242, 484, 295, 0),
            $mk(null, '13x18 Kiddie Generic - Pomy Trio Blue', 'Printed & Verses', 'house', '13" x 18"', 12, 395, 143, 5, 242, 484, 295, 0),
            $mk(null, '13x18 Kiddie Generic - Suezy Trio Pink', 'Printed & Verses', 'house', '13" x 18"', 12, 395, 143, 5, 242, 484, 295, 0),

            // --- OTHER OUTSIDE / LICENSED CHARACTERS FOUND IN TRANSACTIONS ---
            $mk('95587', 'Hello Kitty Panel 95587 KG', 'Hello Kitty', 'outside', '20" x 30"', 10, 875, 359, 5, 452, 904, 452, 0),
            $mk(null, 'KT Pale Blue KG (King Panel)', 'Hello Kitty', 'outside', '20" x 30"', 10, 875, 359, 5, 452, 904, 452, 0),
            $mk(null, 'KT Pink Dots KG (King Panel)', 'Hello Kitty', 'outside', '20" x 30"', 10, 875, 359, 5, 452, 904, 452, 0),
            $mk('94965', 'SpongeBob Panel 94965 KG', 'SpongeBob', 'outside', '20" x 30"', 10, 875, 359, 5, 452, 904, 452, 0),
            $mk('94971', 'Character Body Pillow Panel 94971 BP', 'Other Licensed Brands', 'outside', '16" x 40"', 6, 1125, 474, 5, 373, 746, 373, 0),
            $mk('98117', 'Kiddie Character 98117 KD', 'Other Licensed Brands', 'outside', '13" x 18"', 12, 455, 179, 5, 242, 484, 295, 0),
            $mk('98115', 'Kiddie Character 98115 KD', 'Other Licensed Brands', 'outside', '13" x 18"', 12, 455, 179, 5, 242, 484, 295, 0),
            $mk('98116', 'Kiddie Character 98116 KD', 'Other Licensed Brands', 'outside', '13" x 18"', 12, 455, 179, 5, 242, 484, 295, 0),
            $mk(null, 'Mickey & Minnie 2-in-1 Couple KG', 'Other Licensed Brands', 'outside', '20" x 30"', 4, 1595, 732, 5, 400, 799, 400, 0),
            $mk(null, 'PBM Double Frozen (Character Pattern)', 'Other Licensed Brands', 'outside', '54" x 75"', 2, 3185, 1377, 5, 688, 1376, 688, 516),
            $mk(null, 'Woodland Moments BP (Body Panel)', 'Other Licensed Brands', 'outside', '16" x 40"', 6, 1125, 474, 5, 373, 746, 373, 0),
            $mk(null, 'Honey Drip (Pooh) KG (King Panel)', 'Other Licensed Brands', 'outside', '20" x 30"', 10, 875, 359, 5, 452, 904, 452, 0),
            $mk(null, 'Frozen Family KG (King Panel)', 'Other Licensed Brands', 'outside', '20" x 30"', 10, 875, 359, 5, 452, 904, 452, 0),
            $mk(null, 'Spidey Icon KG (King Panel)', 'Other Licensed Brands', 'outside', '20" x 30"', 10, 875, 359, 5, 452, 904, 452, 0),
            $mk(null, 'Stitch & Angel KG (King Panel)', 'Other Licensed Brands', 'outside', '20" x 30"', 10, 875, 359, 5, 452, 904, 452, 0),
            $mk(null, 'Frozen Unique RG (2-in-1 Reg)', 'Other Licensed Brands', 'outside', '18" x 28"', 6, 1295, 523, 5, 557, 1114, 557, 0),
            $mk(null, 'Frozen Crystal RG (2-in-1 Reg)', 'Other Licensed Brands', 'outside', '18" x 28"', 6, 1295, 523, 5, 557, 1114, 557, 0),
            $mk(null, 'Spiderman RG (2-in-1 Reg)', 'Other Licensed Brands', 'outside', '18" x 28"', 6, 1295, 523, 5, 557, 1114, 557, 0),
            $mk(null, 'Line & Solid Mickey RG (2-in-1 Reg)', 'Other Licensed Brands', 'outside', '18" x 28"', 6, 1295, 523, 5, 557, 1114, 557, 0),
            $mk(null, 'Mickey Iconics OG / Purple KG (Pattern)', 'Other Licensed Brands', 'outside', '20" x 30"', 10, 820, 320, 5, 452, 904, 452, 0),
            $mk(null, 'Line & Solid McQueen KG (Pattern)', 'Other Licensed Brands', 'outside', '20" x 30"', 10, 820, 320, 5, 452, 904, 452, 0),
            $mk(null, 'Sofia Bouquet KG (Pattern)', 'Other Licensed Brands', 'outside', '20" x 30"', 10, 820, 320, 5, 452, 904, 452, 0),
            $mk(null, 'Stitch Cosmic KG (Pattern)', 'Other Licensed Brands', 'outside', '20" x 30"', 10, 820, 320, 5, 452, 904, 452, 0),
            $mk(null, 'Pooh Rainbow KG (Pattern)', 'Other Licensed Brands', 'outside', '20" x 30"', 10, 820, 320, 5, 452, 904, 452, 0),
            $mk(null, 'Frozen Magic BP (Body Pattern)', 'Other Licensed Brands', 'outside', '16" x 40"', 6, 1065, 406, 5, 320, 641, 320, 0),
            $mk(null, 'Cars Line & Solid BP (Body Pattern)', 'Other Licensed Brands', 'outside', '16" x 40"', 6, 1065, 406, 5, 320, 641, 320, 0),
            $mk(null, 'Stitch Cosmic BP (Body Pattern)', 'Other Licensed Brands', 'outside', '16" x 40"', 6, 1065, 406, 5, 320, 641, 320, 0),
            $mk(null, 'Paw Patrol Kiddie (Rescue/Rule/One Team)', 'Other Licensed Brands', 'outside', '13" x 18"', 12, 455, 179, 5, 242, 484, 295, 0),
            $mk(null, 'TMNT Ninja Kiddie (Tough/Cowabunga/Fun)', 'Other Licensed Brands', 'outside', '13" x 18"', 12, 455, 179, 5, 242, 484, 295, 0),
            $mk(null, 'Disney / Pixar Kiddie (Cars/Spidey/Minnie/Pooh/Stitch)', 'Other Licensed Brands', 'outside', '13" x 18"', 12, 455, 179, 5, 242, 484, 295, 0),

            // --- ANCILLARY ITEMS FROM TRANSACTIONS (SET PRICE IN INVENTORY WHEN CONFIRMED) ---
            $mk(null, '20x30 Zoffty (Uncoded)', 'Uncoded / Other', 'house', '20" x 30"', 1, 0, 0, 5),
            $mk(null, 'Backrest (Uncoded)', 'Uncoded / Other', 'house', 'Standard', 1, 0, 0, 5),
            $mk(null, 'Chairpad (Uncoded)', 'Uncoded / Other', 'house', 'Standard', 1, 0, 0, 5),
            $mk(null, 'Bolster Pillowcase (Uncoded)', 'Pillowcases & Accessories', 'house', '8" x 40"', 1, 0, 0, 5),
            $mk(null, 'Pillowcase 18x26 (Uncoded)', 'Pillowcases & Accessories', 'house', '18" x 26"', 1, 0, 0, 5),
            $mk(null, 'Daflex (Blue / Pink)', 'Uncoded / Other', 'house', 'Standard', 1, 0, 0, 5),
            $mk(null, 'Assorted Neck Roll (Uncoded)', 'Uncoded / Other', 'house', 'Standard', 1, 0, 0, 5),
            $mk(null, 'Headrest Character (Mickey / Minnie)', 'Other Licensed Brands', 'outside', 'Standard', 1, 0, 0, 5),
        ];

        foreach ($extras as $item) {
            $exists = $item['code']
                ? Product::where('code', $item['code'])->exists()
                : Product::where('name', $item['name'])->exists();

            if (!$exists) {
                Product::create($item);
            }
        }

        // Link any order line items with matching codes to their product_id for tracking
        foreach (PurchaseOrderItem::whereNull('product_id')->whereNotNull('code_snapshot')->get() as $line) {
            $prod = Product::where('code', $line->code_snapshot)->first();
            if ($prod) {
                $line->update(['product_id' => $prod->id]);
            }
        }
    }
}