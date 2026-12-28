<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with KPIs,
     * Chart.js analytics, and active announcements.
     */
    public function index(): View
    {
        $totalRooms = Room::count();

        $occupiedRooms = Room::where('status', 'terisi')->count();

        $availableRooms = Room::where('status', 'tersedia')->count();

        $maintenanceRooms = Room::where('status', 'perbaikan')->count();

        $occupancyRate = $totalRooms > 0
            ? round(($occupiedRooms / $totalRooms) * 100, 1)
            : 0;

        $activeTenantsCount = Tenant::where('status', 'aktif')->count();

        $pendingBookingsCount = Booking::where('status', 'menunggu')->count();

        $unpaidPaymentsCount = Payment::whereIn('status', [
            'belum_bayar',
            'menunggu_verifikasi'
        ])->count();

        $pendingVerificationCount = Payment::where(
            'status',
            'menunggu_verifikasi'
        )->count();

        $openComplaintsCount = Complaint::whereIn('status', [
            'diajukan',
            'diproses'
        ])->count();

        $currentMonth = now()->format('Y-m');

        $monthlyIncome = Payment::where('billing_month', $currentMonth)
            ->where('status', 'lunas')
            ->sum('amount');

        // Last 6 months income data for Chart.js
        $incomeLabels = [];
        $incomeValues = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->startOfMonth();

            $ym = $month->format('Y-m');

            $incomeLabels[] = $month->translatedFormat('M Y');

            $incomeValues[] = (int) Payment::where('billing_month', $ym)
                ->where('status', 'lunas')
                ->sum('amount');
        }

        // Room occupancy by RoomType for Chart.js
        $roomTypes = RoomType::withCount([
            'rooms as occupied_count' => fn ($q) =>
                $q->where('status', 'terisi'),

            'rooms as available_count' => fn ($q) =>
                $q->where('status', 'tersedia'),

            'rooms as maintenance_count' => fn ($q) =>
                $q->where('status', 'perbaikan'),
        ])->get();

        $announcements = Announcement::currentlyActive()
            ->with('author')
            ->orderByDesc('published_at')
            ->take(5)
            ->get();

        $recentBookings = Booking::with('room')
            ->where('status', 'menunggu')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $recentComplaints = Complaint::with(['room', 'tenant'])
            ->whereIn('status', ['diajukan', 'diproses'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'pageTitle' => 'Dashboard Admin - Kos Singgahpai',

            'stats' => [
                'total_rooms' => $totalRooms,
                'occupied_rooms' => $occupiedRooms,
                'available_rooms' => $availableRooms,
                'maintenance_rooms' => $maintenanceRooms,
                'occupancy_rate' => $occupancyRate,
                'active_tenants' => $activeTenantsCount,
                'pending_bookings' => $pendingBookingsCount,
                'unpaid_payments' => $unpaidPaymentsCount,
                'pending_verifications' => $pendingVerificationCount,
                'open_complaints' => $openComplaintsCount,
                'monthly_income' => $monthlyIncome,
            ],

            'incomeLabels' => $incomeLabels,
            'incomeValues' => $incomeValues,
            'roomTypes' => $roomTypes,
            'announcements' => $announcements,
            'recentBookings' => $recentBookings,
            'recentComplaints' => $recentComplaints,
        ]);
    }
}
