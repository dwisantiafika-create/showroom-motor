<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('motorcycle_id')->constrained('motorcycles')->onDelete('cascade');
            $table->foreignId('inquiry_id')->nullable()->constrained('inquiries')->onDelete('set null');
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->string('payment_method'); // 'cash', 'credit', 'transfer'
            $table->integer('selling_price');
            $table->integer('down_payment')->default(0);
            $table->integer('installment_months')->default(0); // 0 = tunai
            $table->string('status')->default('pending'); // 'pending', 'processing', 'completed', 'cancelled'
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
