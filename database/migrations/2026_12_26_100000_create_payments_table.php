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
         Schema::create('payments', function (Blueprint $table) {
             $table->id();
             $table->string('invoice_number', 35)->unique();
             $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
             $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
             $table->string('billing_month', 7);
             $table->unsignedBigInteger('amount');
             $table->date('due_date');
             $table->date('payment_date')->nullable();
             $table->string('payment_method', 50)->nullable();
             $table->string('proof_image')->nullable();
             $table->enum('status', ['belum_bayar', 'menunggu_verifikasi', 'lunas', 'ditolak'])->default('belum_bayar');
             $table->text('notes')->nullable();
             $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
             $table->timestamp('verified_at')->nullable();
             $table->timestamps();
             $table->unique(['tenant_id', 'billing_month']);
         });
    }
    /**
      * Reverse the migrations.
      */
    public function down(): void
    {
         Schema::dropIfExists('payments');
    }
};
