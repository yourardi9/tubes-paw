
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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 25);
            $table->string('id_card_number', 30)->nullable();
            $table->string('origin_address')->nullable();
            $table->string('emergency_contact', 50)->nullable();
            $table->string('ktp_original_filename')->nullable();
            $table->string('ktp_encrypted_filename')->nullable();
            $table->date('check_in_date');
            $table->date('check_out_date')->nullable();
            $table->enum('status', ['aktif', 'keluar'])->default('aktif');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['room_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
