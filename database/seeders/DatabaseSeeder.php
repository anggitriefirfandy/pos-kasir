<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@pos.test', 'password' => Hash::make('password'), 'role' => 'admin']);
        $cashier1 = User::create(['name' => 'Budi Kasir', 'email' => 'budi@pos.test', 'password' => Hash::make('password'), 'role' => 'cashier']);
        $cashier2 = User::create(['name' => 'Siti Kasir', 'email' => 'siti@pos.test', 'password' => Hash::make('password'), 'role' => 'cashier']);

        Setting::set('store_name', 'Toko Berkah Jaya');
        Setting::set('store_address', 'Jl. Merdeka No. 45, Jakarta');
        Setting::set('store_phone', '0812-3456-7890');
        Setting::set('receipt_footer', 'Terima kasih! Barang yang sudah dibeli tidak dapat ditukar.');

        $cats = [
            ['name' => 'Makanan', 'icon' => 'food'],
            ['name' => 'Minuman', 'icon' => 'drink'],
            ['name' => 'Snack', 'icon' => 'snack'],
            ['name' => 'Kebutuhan Rumah', 'icon' => 'home'],
            ['name' => 'Alat Tulis', 'icon' => 'stationery'],
        ];
        $catIds = [];
        foreach ($cats as $c) {
            $catIds[] = Category::create($c)->id;
        }

        $productsData = [
            ['Indomie Goreng', 'MKN-001', 3500, 2800, 0, 200],
            ['Nasi Kotak Ayam', 'MKN-002', 15000, 10000, 0, 50],
            ['Beras 5kg', 'MKN-003', 68000, 60000, 0, 30],
            ['Mie Sedaap Goreng', 'MKN-004', 3200, 2500, 0, 150],
            ['Aqua 600ml', 'MNM-001', 4000, 3000, 1, 100],
            ['Teh Kotak 200ml', 'MNM-002', 3500, 2700, 1, 80],
            ['Kopi ABC Susu', 'MNM-003', 3000, 2200, 1, 120],
            ['Coca-Cola 390ml', 'MNM-004', 6000, 4800, 1, 60],
            ['Chitato Sapi Panggang', 'SNK-001', 11000, 8500, 2, 40],
            ['Oreo Mini', 'SNK-002', 7000, 5500, 2, 70],
            ['Tango Wafer', 'SNK-003', 8000, 6200, 2, 90],
            ['Pocky Choco', 'SNK-004', 12000, 9500, 2, 35],
            ['Sabun Lifebuoy', 'KBR-001', 5500, 4200, 3, 80],
            ['Pasta Gigi Pepsodent', 'KBR-002', 12000, 9500, 3, 45],
            ['Deterjen Rinso 800g', 'KBR-003', 18000, 14500, 3, 25],
            ['Tisu Paseo 250s', 'KBR-004', 14000, 11000, 3, 40],
            ['Pulpen Standard AE7', 'ATS-001', 3500, 2500, 4, 100],
            ['Buku Tulis Sidu 38l', 'ATS-002', 6000, 4500, 4, 60],
            ['Pensil Faber-Castell 2B', 'ATS-003', 4000, 2900, 4, 80],
            ['Penghapus Stabilo', 'ATS-004', 2500, 1800, 4, 90],
        ];

        $products = [];
        foreach ($productsData as [$name, $sku, $price, $cost, $catIdx, $stock]) {
            $products[] = Product::create([
                'name' => $name, 'sku' => $sku, 'price' => $price, 'cost' => $cost,
                'category_id' => $catIds[$catIdx], 'stock' => $stock,
                'unit' => 'pcs', 'is_active' => true,
            ]);
        }

        $users = [$admin, $cashier1, $cashier2];
        $methods = ['cash', 'qris', 'transfer', 'debit'];
        $now = now();

        for ($m = 11; $m >= 0; $m--) {
            $month = $now->copy()->subMonths($m);
            $baseCount = 25 + (int)(20 * sin(($m / 11) * pi())) + rand(0, 15);
            $trxCount = $m === 0 ? rand(5, 15) : $baseCount;

            for ($t = 0; $t < $trxCount; $t++) {
                $day = $m === 0 ? rand(1, min(now()->day, $month->daysInMonth)) : rand(1, $month->daysInMonth);
                $date = $month->copy()->day($day)->setTime(rand(8, 21), rand(0, 59));

                $itemCount = rand(1, 5);
                $subtotal = 0; $totalCost = 0;
                $picked = collect($products)->random(min($itemCount, count($products)));

                $items = [];
                foreach ($picked as $p) {
                    $qty = rand(1, 4);
                    $subtotal += $p->price * $qty;
                    $totalCost += $p->cost * $qty;
                    $items[] = [
                        'product_id' => $p->id, 'product_name' => $p->name,
                        'price' => $p->price, 'cost' => $p->cost,
                        'qty' => $qty, 'subtotal' => $p->price * $qty,
                    ];
                }

                $discount = rand(0, 10) > 8 ? rand(1, 5) * 1000 : 0;
                $total = max(0, $subtotal - $discount);
                $paid = ceil($total / 5000) * 5000 + (rand(0, 3) > 2 ? 10000 : 0);

                $prefix = 'TRX-' . $date->format('Ymd') . '-';
                $seq = Transaction::where('code', 'like', $prefix . '%')->count() + 1;
                $trx = Transaction::create([
                    'code' => $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT),
                    'user_id' => $users[array_rand($users)]->id,
                    'subtotal' => $subtotal, 'discount' => $discount, 'tax' => 0,
                    'total' => $total, 'total_cost' => $totalCost,
                    'profit' => $total - $totalCost,
                    'paid' => $paid, 'change' => $paid - $total,
                    'payment_method' => $methods[array_rand($methods)],
                    'customer_name' => rand(0, 3) > 2 ? fake()->firstName() : null,
                    'status' => 'completed',
                    'created_at' => $date, 'updated_at' => $date,
                ]);

                foreach ($items as $it) {
                    $trx->items()->create(array_merge($it, ['created_at' => $date, 'updated_at' => $date]));
                }
            }
        }
    }
}
