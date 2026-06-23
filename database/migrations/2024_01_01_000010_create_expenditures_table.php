<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenditures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_item_id')->constrained('budget_items')->restrictOnDelete();
            $table->foreignId('obligation_id')->nullable()->constrained('obligations')->nullOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('payee');
            $table->string('voucher_no')->nullable();
            $table->date('date_paid');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenditures');
    }
};
