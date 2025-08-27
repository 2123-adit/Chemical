<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Material;
use Illuminate\Support\Facades\Artisan;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index()
    {
        $stats = [
            'users' => [
                'total' => User::count(),
                'active' => User::where('is_active', true)->count(),
                'admins' => User::where('role', 'admin')->count(),
                'regular_users' => User::where('role', 'user')->count(),
            ],
            'materials' => [
                'total' => Material::count(),
                'expired' => Material::where('expired', '<', now())->count(),
                'expires_soon' => Material::expiringSoon()->count(),
                'added_today' => Material::whereDate('created_at', today())->count(),
                'by_department' => Material::selectRaw('dept, count(*) as total')
                                         ->groupBy('dept')
                                         ->orderBy('total', 'desc')
                                         ->get(),
            ],
            'activity' => [
                'recent_materials' => Material::with('creator')
                                            ->latest()
                                            ->take(5)
                                            ->get(),
                'recent_users' => User::latest()
                                    ->take(5)
                                    ->get(['id', 'name', 'username', 'role', 'created_at']),
            ]
        ];

        return view('dashboard.index', compact('stats'));
    }

    /**
     * Send expired materials notifications manually
     */
    public function sendExpiredNotifications()
    {
        try {
            // Execute the notification command
            Artisan::call('materials:send-expired-notifications');
            
            $output = Artisan::output();
            
            return redirect()->route('dashboard')->with('success', 'Email notifications berhasil dikirim! ' . $output);
            
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Gagal mengirim notifications: ' . $e->getMessage());
        }
    }
}
