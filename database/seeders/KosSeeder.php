<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class KosSeeder extends Seeder
{
    /**
     * Seed realistic kos data for rooms, tenants, history, payments, bookings, complaints, and announcements.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $reguler = RoomType::create([
            'name' => 'Reguler Kipas',
            'slug' => 'reguler-kipas',
            'base_price' => 950000,
            'facilities' => ['Kasur Springbed', 'Lemari Pakaian', 'Meja Belajar', 'Kipas Angin', 'Wi-Fi 100 Mbps', 'Kamar Mandi Luar'],
            'description' => 'Kamar nyaman dan ekonomis cocok untuk mahasiswa atau pekerja dengan pencahayaan alami dan sirkulasi udara baik.',
        ]);

        $deluxe = RoomType::create([
            'name' => 'Deluxe AC',
            'slug' => 'deluxe-ac',
            'base_price' => 1450000,
            'facilities' => ['AC 1/2 PK', 'Kamar Mandi Dalam', 'Kasur Queen', 'Lemari 2 Pintu', 'Meja & Kursi Kerja', 'Wi-Fi 100 Mbps'],
            'description' => 'Kamar modern ber-AC dengan kamar mandi dalam, cocok untuk kenyamanan istirahat dan belajar maksimal.',
        ]);

        $vip = RoomType::create([
            'name' => 'VIP Eksklusif',
            'slug' => 'vip-eksklusif',
            'base_price' => 1950000,
            'facilities' => ['AC Inverter', 'Kamar Mandi Dalam + Water Heater', 'Smart TV 32"', 'Kulkas Mini', 'Kasur Queen', 'Balkon Pribadi', 'Wi-Fi 100 Mbps'],
            'description' => 'Unit luas dengan fasilitas lengkap setara apartemen studio, dilengkapi water heater dan balkon pribadi.',
        ]);

        $roomsData = [
            ['room_type_id' => $reguler->id, 'room_number' => 'A-101', 'floor' => 1, 'size' => '3x3.5 m', 'price' => 950000, 'status' => 'terisi', 'description' => 'Lantai 1 dekat area parkir motor dan dapur bersama.'],
            ['room_type_id' => $reguler->id, 'room_number' => 'A-102', 'floor' => 1, 'size' => '3x3.5 m', 'price' => 950000, 'status' => 'tersedia', 'description' => 'Kamar menghadap taman depan, suasana tenang.'],
            ['room_type_id' => $reguler->id, 'room_number' => 'A-103', 'floor' => 1, 'size' => '3x4 m', 'price' => 1000000, 'status' => 'terisi', 'description' => 'Ukuran lebih luas dengan jendela besar menghadap timur.'],
            ['room_type_id' => $deluxe->id, 'room_number' => 'A-104', 'floor' => 1, 'size' => '3.5x4 m', 'price' => 1450000, 'status' => 'terisi', 'description' => 'Kamar mandi dalam dengan shower dan exhaust fan.'],
            ['room_type_id' => $deluxe->id, 'room_number' => 'A-105', 'floor' => 1, 'size' => '3.5x4 m', 'price' => 1450000, 'status' => 'tersedia', 'description' => 'Siap huni, AC baru diservis dan kasur baru.'],
            ['room_type_id' => $deluxe->id, 'room_number' => 'B-201', 'floor' => 2, 'size' => '3.5x4 m', 'price' => 1500000, 'status' => 'terisi', 'description' => 'Lantai 2 dekat ruang santai dan jemuran beratap.'],
            ['room_type_id' => $deluxe->id, 'room_number' => 'B-202', 'floor' => 2, 'size' => '3.5x4 m', 'price' => 1500000, 'status' => 'perbaikan', 'description' => 'Sedang dalam peremajaan cat dinding dan servis AC.'],
            ['room_type_id' => $vip->id, 'room_number' => 'B-203', 'floor' => 2, 'size' => '4x5 m', 'price' => 1950000, 'status' => 'terisi', 'description' => 'Unit VIP sudut dengan pencahayaan dua sisi dan balkon.'],
            ['room_type_id' => $vip->id, 'room_number' => 'B-204', 'floor' => 2, 'size' => '4x5 m', 'price' => 1950000, 'status' => 'tersedia', 'description' => 'Unit VIP lengkap dengan Smart TV, kulkas mini, dan water heater.'],
        ];

        $rooms = [];
        foreach ($roomsData as $item) {
            $rooms[$item['room_number']] = Room::create($item);
        }

        // Former tenants (riwayat penghuni yang sudah keluar)
        Tenant::create([
            'room_id' => $rooms['A-101']->id,
            'name' => 'Raka Wijaya',
            'email' => 'raka.wijaya@example.com',
            'phone' => '081211112222',
            'id_card_number' => '3578011204990001',
            'origin_address' => 'Malang, Jawa Timur',
            'emergency_contact' => '081233334444 (Ibu Wijaya)',
            'check_in_date' => now()->subMonths(14)->startOfMonth(),
            'check_out_date' => now()->subMonths(7)->endOfMonth(),
            'status' => 'keluar',
            'notes' => 'Lulus kuliah dan kembali ke kota asal.',
        ]);

        Tenant::create([
            'room_id' => $rooms['A-102']->id,
            'name' => 'Nadia Putri',
            'email' => 'nadia.putri@example.com',
            'phone' => '081399998888',
            'id_card_number' => '3578025506010003',
            'origin_address' => 'Sidoarjo, Jawa Timur',
            'emergency_contact' => '081377776666 (Bapak Putri)',
            'check_in_date' => now()->subMonths(10)->startOfMonth(),
            'check_out_date' => now()->subMonths(2)->endOfMonth(),
            'status' => 'keluar',
            'notes' => 'Pindah kerja ke luar kota. Kondisi kamar bersih saat keluar.',
        ]);

        Tenant::create([
            'room_id' => $rooms['B-203']->id,
            'name' => 'Fajar Nugroho',
            'email' => 'fajar.n@example.com',
            'phone' => '085755554444',
            'id_card_number' => '3273011005970002',
            'origin_address' => 'Bandung, Jawa Barat',
            'emergency_contact' => '085711112222 (Kakak)',
            'check_in_date' => now()->subMonths(12)->startOfMonth(),
            'check_out_date' => now()->subMonths(6)->endOfMonth(),
            'status' => 'keluar',
            'notes' => 'Selesai kontrak kerja proyek.',
        ]);

        // Active tenants linked to portal accounts
        $activeSpecs = [
            ['email' => 'budi@kos.test', 'room' => 'A-101', 'nik' => '3578041508020001', 'origin' => 'Kediri, Jawa Timur', 'emergency' => '081255566677 (Ayah)', 'months_ago' => 6],
            ['email' => 'siti@kos.test', 'room' => 'A-103', 'nik' => '3578054203030004', 'origin' => 'Gresik, Jawa Timur', 'emergency' => '081355544433 (Ibu)', 'months_ago' => 5],
            ['email' => 'andi@kos.test', 'room' => 'A-104', 'nik' => '3515082107010002', 'origin' => 'Mojokerto, Jawa Timur', 'emergency' => '085644433322 (Kakak)', 'months_ago' => 4],
            ['email' => 'dewi@kos.test', 'room' => 'B-201', 'nik' => '3374066011020005', 'origin' => 'Semarang, Jawa Tengah', 'emergency' => '082133322211 (Ibu)', 'months_ago' => 3],
            ['email' => 'rizky@kos.test', 'room' => 'B-203', 'nik' => '3578100909000007', 'origin' => 'Jember, Jawa Timur', 'emergency' => '087822211100 (Ayah)', 'months_ago' => 5],
        ];

        $invoiceCounter = 1;
        $activeTenants = [];

        foreach ($activeSpecs as $spec) {
            $user = User::where('email', $spec['email'])->firstOrFail();
            $room = $rooms[$spec['room']];

            $tenant = Tenant::create([
                'user_id' => $user->id,
                'room_id' => $room->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'id_card_number' => $spec['nik'],
                'origin_address' => $spec['origin'],
                'emergency_contact' => $spec['emergency'],
                'check_in_date' => now()->subMonths($spec['months_ago'])->startOfMonth(),
                'status' => 'aktif',
                'notes' => 'Penghuni aktif tertib pembayaran.',
            ]);

            $activeTenants[$spec['email']] = $tenant;

            // Historical paid invoices up to last month
            for ($m = $spec['months_ago']; $m >= 1; $m--) {
                $monthDate = Carbon::now()->subMonths($m)->startOfMonth();
                $billingMonth = $monthDate->format('Y-m');
                $paidDate = $monthDate->copy()->addDays(rand(1, 5));

                Payment::create([
                    'invoice_number' => sprintf('INV-%s-%04d', $monthDate->format('Ym'), $invoiceCounter++),
                    'tenant_id' => $tenant->id,
                    'room_id' => $room->id,
                    'billing_month' => $billingMonth,
                    'amount' => $room->price,
                    'due_date' => $monthDate->copy()->addDays(9),
                    'payment_date' => $paidDate,
                    'payment_method' => $m % 2 === 0 ? 'Transfer BCA' : 'QRIS',
                    'status' => 'lunas',
                    'notes' => 'Pembayaran sewa bulanan terverifikasi.',
                    'verified_by' => $admin->id,
                    'verified_at' => $paidDate->copy()->setTime(14, 0),
                ]);
            }
        }

        // Current month bills with varied statuses
        $currentMonth = now()->format('Y-m');
        $currentYm = now()->format('Ym');
        $dueDate = now()->startOfMonth()->addDays(9);

        Payment::create([
            'invoice_number' => sprintf('INV-%s-%04d', $currentYm, $invoiceCounter++),
            'tenant_id' => $activeTenants['budi@kos.test']->id,
            'room_id' => $rooms['A-101']->id,
            'billing_month' => $currentMonth,
            'amount' => $rooms['A-101']->price,
            'due_date' => $dueDate,
            'payment_date' => now()->startOfMonth()->addDays(2),
            'payment_method' => 'Transfer BCA',
            'status' => 'lunas',
            'notes' => 'Lunas awal bulan.',
            'verified_by' => $admin->id,
            'verified_at' => now()->startOfMonth()->addDays(2),
        ]);

        Payment::create([
            'invoice_number' => sprintf('INV-%s-%04d', $currentYm, $invoiceCounter++),
            'tenant_id' => $activeTenants['siti@kos.test']->id,
            'room_id' => $rooms['A-103']->id,
            'billing_month' => $currentMonth,
            'amount' => $rooms['A-103']->price,
            'due_date' => $dueDate,
            'payment_date' => now(),
            'payment_method' => 'Transfer Mandiri',
            'status' => 'menunggu_verifikasi',
            'notes' => 'Sudah transfer, menunggu cek mutasi admin.',
        ]);

        foreach (['andi@kos.test' => 'A-104', 'dewi@kos.test' => 'B-201', 'rizky@kos.test' => 'B-203'] as $email => $roomCode) {
            Payment::create([
                'invoice_number' => sprintf('INV-%s-%04d', $currentYm, $invoiceCounter++),
                'tenant_id' => $activeTenants[$email]->id,
                'room_id' => $rooms[$roomCode]->id,
                'billing_month' => $currentMonth,
                'amount' => $rooms[$roomCode]->price,
                'due_date' => $dueDate,
                'status' => 'belum_bayar',
            ]);
        }

        // Public Bookings
        Booking::create([
            'booking_code' => 'BK-'.now()->format('Ymd').'-001',
            'room_id' => $rooms['A-105']->id,
            'applicant_name' => 'Bagus Setiawan',
            'email' => 'bagus.setiawan@example.com',
            'phone' => '081277889900',
            'id_card_number' => '3578091205030002',
            'origin_address' => 'Tulungagung, Jawa Timur',
            'emergency_contact' => '081266554433 (Ibu)',
            'planned_check_in' => now()->addDays(5),
            'duration_months' => 6,
            'notes' => 'Mohon info apakah boleh bawa motor matic.',
            'status' => 'menunggu',
        ]);

        Booking::create([
            'booking_code' => 'BK-'.now()->format('Ymd').'-002',
            'room_id' => $rooms['B-204']->id,
            'applicant_name' => 'Clara Wijaya',
            'email' => 'clara.wijaya@example.com',
            'phone' => '082233445566',
            'id_card_number' => '3174014807000008',
            'origin_address' => 'Jakarta Selatan',
            'emergency_contact' => '081122334455 (Ayah)',
            'planned_check_in' => now()->addDays(10),
            'duration_months' => 12,
            'notes' => 'Siap bayar DP setelah survei lokasi.',
            'status' => 'menunggu',
        ]);

        // Complaints
        Complaint::create([
            'ticket_number' => 'KLP-'.now()->format('Ym').'-001',
            'room_id' => $rooms['A-104']->id,
            'tenant_id' => $activeTenants['andi@kos.test']->id,
            'reported_by_user_id' => $activeTenants['andi@kos.test']->user_id,
            'category' => 'AC & Elektronik',
            'title' => 'AC kurang dingin sejak kemarin sore',
            'description' => 'AC kamar A-104 sudah disetel 18 derajat tetapi hanya keluar angin biasa.',
            'status' => 'diproses',
            'admin_response' => 'Teknisi AC dijadwalkan datang besok pukul 10.00 WIB untuk cuci dan cek freon.',
        ]);

        Complaint::create([
            'ticket_number' => 'KLP-'.now()->format('Ym').'-002',
            'room_id' => $rooms['B-201']->id,
            'tenant_id' => $activeTenants['dewi@kos.test']->id,
            'reported_by_user_id' => $activeTenants['dewi@kos.test']->user_id,
            'category' => 'Air & Pipa',
            'title' => 'Keran wastafel menetes terus',
            'description' => 'Keran di kamar mandi dalam tetap menetes meski sudah ditutup rapat.',
            'status' => 'diajukan',
        ]);

        Complaint::create([
            'ticket_number' => 'KLP-'.now()->format('Ym').'-003',
            'room_id' => $rooms['A-101']->id,
            'tenant_id' => $activeTenants['budi@kos.test']->id,
            'reported_by_user_id' => $activeTenants['budi@kos.test']->user_id,
            'category' => 'Listrik',
            'title' => 'Lampu utama kamar berkedip',
            'description' => 'Lampu LED kamar A-101 berkedip saat malam hari, mohon diganti.',
            'status' => 'selesai',
            'admin_response' => 'Bohlam LED 15W baru sudah diganti oleh penjaga kos.',
            'resolved_at' => now()->subDays(3),
        ]);

        // Announcements
        Announcement::create([
            'user_id' => $admin->id,
            'title' => 'Pemeliharaan Tandon & Aliran Air Sementara',
            'content' => 'Diberitahukan kepada seluruh penghuni Kos Harmoni bahwa pengurasan tandon air akan dilakukan hari Minggu pukul 09.00 - 12.00 WIB. Mohon menampung air secukupnya sebelum jadwal tersebut.',
            'priority' => 'darurat',
            'is_active' => true,
            'is_public' => false,
            'published_at' => now()->subDay(),
            'expires_at' => now()->addDays(14),
        ]);

        Announcement::create([
            'user_id' => $admin->id,
            'title' => 'Info Pembayaran Sewa & Promo Penghuni Baru',
            'content' => 'Pembayaran sewa bulanan maksimal tanggal 10 setiap bulan melalui Transfer BCA 1234567890 a.n. Kos Harmoni atau QRIS, lalu unggah bukti transfer di Portal Penghuni.',
            'priority' => 'penting',
            'is_active' => true,
            'is_public' => true,
            'published_at' => now()->subDays(3),
            'expires_at' => now()->addMonths(1),
        ]);
    }
}
