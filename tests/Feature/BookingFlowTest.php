<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => 'base64:'.base64_encode(str_repeat('t', 32)),
            'database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        $this->withoutVite();
        foreach (['0001_01_01_000000_create_users_table', '2026_12_26_065902_create_announcements_table',
            '2026_12_26_085819_create_rooms_table', '2026_12_26_085820_create_tenants_table',
            '2026_12_26_094202_create_bookings_table', '2026_12_26_100000_create_payments_table'] as $migration) {
            (require database_path('migrations/'.$migration.'.php'))->up();
        }
        Storage::fake('local');
    }

    public function test_booking_approval_and_checkout_keep_document_and_history(): void
    {
        $room = Room::create(['room_number' => 'A1', 'name' => 'A1', 'type' => 'Standard', 'price' => 900000, 'status' => 'tersedia']);
        $this->get(route('public.home'))->assertOk()->assertSee('Standard');
        $this->get(route('public.rooms.show', $room))->assertOk();
        $this->post(route('public.booking.store'), [
            'room_id' => $room->id, 'applicant_name' => 'Ayu', 'email' => 'ayu@example.test',
            'phone' => '0812345', 'planned_check_in' => today()->toDateString(), 'duration_months' => 2,
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 10, 'application/pdf'),
        ])->assertRedirect();
        $booking = Booking::firstOrFail();
        Storage::disk('local')->assertExists('ktp_files/'.$booking->ktp_encrypted_filename);
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'role' => 'admin', 'password' => 'password']);
        $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk();
        $this->post(route('admin.bookings.approve', $booking))->assertSessionHasNoErrors();
        $this->assertSame('disetujui', $booking->fresh()->status);
        $this->assertSame('terisi', $room->fresh()->status);
        $tenant = Tenant::firstOrFail();
        $this->assertDatabaseHas('payments', ['tenant_id' => $tenant->id, 'room_id' => $room->id]);
        $this->get(route('admin.tenants.index'))->assertOk();
        $this->get(route('admin.tenants.show', $tenant))->assertOk();
        $this->get(route('admin.bookings.downloadKtp', $booking))->assertDownload();
        $this->get(route('admin.tenants.downloadKtp', $tenant))->assertDownload();
        $this->post(route('admin.tenants.checkout', $tenant))->assertSessionHasNoErrors();
        $this->assertSame('keluar', $tenant->fresh()->status);
        $this->assertSame('tersedia', $room->fresh()->status);
        $this->post(route('admin.bookings.approve', $booking))->assertSessionHasErrors('booking');
    }

    public function test_rejection_does_not_occupy_room(): void
    {
        $room = Room::create(['room_number' => 'B1', 'name' => 'B1', 'type' => 'Standard', 'price' => 900000]);
        $booking = Booking::create(['booking_code' => 'BK-TEST', 'room_id' => $room->id, 'applicant_name' => 'Budi',
            'email' => 'budi@example.test', 'phone' => '0812345', 'planned_check_in' => today(), 'duration_months' => 1, 'status' => 'menunggu']);
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'role' => 'admin', 'password' => 'password']);
        $this->actingAs($admin)->post(route('admin.bookings.reject', $booking), ['admin_notes' => 'Ditolak'])->assertSessionHasNoErrors();
        $this->assertSame('ditolak', $booking->fresh()->status);
        $this->assertSame('tersedia', $room->fresh()->status);
        $this->assertDatabaseCount('tenants', 0);
    }

    public function test_tenant_move_and_document_replacement_preserve_booking_document(): void
    {
        $first = Room::create(['room_number' => 'A1', 'name' => 'A1', 'type' => 'Standard', 'price' => 900000]);
        $second = Room::create(['room_number' => 'A2', 'name' => 'A2', 'type' => 'Standard', 'price' => 900000, 'status' => 'tersedia']);
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'role' => 'admin', 'password' => 'password']);
        $this->actingAs($admin)->post(route('public.booking.store'), [
            'room_id' => $first->id, 'applicant_name' => 'Ayu', 'email' => 'ayu@example.test', 'phone' => '0812345',
            'planned_check_in' => today()->toDateString(), 'duration_months' => 1,
            'ktp' => UploadedFile::fake()->create('old.pdf', 10, 'application/pdf'),
        ])->assertSessionHasNoErrors();
        $booking = Booking::firstOrFail();
        $this->post(route('admin.bookings.approve', $booking))->assertSessionHasNoErrors();
        $tenant = Tenant::firstOrFail();
        $this->get(route('admin.tenants.edit', $tenant))->assertOk();
        $this->put(route('admin.tenants.update', $tenant), [
            'room_id' => $second->id, 'name' => 'Ayu', 'email' => 'ayu@example.test', 'phone' => '0812345',
            'check_in_date' => today()->toDateString(), 'status' => 'aktif',
            'ktp' => UploadedFile::fake()->create('new.pdf', 10, 'application/pdf'),
        ])->assertSessionHasNoErrors();
        $this->assertSame('tersedia', $first->fresh()->status);
        $this->assertSame('terisi', $second->fresh()->status);
        Storage::disk('local')->assertExists('ktp_files/'.$booking->ktp_encrypted_filename);
        Storage::disk('local')->assertExists('ktp_files/'.$tenant->fresh()->ktp_encrypted_filename);
        $this->get(route('admin.tenants.downloadKtp', $tenant))->assertDownload();
    }
}
