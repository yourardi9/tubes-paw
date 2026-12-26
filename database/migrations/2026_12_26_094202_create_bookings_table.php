
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('applicant_name');
            $table->string('email');
            $table->string('phone', 25);
            $table->string('id_card_number', 30)->nullable();
            $table->string('origin_address')->nullable();
            $table->string('emergency_contact', 50)->nullable();
            $table->date('planned_check_in');
            $table->unsignedSmallInteger('duration_months')->default(1);
            $table->string('ktp_original_filename')->nullable();
            $table->string('ktp_encrypted_filename')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->text('admin_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
