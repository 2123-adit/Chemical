<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Material;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;

class AdminController extends Controller
{
    /**
     * Get all users with pagination
     */
    public function users(Request $request)
    {
        $users = User::when($request->search, function ($query, $search) {
                    return $query->where('name', 'like', "%{$search}%")
                                 ->orWhere('username', 'like', "%{$search}%")
                                 ->orWhere('email', 'like', "%{$search}%");
                })
                ->when($request->role, function ($query, $role) {
                    return $query->where('role', $role);
                })
                ->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * Show specific user
     */
    public function showUser($id)
    {
        $user = User::with(['materials' => function($query) {
            $query->latest()->take(5);
        }])->find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    /**
     * Update user data
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,user',
            'is_active' => 'required|boolean',
            'password' => 'nullable|string|min:6',
        ]);

        $updateData = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
            'is_active' => $request->is_active,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil diupdate',
            'data' => $user->fresh()->only(['id', 'name', 'username', 'email', 'role', 'is_active'])
        ]);
    }

    /**
     * Delete user
     */
    public function deleteUser($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // Prevent deleting self
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak bisa menghapus akun sendiri'
            ], 422);
        }

        // Delete user (materials will be kept but reference updated)
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus'
        ]);
    }

    /**
     * Override material (admin can edit any material)
     */
    public function overrideMaterial(Request $request, $id)
    {
        $material = Material::find($id);

        if (!$material) {
            return response()->json([
                'success' => false,
                'message' => 'Material tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'material_code' => 'required|string|unique:materials,material_code,' . $id,
            'description' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'tanggal_keluar' => 'nullable|date|after:tanggal_masuk',
            'qty_fisik' => 'required|integer|min:0',
            'qty_sap' => 'nullable|integer|min:0',
            'uom' => 'required|string',
            'expired' => 'required|date|after:tanggal_masuk',
            'storage_bin' => 'required|string',
            'user_name' => 'required|string',
            'dept' => 'required|string',
        ]);

        $material->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Material berhasil dioverride oleh admin',
            'data' => $material->load('creator')
        ]);
    }

    /**
     * Dashboard statistics for admin
     */
    public function dashboardStats()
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
                                            ->take(10)
                                            ->get(),
                'recent_users' => User::latest()
                                    ->take(5)
                                    ->get(['id', 'name', 'username', 'role', 'created_at']),
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Send expired materials notifications
     */
    public function sendExpiredNotifications()
    {
        try {
            // Execute the notification command
            Artisan::call('materials:send-expired-notifications');
            
            $output = Artisan::output();
            
            return response()->json([
                'success' => true,
                'message' => 'Email notifications sent successfully',
                'output' => $output
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send notifications: ' . $e->getMessage()
            ], 500);
        }
    }
}