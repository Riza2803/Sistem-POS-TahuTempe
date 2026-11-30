<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add columns to users table
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'pin')) {
                $table->string('pin', 10)->nullable()->after('password');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('owner')->after('pin');
            }
        });

        // Customers / Warung Langganan
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('market_name')->nullable();
            $table->string('phone')->nullable();
            $table->decimal('credit_limit', 15, 2)->default(5000000);
            $table->decimal('current_debt', 15, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Product Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // Products
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('unit')->default('bungkus'); // bungkus, papan, potong, ikat
            $table->decimal('price', 15, 2);
            $table->decimal('cost_price', 15, 2)->default(0);
            $table->integer('stock')->default(0);
            $table->integer('daily_production')->default(0);
            $table->string('tag_name')->nullable(); // Tahu Kuning, Tempe Daun, Tahu Putih
            $table->string('tag_color')->default('golden'); // golden, green, ivory
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Transactions
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('customer_name')->default('Pembeli Umum / Langsung');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2);
            $table->string('payment_type', 30)->default('cash'); // cash, piutang, qris, transfer
            $table->string('payment_status', 30)->default('paid'); // paid, partial, unpaid
            $table->decimal('amount_paid', 15, 2)->default(0);
            $table->decimal('balance_due', 15, 2)->default(0);
            $table->decimal('change_amount', 15, 2)->default(0);
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Transaction Items
        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_name');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('cost_price', 15, 2)->default(0);
            $table->integer('quantity');
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });

        // Debt Payments (Pelunasan / Cicilan Bon Piutang)
        Schema::create('debt_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $table->string('receipt_no')->unique();
            $table->decimal('amount_paid', 15, 2);
            $table->string('payment_method', 30)->default('cash');
            $table->date('payment_date');
            $table->string('received_by')->default('Mang Odoy');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Expenses / Pengeluaran Bahan Baku & Operasional
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('category'); // Kedelai, Ragi, Kayu Bakar, dsb.
            $table->string('title');
            $table->decimal('amount', 15, 2);
            $table->date('expense_date');
            $table->string('supplier')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('debt_payments');
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('customers');
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'pin', 'role']);
        });
    }
};
