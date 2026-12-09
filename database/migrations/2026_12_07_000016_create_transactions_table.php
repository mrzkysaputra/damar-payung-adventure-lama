<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pemilik modul: Rizky
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_order_id')->nullable()->unique()->constrained()->nullOnDelete(); // online
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();                   // admin input loket
            $table->foreignId('attraction_package_id')->nullable()->constrained()->nullOnDelete();     // rekap per paket
            $table->foreignId('curug_id')->nullable()->constrained()->nullOnDelete();                  // tiket curug di loket
            $table->date('transaction_date');
            $table->unsignedInteger('visitor_count');
            $table->decimal('transaction_value', 12, 2);   // jumlah x harga
            $table->string('type', 20);                    // website | loket
            $table->timestamps();
            $table->index('transaction_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
