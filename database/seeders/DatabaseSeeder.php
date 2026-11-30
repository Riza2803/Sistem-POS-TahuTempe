<?php

namespace Database\Seeders;

use App\Models\Capital;
use App\Models\Category;
use App\Models\Customer;
use App\Models\DebtPayment;
use App\Models\Expense;
use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\RawMaterialOrder;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Owner & Cashier User
        $owner = User::updateOrCreate(
            ['email' => 'mang_odoy@tahutempe.id'],
            [
                'name' => 'Mang Odoy',
                'username' => 'admin',
                'phone' => '0812-9876-5432',
                'password' => Hash::make('2803'),
                'pin' => '123456',
                'role' => 'owner',
            ]
        );

        $cashier = User::updateOrCreate(
            ['email' => 'kasir@tahutempe.id'],
            [
                'name' => 'Asep (Kasir Pabrik)',
                'username' => 'kasir',
                'phone' => '0813-1122-3344',
                'password' => Hash::make('kasir123'),
                'pin' => '112233',
                'role' => 'cashier',
            ]
        );

        // 2. Categories
        $catTahu = Category::create(['name' => 'Tahu', 'slug' => 'tahu']);
        $catTempe = Category::create(['name' => 'Tempe', 'slug' => 'tempe']);

        // 3. Products (Hanya 3 produk sesuai operasional pabrik: Tahu Goreng, Tempe Plastik, Tempe Daun Pisang)
        $p1 = Product::create([
            'category_id' => $catTahu->id,
            'code' => 'TH-01',
            'name' => 'Tahu Goreng',
            'image_path' => null,
            'unit' => 'bungkus',
            'price' => 7000,
            'cost_price' => 3200,
            'stock' => 180,
            'daily_production' => 600,
            'tag_name' => 'Tahu',
            'tag_color' => 'neutral',
            'is_active' => true,
        ]);

        $p2 = Product::create([
            'category_id' => $catTempe->id,
            'code' => 'TP-01',
            'name' => 'Tempe Plastik',
            'image_path' => null,
            'unit' => 'papan',
            'price' => 6000,
            'cost_price' => 2800,
            'stock' => 150,
            'daily_production' => 450,
            'tag_name' => 'Tempe',
            'tag_color' => 'neutral',
            'is_active' => true,
        ]);

        $p3 = Product::create([
            'category_id' => $catTempe->id,
            'code' => 'TP-02',
            'name' => 'Tempe Daun Pisang',
            'image_path' => null,
            'unit' => 'bungkus',
            'price' => 8000,
            'cost_price' => 3800,
            'stock' => 120,
            'daily_production' => 350,
            'tag_name' => 'Tempe',
            'tag_color' => 'neutral',
            'is_active' => true,
        ]);

        // 4. Customers / Warung Langganan Pasar
        $c1 = Customer::create([
            'name' => 'Warung Sayur Bu Siti',
            'market_name' => 'Pasar Senen Blok B No. 12',
            'phone' => '0813-2211-9988',
            'credit_limit' => 3000000,
            'current_debt' => 850000,
            'is_active' => true,
        ]);

        $c2 = Customer::create([
            'name' => 'Depot Nasi Bu Joko',
            'market_name' => 'Jl. Mawar Raya No. 45',
            'phone' => '0812-4455-6677',
            'credit_limit' => 4000000,
            'current_debt' => 1200000,
            'is_active' => true,
        ]);

        $c3 = Customer::create([
            'name' => 'Warteg Mang Ujang',
            'market_name' => 'Ruko Depan Stasiun Timur',
            'phone' => '0857-1122-3344',
            'credit_limit' => 2500000,
            'current_debt' => 640000,
            'is_active' => true,
        ]);

        $c4 = Customer::create([
            'name' => 'Toko Sayur Barokah Pak Haji',
            'market_name' => 'Pasar Induk Los 4',
            'phone' => '0812-9988-7711',
            'credit_limit' => 5000000,
            'current_debt' => 0, // Lunas
            'is_active' => true,
        ]);

        $c5 = Customer::create([
            'name' => 'Rumah Makan Padang Salero',
            'market_name' => 'Jl. Raya Pasar Minggu No. 8',
            'phone' => '0819-3344-5566',
            'credit_limit' => 5000000,
            'current_debt' => 1500000,
            'is_active' => true,
        ]);

        $c6 = Customer::create([
            'name' => 'Warung Makan Bu Endang',
            'market_name' => 'Pasar Rumput Los 2',
            'phone' => '0878-1199-2233',
            'credit_limit' => 2000000,
            'current_debt' => 450000,
            'is_active' => true,
        ]);

        $today = Carbon::today();

        // 5. Unpaid Transactions for Piutang Tracking
        // Transaction Bu Siti: Jatuh tempo hari ini
        $txSiti = Transaction::create([
            'invoice_no' => 'MO-' . $today->copy()->subDays(7)->format('Ymd') . '-012',
            'customer_id' => $c1->id,
            'customer_name' => $c1->name,
            'user_id' => $owner->id,
            'subtotal' => 850000,
            'discount' => 0,
            'grand_total' => 850000,
            'payment_type' => 'piutang',
            'payment_status' => 'unpaid',
            'amount_paid' => 0,
            'balance_due' => 850000,
            'change_amount' => 0,
            'due_date' => $today->format('Y-m-d'), // Jatuh tempo hari ini!
            'notes' => 'Bon rutin mingguan pengiriman tahu kuning & tempe',
            'created_at' => $today->copy()->subDays(7),
        ]);

        TransactionItem::create([
            'transaction_id' => $txSiti->id,
            'product_id' => $p1->id,
            'product_name' => $p1->name,
            'unit_price' => 7000,
            'cost_price' => 3200,
            'quantity' => 70,
            'subtotal' => 490000,
        ]);

        TransactionItem::create([
            'transaction_id' => $txSiti->id,
            'product_id' => $p2->id,
            'product_name' => $p2->name,
            'unit_price' => 8000,
            'cost_price' => 3800,
            'quantity' => 45,
            'subtotal' => 360000,
        ]);

        // Transaction Bu Joko: Jatuh tempo besok
        $txJoko = Transaction::create([
            'invoice_no' => 'MO-' . $today->copy()->subDays(6)->format('Ymd') . '-019',
            'customer_id' => $c2->id,
            'customer_name' => $c2->name,
            'user_id' => $owner->id,
            'subtotal' => 1200000,
            'discount' => 0,
            'grand_total' => 1200000,
            'payment_type' => 'piutang',
            'payment_status' => 'unpaid',
            'amount_paid' => 0,
            'balance_due' => 1200000,
            'change_amount' => 0,
            'due_date' => $today->copy()->addDay()->format('Y-m-d'), // Jatuh tempo besok!
            'notes' => 'Pasokan catering & depot nasi',
            'created_at' => $today->copy()->subDays(6),
        ]);

        TransactionItem::create([
            'transaction_id' => $txJoko->id,
            'product_id' => $p1->id,
            'product_name' => $p1->name,
            'unit_price' => 7000,
            'cost_price' => 3200,
            'quantity' => 100,
            'subtotal' => 700000,
        ]);

        TransactionItem::create([
            'transaction_id' => $txJoko->id,
            'product_id' => $p3->id,
            'product_name' => $p3->name,
            'unit_price' => 5000,
            'cost_price' => 2400,
            'quantity' => 100,
            'subtotal' => 500000,
        ]);

        // Transaction Mang Ujang: Jatuh tempo 3 hari lagi
        $txUjang = Transaction::create([
            'invoice_no' => 'MO-' . $today->copy()->subDays(4)->format('Ymd') . '-027',
            'customer_id' => $c3->id,
            'customer_name' => $c3->name,
            'user_id' => $owner->id,
            'subtotal' => 640000,
            'discount' => 0,
            'grand_total' => 640000,
            'payment_type' => 'piutang',
            'payment_status' => 'unpaid',
            'amount_paid' => 0,
            'balance_due' => 640000,
            'change_amount' => 0,
            'due_date' => $today->copy()->addDays(3)->format('Y-m-d'), // Sisa 3 hari
            'notes' => 'Warteg stasiun stok tempe mendoan & tahu goreng',
            'created_at' => $today->copy()->subDays(4),
        ]);

        TransactionItem::create([
            'transaction_id' => $txUjang->id,
            'product_id' => $p2->id,
            'product_name' => $p2->name,
            'unit_price' => 8000,
            'cost_price' => 3800,
            'quantity' => 50,
            'subtotal' => 400000,
        ]);

        TransactionItem::create([
            'transaction_id' => $txUjang->id,
            'product_id' => $p3->id,
            'product_name' => $p3->name,
            'unit_price' => $p3->price,
            'cost_price' => $p3->cost_price,
            'quantity' => 30,
            'subtotal' => 240000,
        ]);

        // Transaction Pak Haji: Sudah Lunas
        $txHaji = Transaction::create([
            'invoice_no' => 'MO-' . $today->copy()->subDays(8)->format('Ymd') . '-005',
            'customer_id' => $c4->id,
            'customer_name' => $c4->name,
            'user_id' => $owner->id,
            'subtotal' => 1400000,
            'discount' => 50000,
            'grand_total' => 1350000,
            'payment_type' => 'cash',
            'payment_status' => 'paid',
            'amount_paid' => 1350000,
            'balance_due' => 0,
            'change_amount' => 0,
            'due_date' => null,
            'notes' => 'Lunas via transfer BCA',
            'created_at' => $today->copy()->subDays(8),
        ]);

        DebtPayment::create([
            'customer_id' => $c4->id,
            'transaction_id' => $txHaji->id,
            'receipt_no' => 'KW-' . $today->copy()->subDays(8)->format('Ymd') . '-001',
            'amount_paid' => 1350000,
            'payment_method' => 'transfer',
            'payment_date' => $today->copy()->subDays(8),
            'received_by' => 'Mang Odoy',
            'notes' => 'Pelunasan transfer BCA',
        ]);

        // 6. Realistic Past Sales History for Cashflow Trends (Sen, Sel, Rab, Kam)
        $historyData = [
            ['day' => 3, 'in' => 4200000, 'out' => 1900000], // Sen
            ['day' => 2, 'in' => 4600000, 'out' => 2050000], // Sel
            ['day' => 1, 'in' => 4100000, 'out' => 1800000], // Rab
        ];

        foreach ($historyData as $idx => $hist) {
            $date = $today->copy()->subDays($hist['day']);
            
            // Sales transactions
            $txPast = Transaction::create([
                'invoice_no' => 'MO-' . $date->format('Ymd') . '-00' . ($idx + 1),
                'customer_id' => null,
                'customer_name' => 'Penjualan Pasar Pagi & Grosir',
                'user_id' => $owner->id,
                'subtotal' => $hist['in'],
                'discount' => 0,
                'grand_total' => $hist['in'],
                'payment_type' => 'cash',
                'payment_status' => 'paid',
                'amount_paid' => $hist['in'],
                'balance_due' => 0,
                'change_amount' => 0,
                'notes' => 'Setoran pasar pagi',
                'created_at' => $date,
            ]);

            // Expenses
            Expense::create([
                'category' => 'Bahan Baku Kedelai',
                'title' => 'Kedelai Impor 3 Karung + Ragi Tempe',
                'amount' => $hist['out'],
                'expense_date' => $date->format('Y-m-d'),
                'supplier' => 'Toko Sumber Pangan',
                'notes' => 'Pembelian bahan kedelai',
                'created_at' => $date,
            ]);
        }

        // Today's Sales: Rp 4.850.000
        $todayTx = Transaction::create([
            'invoice_no' => 'MO-' . $today->format('Ymd') . '-001',
            'customer_id' => null,
            'customer_name' => 'Penjualan Pasar Pagi',
            'user_id' => $owner->id,
            'subtotal' => 4850000,
            'discount' => 0,
            'grand_total' => 4850000,
            'payment_type' => 'cash',
            'payment_status' => 'paid',
            'amount_paid' => 4850000,
            'balance_due' => 0,
            'change_amount' => 0,
            'notes' => 'Setoran kasir pagi hari',
            'created_at' => $today->copy()->setTime(8, 30),
        ]);

        TransactionItem::create([
            'transaction_id' => $todayTx->id,
            'product_id' => $p1->id,
            'product_name' => $p1->name,
            'unit_price' => 7000,
            'cost_price' => 3200,
            'quantity' => 320,
            'subtotal' => 2240000,
        ]);

        TransactionItem::create([
            'transaction_id' => $todayTx->id,
            'product_id' => $p2->id,
            'product_name' => $p2->name,
            'unit_price' => 8000,
            'cost_price' => 3800,
            'quantity' => 210,
            'subtotal' => 1680000,
        ]);

        TransactionItem::create([
            'transaction_id' => $todayTx->id,
            'product_id' => $p3->id,
            'product_name' => $p3->name,
            'unit_price' => 5000,
            'cost_price' => 2400,
            'quantity' => 186,
            'subtotal' => 930000,
        ]);

        // Today's Expense: Rp 2.150.000
        Expense::create([
            'user_id' => $owner->id,
            'category' => 'Bahan Baku Kedelai',
            'title' => 'Kedelai 3 Karung + Ragi + Kunyit',
            'amount' => 2150000,
            'expense_date' => $today->format('Y-m-d'),
            'supplier' => 'Agen Kedelai Berkah',
            'notes' => 'Pasokan bahan baku kedelai segar',
            'created_at' => $today->copy()->setTime(7, 0),
        ]);

        // 7. Modal Usaha (M.Modal)
        Capital::create([
            'user_id' => $owner->id,
            'capital_date' => $today->copy()->startOfMonth()->format('Y-m-d'),
            'amount' => 25000000,
            'type' => 'setoran',
            'description' => 'Modal awal operasional bulan berjalan (kedelai, kayu, kas)',
        ]);

        Capital::create([
            'user_id' => $owner->id,
            'capital_date' => $today->copy()->subDays(5)->format('Y-m-d'),
            'amount' => 5000000,
            'type' => 'setoran',
            'description' => 'Tambahan modal stok kedelai impor',
        ]);

        // 8. Suppliers (M.Supplier - sesuai proses bisnis: Supplier Kacang Kedelai & Supplier Kayu)
        $supKedelai = Supplier::create([
            'name' => 'Agen Kedelai Berkah Jaya',
            'phone' => '0812-3300-4411',
            'address' => 'Gudang Pangan Blok C No. 4, Pasar Induk',
            'material_type' => 'Kacang Kedelai',
            'is_active' => true,
        ]);

        $supKayu = Supplier::create([
            'name' => 'Supplier Kayu Bakar Pak Herman',
            'phone' => '0813-7788-9900',
            'address' => 'Jl. Raya Cikalong KM 7',
            'material_type' => 'Kayu Bakar',
            'is_active' => true,
        ]);

        $supBumbu = Supplier::create([
            'name' => 'Toko Ragi & Daun Pisang Makmur',
            'phone' => '0856-2211-8877',
            'address' => 'Pasar Baru Los Bumbu No. 9',
            'material_type' => 'Ragi, Kunyit & Daun Pisang',
            'is_active' => true,
        ]);

        // 9. Raw Materials (Database-backed, menggantikan hardcoded array)
        $rmKedelai = RawMaterial::create([
            'name' => 'Kacang Kedelai Impor (Karung 50kg)',
            'category' => 'Kacang Kedelai',
            'unit' => 'karung',
            'stock' => 4,
            'min_stock' => 5,
            'unit_price' => 620000,
            'default_supplier_id' => $supKedelai->id,
        ]);

        $rmKayu = RawMaterial::create([
            'name' => 'Kayu Bakar Kering Produksi',
            'category' => 'Kayu Bakar',
            'unit' => 'kubik',
            'stock' => 3,
            'min_stock' => 4,
            'unit_price' => 350000,
            'default_supplier_id' => $supKayu->id,
        ]);

        $rmRagi = RawMaterial::create([
            'name' => 'Ragi Tempe Tradisional Raprima',
            'category' => 'Ragi & Bumbu',
            'unit' => 'pack (500g)',
            'stock' => 28,
            'min_stock' => 10,
            'unit_price' => 35000,
            'default_supplier_id' => $supBumbu->id,
        ]);

        RawMaterial::create([
            'name' => 'Kunyit Biang Segar',
            'category' => 'Ragi & Bumbu',
            'unit' => 'kg',
            'stock' => 18,
            'min_stock' => 8,
            'unit_price' => 22000,
            'default_supplier_id' => $supBumbu->id,
        ]);

        RawMaterial::create([
            'name' => 'Daun Pisang Batu Segar',
            'category' => 'Kemasan',
            'unit' => 'ikat besar',
            'stock' => 6,
            'min_stock' => 5,
            'unit_price' => 45000,
            'default_supplier_id' => $supBumbu->id,
        ]);

        // 10. Pesanan Bahan Baku (M.PesananBahanBaku)
        RawMaterialOrder::create([
            'order_no' => 'PO-' . $today->format('Ymd') . '-001',
            'order_date' => $today->format('Y-m-d'),
            'supplier_id' => $supKedelai->id,
            'raw_material_id' => $rmKedelai->id,
            'material_name' => $rmKedelai->name,
            'quantity' => 10,
            'unit' => 'karung',
            'estimated_cost' => 6200000,
            'status' => 'dipesan',
            'user_id' => $owner->id,
            'notes' => 'Stok kedelai di bawah batas minimum, pesan untuk produksi minggu ini',
        ]);

        RawMaterialOrder::create([
            'order_no' => 'PO-' . $today->copy()->subDay()->format('Ymd') . '-002',
            'order_date' => $today->copy()->subDay()->format('Y-m-d'),
            'supplier_id' => $supKayu->id,
            'raw_material_id' => $rmKayu->id,
            'material_name' => $rmKayu->name,
            'quantity' => 5,
            'unit' => 'kubik',
            'estimated_cost' => 1750000,
            'status' => 'dikirim',
            'user_id' => $owner->id,
            'notes' => 'Pengiriman kayu bakar dari Cikalong',
        ]);

        RawMaterialOrder::create([
            'order_no' => 'PO-' . $today->copy()->subDays(4)->format('Ymd') . '-003',
            'order_date' => $today->copy()->subDays(4)->format('Y-m-d'),
            'supplier_id' => $supBumbu->id,
            'raw_material_id' => $rmRagi->id,
            'material_name' => $rmRagi->name,
            'quantity' => 20,
            'unit' => 'pack (500g)',
            'estimated_cost' => 700000,
            'status' => 'diterima',
            'received_at' => $today->copy()->subDays(3),
            'user_id' => $owner->id,
            'notes' => 'Sudah diterima dan masuk gudang',
        ]);
    }
}
