<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profit_snapshots', function (Blueprint $table) {
            $table->id();
            $table->string('month'); // Format: YYYY-MM
            $table->decimal('sales_total', 12, 2)->default(0);
            $table->decimal('cogs_total', 12, 2)->default(0); // Cost of Goods Sold
            $table->decimal('payroll_total', 12, 2)->default(0);
            $table->decimal('expenses_total', 12, 2)->default(0);
            $table->decimal('net_profit', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profit_snapshots');
    }
};