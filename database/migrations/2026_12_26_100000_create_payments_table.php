<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->foreignId('room_id')->constrained()->restrictOnDelete();
            $table->string('invoice_number')->unique();
            $table->string('billing_month', 7);
            $table->decimal('amount', 12, 2);
            $table->date('due_date');
            $table->string('status')->default('belum_bayar');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['tenant_id', 'billing_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
